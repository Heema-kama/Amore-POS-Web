(() => {
    const CART_KEY = 'amore_cart';
    const NAME_KEY = 'amore_customer_name';
    const BASE = (window.AMORE && window.AMORE.base) || '';

    window.rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    const baca = (k, fallback) => {
        try { const v = JSON.parse(localStorage.getItem(k)); return v == null ? fallback : v; }
        catch (e) { return fallback; }
    };
    const tulis = (k, v) => {
        try { localStorage.setItem(k, typeof v === 'string' ? v : JSON.stringify(v)); } catch (e) {}
    };
    const bacaNama = () => { try { return localStorage.getItem(NAME_KEY) || ''; } catch (e) { return ''; } };

    function terbangKeKeranjang(el) {
        const tujuan = document.getElementById('cartBtn');
        if (!tujuan || !el || !el.animate) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const a = el.getBoundingClientRect();
        const b = tujuan.getBoundingClientRect();
        const titik = document.createElement('div');
        titik.style.cssText = 'position:fixed;left:0;top:0;z-index:90;width:20px;height:20px;border-radius:50%;' +
            'background:#FEC401;box-shadow:0 4px 12px rgba(14,58,27,.35);pointer-events:none';
        document.body.appendChild(titik);
        const sx = a.left + a.width / 2 - 10, sy = a.top + a.height / 2 - 10;
        const ex = b.left + b.width / 2 - 10, ey = b.top + b.height / 2 - 10;
        titik.animate([
            { transform: `translate(${sx}px,${sy}px) scale(1)` },
            { transform: `translate(${(sx + ex) / 2}px,${Math.min(sy, ey) - 70}px) scale(1.25)`, offset: 0.5 },
            { transform: `translate(${ex}px,${ey}px) scale(.35)`, opacity: 0.7 },
        ], { duration: 620, easing: 'cubic-bezier(.45,.05,.55,.95)' }).onfinish = () => titik.remove();
    }

    document.addEventListener('alpine:init', () => {
        Alpine.store('toast', {
            msg: '', show: false, t: null,
            say(pesan) {
                this.msg = pesan; this.show = true;
                clearTimeout(this.t);
                this.t = setTimeout(() => { this.show = false; }, 2400);
            },
        });

        Alpine.store('cart', {
            items: baca(CART_KEY, []).filter(i => i && i.id && i.qty > 0),
            nama: bacaNama(),
            open: false, sending: false, error: '', done: null, bump: false, namaError: false,

            get count() { return this.items.reduce((s, i) => s + i.qty, 0); },
            get total() { return this.items.reduce((s, i) => s + i.qty * i.harga, 0); },
            qty(id) { const it = this.items.find(i => i.id === id); return it ? it.qty : 0; },

            simpan() { tulis(CART_KEY, this.items); },
            simpanNama() {
                tulis(NAME_KEY, this.nama);
                if (this.nama.trim()) this.namaError = false;
            },
            denyut() { this.bump = true; setTimeout(() => { this.bump = false; }, 350); },

            tambah(menu, el) {
                const it = this.items.find(i => i.id === menu.id);
                const q = it ? it.qty : 0;
                if (menu.stok != null && q + 1 > menu.stok) {
                    Alpine.store('toast').say('Stok ' + menu.nama + ' tinggal ' + menu.stok);
                    return;
                }
                if (it) { it.qty++; it.stok = menu.stok; it.harga = menu.harga; }
                else this.items.push({ id: menu.id, nama: menu.nama, harga: menu.harga, qty: 1, foto: menu.foto || '', stok: menu.stok });
                this.simpan(); this.denyut(); terbangKeKeranjang(el);
            },
            naik(id) {
                const it = this.items.find(i => i.id === id);
                if (!it) return;
                if (it.stok != null && it.qty + 1 > it.stok) {
                    Alpine.store('toast').say('Stok ' + it.nama + ' tinggal ' + it.stok);
                    return;
                }
                it.qty++; this.simpan();
            },
            turun(id) {
                const idx = this.items.findIndex(i => i.id === id);
                if (idx < 0) return;
                if (this.items[idx].qty <= 1) this.items.splice(idx, 1); else this.items[idx].qty--;
                this.simpan();
            },
            hapus(id) {
                this.items = this.items.filter(i => i.id !== id);
                this.simpan();
            },

            buka() { this.open = true; },
            tutup() { this.open = false; if (this.done) this.done = null; },

            async kirim() {
                if (this.sending || !this.items.length) return;
                if (!this.nama.trim()) {
                    this.namaError = true;
                    const el = document.getElementById('namaLaci');
                    if (el) { el.focus(); el.classList.remove('shake'); void el.offsetWidth; el.classList.add('shake'); }
                    return;
                }
                this.sending = true; this.error = '';
                try {
                    const res = await fetch(BASE + '/api/pesan.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            nama: this.nama.trim(),
                            items: this.items.map(({ id, nama, harga, qty }) => ({ id, nama, harga, qty })),
                        }),
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.success) throw new Error(data.error || 'Pesanan belum terkirim. Coba lagi.');
                    this.done = { id: data.pesanan_id, nama: this.nama.trim(), total: this.total, jumlah: this.count };
                    this.items = []; this.simpan();
                    document.dispatchEvent(new Event('amore:segarkan'));
                } catch (e) {
                    this.error = e.message;
                    document.dispatchEvent(new Event('amore:segarkan'));
                } finally {
                    this.sending = false;
                }
            },
        });

        Alpine.data('beranda', (menus) => ({
            menus, q: '', kat: 'Semua', timer: null,

            get kategori() {
                const s = [...new Set(this.menus.map(m => m.kategori).filter(Boolean))];
                return s.length > 1 ? ['Semua', ...s] : [];
            },
            get tampil() {
                const q = this.q.trim().toLowerCase();
                return this.menus.filter(m =>
                    (this.kat === 'Semua' || m.kategori === this.kat) && m.nama.toLowerCase().includes(q));
            },
            habis(m) { return m.stok != null && m.stok <= 0; },
            rendah(m) { return m.stok != null && m.stok > 0 && m.stok <= 5; },

            salam() {
                const j = new Date().getHours();
                return j < 11 ? 'Selamat pagi' : j < 15 ? 'Selamat siang' : j < 18 ? 'Selamat sore' : 'Selamat malam';
            },

            init() {
                this.menus.forEach(m => { m.fotoAsli = m.foto; });
                if (new URLSearchParams(location.search).has('keranjang')) Alpine.store('cart').open = true;
                this.timer = setInterval(() => this.segarkan(), 10000);
                document.addEventListener('amore:segarkan', () => this.segarkan(true));
                document.addEventListener('visibilitychange', () => { if (!document.hidden) this.segarkan(); });
            },

            async segarkan(paksa) {
                if (document.hidden && !paksa) return;
                try {
                    const r = await fetch(BASE + '/api/menu.php', { cache: 'no-store' });
                    const data = await r.json();
                    if (!Array.isArray(data)) return;

                    const lama = new Map(this.menus.map(m => [m.id, m]));
                    this.menus = data.map(n => {
                        const o = lama.get(n.id);
                        const foto = (o && o.fotoAsli === n.foto) ? o.foto : n.foto;
                        return { ...n, foto, fotoAsli: n.foto };
                    });

                    const cart = Alpine.store('cart');
                    let berubah = false;
                    cart.items = cart.items.filter(it => {
                        const n = data.find(x => x.id === it.id);
                        if (!n) { berubah = true; return false; }
                        it.harga = n.harga; it.stok = n.stok;
                        if (n.stok != null && it.qty > n.stok) {
                            berubah = true;
                            if (n.stok <= 0) return false;
                            it.qty = n.stok;
                        }
                        return true;
                    });
                    if (berubah) {
                        Alpine.store('toast').say('Stok berubah, keranjang disesuaikan');
                    }
                    cart.simpan();
                } catch (e) {}
            },
        }));
    });
})();