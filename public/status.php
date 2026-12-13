<?php
require_once __DIR__ . '/../views/config.php';

$judul = 'Pesanan Saya';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../views/head.php'; ?>
    <script>
    (() => {
        const NAME_KEY = 'amore_customer_name';
        const MAJU_KEY = 'amore_tahap_maju';
        const BASE = (window.AMORE && window.AMORE.base) || '';
        const DEBUG = new URLSearchParams(location.search).has('debug');
        const TAHAP = ['Terkirim', 'Diterima kasir', 'Memasak', 'Pesanan jadi', 'Pembayaran'];

        function tahapDari(teks) {
            const s = String(teks || '').toLowerCase().trim();
            if (!s) return null;
            if (/batal|tolak|cancel|reject|void|gagal/.test(s)) return -1;
            if (/belum\s*(di)?\s*(bayar|lunas)|unpaid/.test(s)) return null;
            if (/unggu\s*(konfirmasi|kasir|persetujuan)|pending/.test(s)) return 0;
            if (/bayar|payment|lunas|paid|selesai|complete|\bdone\b|finish/.test(s)) return 4;
            if (/diterima|terima\s*pelanggan|\bsiap\b|\bjadi\b|ready|matang|antar|saji|diambil|\bacc\b|disetujui|approve/.test(s)) return 3;
            if (/proses|masak|olah|dibuat|membuat|disiapkan|menyiapkan|dapur|kitchen|cook|prepar|process|progress/.test(s)) return 2;
            if (/unggu|\bbaru\b|\bnew\b|wait|kirim|sent/.test(s)) return 0;
            return 1;
        }
        function sudahSelesai(teks) {
            const s = String(teks || '').toLowerCase();
            return /selesai|lunas|paid|complete|\bdone\b|finish|dibayar|sudah\s*bayar/.test(s) && !/belum|unpaid/.test(s);
        }
        function daftarStatus(o) {
            const list = Array.isArray(o.status_semua) ? o.status_semua.slice() : [];
            if (o.status && !list.includes(String(o.status))) list.unshift(String(o.status));
            return list;
        }
        function tahapMentah(o) {
            const t = daftarStatus(o).map(tahapDari).filter(x => x !== null);
            if (t.includes(-1)) return -1;
            return t.length ? Math.max(...t) : 0;
        }

        document.addEventListener('alpine:init', () => {
            Alpine.data('pesanan', () => ({
                nama: '', input: '', orders: [], memuat: false, sudahMuat: false, error: '', terakhir: '', timer: null,
                sekarang: Date.now(), tahapList: TAHAP, debug: DEBUG,
                maju: {},

                init() {
                    try { this.nama = localStorage.getItem(NAME_KEY) || ''; } catch (e) {}
                    try { this.maju = JSON.parse(localStorage.getItem(MAJU_KEY) || '{}') || {}; } catch (e) { this.maju = {}; }
                    this.input = this.nama;
                    if (this.nama) this.muat();
                    this.timer = setInterval(() => {
                        this.sekarang = Date.now();
                        if (!document.hidden && this.nama) this.muat(true);
                    }, 4000);
                    document.addEventListener('visibilitychange', () => {
                        if (!document.hidden && this.nama) this.muat(true);
                    });
                },
                cari() {
                    this.nama = this.input.trim();
                    if (!this.nama) return;
                    try { localStorage.setItem(NAME_KEY, this.nama); } catch (e) {}
                    this.muat();
                },
                async muat(diam) {
                    if (!diam) this.memuat = true;
                    try {
                        const r = await fetch(BASE + '/api/status.php?nama=' + encodeURIComponent(this.nama) + '&_=' + Date.now(), { cache: 'no-store' });
                        const data = await r.json();
                        if (!Array.isArray(data)) throw new Error(data.error || 'Gagal memuat');
                        this.orders = data
                            .map(o => ({ ...o, _t: Date.parse(o.waktu) || 0 }))
                            .sort((a, b) => b._t - a._t);

                        const baru = {};
                        this.orders.forEach(o => {
                            baru[o.id] = Math.max(this.maju[o.id] ?? 0, tahapMentah(o));
                        });
                        this.maju = baru;
                        try { localStorage.setItem(MAJU_KEY, JSON.stringify(baru)); } catch (e) {}

                        this.error = '';
                        this.terakhir = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    } catch (e) {
                        this.error = 'Belum bisa memuat pesanan. Periksa koneksi Anda.';
                    } finally {
                        this.memuat = false; this.sudahMuat = true;
                    }
                },

                tahap(o) {
                    const t = tahapMentah(o);
                    if (t < 0) return -1;
                    return Math.max(t, this.maju[o.id] ?? 0);
                },
                selesai(o) { return this.tahap(o) === 4 && daftarStatus(o).some(sudahSelesai); },
                label(o) {
                    const list = daftarStatus(o);
                    if (!list.length) return 'Status belum terbaca';
                    let terbaik = list[0], skor = -2;
                    list.forEach(s => {
                        const t = tahapDari(s);
                        if (t === null) return;
                        const nilai = t === -1 ? 99 : t;
                        if (nilai > skor) { skor = nilai; terbaik = s; }
                    });
                    return skor < this.tahap(o) ? TAHAP[this.tahap(o)] : terbaik;
                },
                warna(o) {
                    const t = this.tahap(o);
                    if (t < 0) return 'bg-red-100 text-red-700';
                    if (this.selesai(o)) return 'bg-leaf-500 text-white';
                    if (t === 0) return 'bg-sun-100 text-sun-600';
                    return 'bg-leaf-100 text-leaf-700';
                },
                pesan(o) {
                    const t = this.tahap(o);
                    return t < 0 ? 'Pesanan dibatalkan. Tanyakan ke kasir bila perlu.'
                        : this.selesai(o) ? 'Pembayaran selesai. Terima kasih sudah memesan!'
                        : t === 4 ? 'Silakan menuju kasir untuk pembayaran.'
                        : t === 3 ? 'Pesanan sudah diterima. Silakan menuju kasir untuk pembayaran.'
                        : t === 2 ? 'Pesanan sedang dimasak. Sebentar lagi jadi.'
                        : t === 1 ? 'Kasir sudah menerima pesanan Anda.'
                        : 'Pesanan terkirim. Menunggu kasir menerima.';
                },
                kodePendek(o) { return String(o.id || '').slice(-5).toUpperCase(); },
                lalu(o) {
                    if (!o._t) return '';
                    const m = Math.round((this.sekarang - o._t) / 60000);
                    if (m < 1) return 'Baru saja';
                    if (m < 60) return m + ' menit lalu';
                    return new Date(o._t).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                },
                rp(n) { return window.rp(n); },
                mentah(o) { return JSON.stringify(o.status_semua || []); },
            }));
        });
    })();
    </script>
</head>
<body class="bg-leaf-50 font-sans text-ink antialiased" x-data="pesanan()">

    <?php include __DIR__ . '/../views/header.php'; ?>

    <main class="mx-auto max-w-2xl px-4 pb-16 pt-5">
        <a href="<?= BASE_URL ?>/index.php" class="inline-flex items-center gap-1.5 text-sm font-extrabold text-leaf-700 hover:underline">
            <svg class="h-4 w-4"><use href="#i-arrow-left"/></svg>Kembali ke menu
        </a>
        <h2 class="mt-2 font-display text-4xl font-extrabold">Pesanan saya</h2>

        <form @submit.prevent="cari()" class="mt-4 flex gap-2 rounded-3xl bg-white p-2.5 shadow-card ring-1 ring-leaf-100">
            <div class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-leaf-600"><use href="#i-user"/></svg>
                <input type="text" x-model="input" maxlength="40" placeholder="Nama saat memesan" aria-label="Nama pemesan"
                       class="h-12 w-full rounded-2xl border-2 border-transparent bg-leaf-50 pl-11 pr-3 font-semibold outline-none transition placeholder:font-medium placeholder:text-leaf-800/40 focus:border-leaf-500 focus:bg-white">
            </div>
            <button type="submit"
                    class="h-12 shrink-0 rounded-2xl bg-sun-400 px-5 font-display text-base font-bold shadow-btn transition active:translate-y-0.5 active:shadow-none">Cari</button>
        </form>

        <div x-cloak x-show="nama" class="mt-3 flex items-center justify-between px-1 text-xs font-semibold text-leaf-800/60">
            <span class="inline-flex items-center gap-1.5">
                <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-leaf-500 opacity-70"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-leaf-500"></span></span>
                Diperbarui otomatis
            </span>
            <button type="button" @click="muat()" class="inline-flex items-center gap-1 font-bold text-leaf-700 hover:underline">
                <svg class="h-3.5 w-3.5" :class="memuat && 'animate-spin'"><use href="#i-refresh"/></svg>
                <span x-text="terakhir ? 'Terakhir ' + terakhir : 'Muat ulang'"></span>
            </button>
        </div>

        <div x-cloak x-show="error" class="mt-4 flex items-start gap-2 rounded-2xl bg-red-50 p-3.5 text-sm font-semibold text-red-700">
            <svg class="mt-0.5 h-5 w-5 shrink-0"><use href="#i-alert"/></svg><span x-text="error"></span>
        </div>

        <div x-cloak x-show="!nama" class="mt-6 rounded-3xl border-2 border-dashed border-leaf-200 bg-white px-6 py-12 text-center">
            <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-leaf-50 text-leaf-400"><svg class="h-8 w-8"><use href="#i-receipt"/></svg></div>
            <p class="mt-3 font-display text-xl font-bold">Masukkan nama Anda</p>
            <p class="mt-1 text-sm text-leaf-800/70">Tulis nama yang dipakai saat memesan untuk melihat statusnya.</p>
        </div>

        <div x-cloak x-show="nama && memuat && !sudahMuat" class="mt-5 space-y-3">
            <div class="h-40 animate-pulse rounded-3xl bg-white"></div>
            <div class="h-40 animate-pulse rounded-3xl bg-white"></div>
        </div>

        <div x-cloak x-show="nama && sudahMuat && !error && orders.length === 0" class="mt-5 rounded-3xl border-2 border-dashed border-leaf-200 bg-white px-6 py-12 text-center">
            <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-leaf-50 text-leaf-400"><svg class="h-8 w-8"><use href="#i-bowl"/></svg></div>
            <p class="mt-3 font-display text-xl font-bold">Belum ada pesanan atas nama ini</p>
            <p class="mt-1 text-sm text-leaf-800/70">Periksa ejaan nama, atau pesan dulu dari menu.</p>
            <a href="<?= BASE_URL ?>/index.php" class="mt-5 inline-flex h-12 items-center rounded-2xl bg-sun-400 px-6 font-display text-base font-bold shadow-btn">Lihat menu</a>
        </div>

        <div class="mt-5 space-y-4">
            <template x-for="o in orders" :key="o.id">
                <article class="animate-rise overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-leaf-100">
                    <div class="flex items-start justify-between gap-3 p-4 pb-3">
                        <div class="min-w-0">
                            <p class="font-display text-xl font-extrabold leading-none">Pesanan <span class="text-leaf-700" x-text="'#' + kodePendek(o)"></span></p>
                            <p class="mt-1 text-xs font-semibold text-leaf-800/60" x-text="lalu(o)"></p>
                        </div>
                        <span class="shrink-0 rounded-full px-3 py-1.5 text-xs font-extrabold" :class="warna(o)" x-text="label(o)"></span>
                    </div>

                    <div class="px-3" x-show="tahap(o) >= 0">
                        <ol class="flex items-start">
                            <template x-for="(t, i) in tahapList" :key="t">
                                <li class="relative flex flex-1 flex-col items-center text-center">
                                    <span x-show="i > 0" class="absolute right-1/2 top-3 h-1 w-full -translate-y-1/2 rounded-full"
                                          :class="i <= tahap(o) ? 'bg-leaf-500' : 'bg-leaf-100'"></span>
                                    <span class="relative z-10 grid h-6 w-6 place-items-center rounded-full border-2 transition"
                                          :class="i < tahap(o) || selesai(o) ? 'border-leaf-500 bg-leaf-500 text-white' : (i === tahap(o) ? 'border-sun-400 bg-sun-400 text-ink' : 'border-leaf-100 bg-white text-transparent')">
                                        <svg class="h-3 w-3" x-show="i < tahap(o) || selesai(o)"><use href="#i-check"/></svg>
                                        <span x-show="i === tahap(o) && !selesai(o)" class="h-2 w-2 animate-pulse rounded-full bg-ink"></span>
                                    </span>
                                    <span class="mt-1.5 px-0.5 text-[11px] font-bold leading-tight" :class="i <= tahap(o) ? 'text-ink' : 'text-leaf-800/40'" x-text="t"></span>
                                </li>
                            </template>
                        </ol>
                    </div>
                    <p class="px-4 pt-3 text-sm font-semibold text-leaf-800/80" x-text="pesan(o)"></p>
                    <p x-show="o.pembayaran" class="px-4 pt-1 text-xs font-bold text-leaf-700">Pembayaran: <span x-text="o.pembayaran"></span></p>
                    <p x-show="debug" class="mx-4 mt-2 break-all rounded-xl bg-sun-50 p-2 font-mono text-[11px] text-ink">Data status dari aplikasi: <span x-text="mentah(o)"></span></p>

                    <ul class="mx-4 mt-3 divide-y divide-leaf-100 border-t border-leaf-100 text-sm">
                        <template x-for="(it, n) in (o.items || [])" :key="n">
                            <li class="flex items-center justify-between gap-3 py-2">
                                <span class="min-w-0"><span class="font-extrabold text-leaf-700" x-text="it.qty + 'x'"></span> <span class="font-semibold" x-text="it.nama"></span></span>
                                <span class="shrink-0 font-semibold text-leaf-800/70" x-text="rp(it.subtotal != null ? it.subtotal : it.harga * it.qty)"></span>
                            </li>
                        </template>
                    </ul>
                    <div class="flex items-center justify-between bg-leaf-50 px-4 py-3">
                        <span class="text-sm font-bold text-leaf-800/70">Total</span>
                        <span class="font-display text-xl font-extrabold text-ink" x-text="rp(o.total)"></span>
                    </div>
                </article>
            </template>
        </div>
    </main>

    <?php include __DIR__ . '/../views/footer.php'; ?>
</body>
</html>