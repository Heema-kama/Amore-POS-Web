(() => {
    const NAME_KEY = 'amore_customer_name';
    const BASE = (window.AMORE && window.AMORE.base) || '';
    const TAHAP = ['Terkirim', 'Diterima kasir', 'Memasak', 'Pesanan jadi', 'Pembayaran'];

    function tahapDari(teks) {
        const s = String(teks || '').toLowerCase().trim();
        if (!s) return null;
        if (/batal|tolak|cancel|reject|void|gagal/.test(s)) return -1;
        if (/belum\s*(di)?\s*(bayar|lunas)|unpaid/.test(s)) return null;
        if (/bayar|payment|lunas|paid|selesai|complete|\bdone\b|finish/.test(s)) return 4;
        if (/\bsiap\b|\bjadi\b|ready|matang|antar|saji|diambil/.test(s)) return 3;
        if (/proses|masak|olah|dibuat|membuat|disiapkan|menyiapkan|dapur|kitchen|cook|prepar|process|progress/.test(s)) return 2;
        if (/unggu|pending|\bbaru\b|\bnew\b|wait|kirim|sent/.test(s)) return 0;
        return 1;
    }
    function sudahSelesai(teks) {
        const s = String(teks || '').toLowerCase();
        return /selesai|lunas|paid|complete|\bdone\b|finish|dibayar|sudah\s*bayar/.test(s) && !/belum|unpaid/.test(s);
    }
    window.__tahapDari = tahapDari;
    window.__sudahSelesai = sudahSelesai;

    function daftarStatus(o) {
        const list = Array.isArray(o.status_semua) ? o.status_semua.slice() : [];
        if (o.status && !list.includes(o.status)) list.unshift(o.status);
        return list;
    }

    document.addEventListener('alpine:init', () => {
        Alpine.data('pesanan', () => ({
            nama: '', input: '', orders: [], memuat: false, sudahMuat: false, error: '', terakhir: '', timer: null,
            sekarang: Date.now(), tahapList: TAHAP,

            init() {
                try { this.nama = localStorage.getItem(NAME_KEY) || ''; } catch (e) {}
                this.input = this.nama;
                if (this.nama) this.muat();
                this.timer = setInterval(() => {
                    this.sekarang = Date.now();
                    if (!document.hidden && this.nama) this.muat(true);
                }, 5000);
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
                    this.error = '';
                    this.terakhir = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                } catch (e) {
                    this.error = 'Belum bisa memuat pesanan. Periksa koneksi Anda.';
                } finally {
                    this.memuat = false; this.sudahMuat = true;
                }
            },

            tahap(o) {
                const t = daftarStatus(o).map(tahapDari).filter(x => x !== null);
                if (t.includes(-1)) return -1;
                return t.length ? Math.max(...t) : 0;
            },
            selesai(o) {
                return this.tahap(o) === 4 && daftarStatus(o).some(sudahSelesai);
            },
            label(o) {
                const list = daftarStatus(o);
                if (!list.length) return 'Menunggu Konfirmasi';
                let terbaik = list[0], skor = -2;
                list.forEach(s => {
                    const t = tahapDari(s);
                    if (t === null) return;
                    const nilai = t === -1 ? 99 : t;
                    if (nilai > skor) { skor = nilai; terbaik = s; }
                });
                return terbaik || 'Menunggu Konfirmasi';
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
                    : t === 3 ? 'Pesanan sudah jadi. Silakan ambil atau tunggu diantar.'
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
        }));
    });
})();