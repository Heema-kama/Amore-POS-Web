<?php
require_once __DIR__ . '/../views/config.php';

$menuList = getActiveMenus();

$menusJs = array_map('menuUntukWeb', $menuList);

$judul = 'Pesan Makanan';
$beranda = true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../views/head.php'; ?>
    <script>window.AMORE_MENUS = <?= json_encode($menusJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
</head>
<body class="bg-leaf-50 font-sans text-ink antialiased" x-data="beranda(window.AMORE_MENUS)">

    <?php include __DIR__ . '/../views/header.php'; ?>

    <section class="relative overflow-hidden bg-gradient-to-br from-leaf-500 via-leaf-500 to-leaf-600">
        <div class="pointer-events-none absolute -left-16 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-sun-400/20"></div>

        <svg class="pointer-events-none absolute -right-6 top-5 w-44 animate-float drop-shadow-[0_10px_14px_rgba(14,58,27,.25)] sm:right-12 sm:top-4 sm:w-64 lg:right-24 lg:w-72" viewBox="0 0 200 170" aria-hidden="true">
            <path class="animate-steam" d="M96 30c-8-8 8-14 0-24" stroke="#fff" stroke-width="4" stroke-linecap="round" fill="none"/>
            <path class="animate-steam [animation-delay:.8s]" d="M122 26c-8-8 8-14 0-24" stroke="#fff" stroke-width="4" stroke-linecap="round" fill="none"/>
            <path d="M118 44 190 20" stroke="#fff" stroke-width="7" stroke-linecap="round" fill="none"/>
            <path d="M122 56 196 42" stroke="#fff" stroke-width="7" stroke-linecap="round" fill="none"/>
            <ellipse cx="108" cy="100" rx="88" ry="14" fill="#fff"/>
            <path d="M20 98h176c0 40-30 62-88 62S20 138 20 98z" fill="#fff"/>
            <path d="M32 116c50 12 114 12 152 0" stroke="#3AD138" stroke-width="4" fill="none" stroke-linecap="round"/>
            <path d="M62 134c30 8 62 8 92 0" stroke="#3AD138" stroke-width="4" fill="none" stroke-linecap="round"/>
            <circle cx="74" cy="86" r="22" fill="#FEC401"/>
            <circle cx="116" cy="80" r="27" fill="#FEC401"/>
            <circle cx="156" cy="88" r="19" fill="#FEC401"/>
            <path d="M46 92c-6-20 0-36 22-44M54 94c-4-16 2-30 18-38" stroke="#FEC401" stroke-width="5" fill="none" stroke-linecap="round"/>
        </svg>

        <div class="relative mx-auto max-w-5xl px-4 pb-7 pt-7 sm:pb-10 sm:pt-10">
            <div class="max-w-[62%] sm:max-w-md">
                <p class="text-sm font-bold text-leaf-900/80" x-text="salam()"></p>
                <h2 class="mt-1 font-display text-[32px] font-extrabold leading-[1.02] text-white drop-shadow-sm sm:text-5xl">Mau makan apa hari ini?</h2>
            </div>

            <div class="mt-5 max-w-md rounded-3xl bg-white p-3.5 shadow-pop">
                <label for="customerName" class="mb-1.5 block text-sm font-bold text-ink">Nama pemesan</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-leaf-600"><use href="#i-user"/></svg>
                    <input id="customerName" type="text" maxlength="40" autocomplete="given-name" placeholder="Tulis nama Anda"
                           x-data x-model="$store.cart.nama" @input="$store.cart.simpanNama()"
                           class="h-12 w-full rounded-2xl border-2 border-transparent bg-leaf-50 pl-11 pr-4 font-semibold text-ink outline-none transition placeholder:font-medium placeholder:text-leaf-800/40 focus:border-leaf-500 focus:bg-white">
                </div>
                <p class="mt-2 text-xs font-semibold text-leaf-800/70">Pesan dari meja, bayar di kasir.</p>
            </div>
        </div>
    </section>

    <main class="mx-auto max-w-5xl px-4 pb-32">

        <div class="sticky top-16 z-30 -mx-4 bg-leaf-50/90 px-4 pb-2 pt-4 backdrop-blur-md">
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-leaf-600"><use href="#i-search"/></svg>
                <input type="search" x-model="q" placeholder="Cari menu" aria-label="Cari menu"
                       class="h-12 w-full rounded-2xl border-2 border-leaf-100 bg-white pl-12 pr-11 font-semibold outline-none transition placeholder:font-medium placeholder:text-leaf-800/40 focus:border-leaf-500">
                <button type="button" x-cloak x-show="q" @click="q = ''" aria-label="Hapus pencarian"
                        class="absolute right-2 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full text-leaf-800/60 hover:bg-leaf-50">
                    <svg class="h-4 w-4"><use href="#i-x"/></svg>
                </button>
            </div>

            <div x-cloak x-show="kategori.length" class="no-scrollbar -mx-4 mt-3 flex gap-2 overflow-x-auto px-4 pb-1">
                <template x-for="k in kategori" :key="k">
                    <button type="button" @click="kat = k" :aria-pressed="kat === k"
                            :class="kat === k ? 'bg-ink text-white border-ink' : 'bg-white text-ink border-leaf-100 hover:border-leaf-400'"
                            class="h-10 shrink-0 rounded-full border-2 px-4 text-sm font-bold transition" x-text="k"></button>
                </template>
            </div>
        </div>

        <div class="mb-3 mt-4 flex items-baseline justify-between">
            <h3 class="font-display text-2xl font-extrabold">Menu tersedia</h3>
            <span class="text-sm font-semibold text-leaf-800/60" x-text="tampil.length + ' menu'"></span>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4">
            <template x-for="m in tampil" :key="m.id">
                <article class="group flex flex-col rounded-3xl bg-white p-2.5 shadow-card ring-1 ring-leaf-100 transition duration-200 hover:-translate-y-0.5"
                         :class="$store.cart.qty(m.id) > 0 && 'ring-2 !ring-leaf-500'">
                    <div class="relative aspect-square overflow-hidden rounded-2xl bg-leaf-100">
                        <div class="absolute inset-0 grid place-items-center text-leaf-300">
                            <svg class="h-12 w-12"><use href="#i-bowl"/></svg>
                        </div>
                        <img x-show="m.foto" :src="m.foto" :alt="m.nama" loading="lazy" @error="m.foto = ''"
                             class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                             :class="habis(m) && 'grayscale opacity-60'">

                        <span x-show="rendah(m)" x-text="'Sisa ' + m.stok"
                              class="absolute left-2 top-2 rounded-full bg-sun-400 px-2.5 py-1 text-xs font-extrabold text-ink shadow"></span>
                        <div x-show="habis(m)" class="absolute inset-0 grid place-items-center bg-ink/35">
                            <span class="rounded-full bg-white px-3.5 py-1.5 text-sm font-extrabold text-red-600 shadow">Habis</span>
                        </div>
                        <span x-show="$store.cart.qty(m.id) > 0" x-text="$store.cart.qty(m.id)"
                              class="absolute right-2 top-2 grid h-7 min-w-7 animate-pop place-items-center rounded-full bg-leaf-500 px-1.5 text-sm font-extrabold text-white shadow"></span>
                    </div>

                    <div class="flex flex-1 flex-col px-1 pt-2.5">
                        <h4 class="line-clamp-2 min-h-[2.3em] font-display text-[16px] font-bold leading-[1.15]" x-text="m.nama"></h4>
                        <p class="mt-1 font-display text-xl font-extrabold text-leaf-700" x-text="rp(m.harga)"></p>
                        <p x-show="m.stok != null" class="mt-1 flex items-center gap-1.5 text-[13px] font-extrabold"
                           :class="habis(m) ? 'text-red-600' : rendah(m) ? 'text-amber-700' : 'text-leaf-700'">
                            <svg class="h-3.5 w-3.5"><use href="#i-box"/></svg>
                            <span x-text="habis(m) ? 'Stok habis' : 'Stok ' + m.stok + ' porsi'"></span>
                        </p>

                        <div class="mt-3">
                            <button type="button" x-show="!habis(m) && $store.cart.qty(m.id) === 0"
                                    @click="$store.cart.tambah(m, $event.currentTarget)"
                                    class="flex h-11 w-full items-center justify-center gap-1.5 rounded-2xl bg-sun-400 font-display text-base font-bold text-ink shadow-btn transition hover:brightness-105 active:translate-y-0.5 active:shadow-none">
                                <svg class="h-4 w-4"><use href="#i-plus"/></svg>Tambah
                            </button>

                            <div x-show="!habis(m) && $store.cart.qty(m.id) > 0"
                                 class="flex h-11 w-full items-center justify-between rounded-2xl bg-ink text-white">
                                <button type="button" @click="$store.cart.turun(m.id)" :aria-label="'Kurangi ' + m.nama"
                                        class="grid h-11 w-11 place-items-center rounded-2xl transition hover:bg-white/10 active:scale-90"><svg class="h-4 w-4"><use href="#i-minus"/></svg></button>
                                <span class="font-display text-lg font-extrabold tabular-nums" x-text="$store.cart.qty(m.id)"></span>
                                <button type="button" @click="$store.cart.tambah(m, $event.currentTarget)" :aria-label="'Tambah ' + m.nama"
                                        class="grid h-11 w-11 place-items-center rounded-2xl transition hover:bg-white/10 active:scale-90"><svg class="h-4 w-4"><use href="#i-plus"/></svg></button>
                            </div>

                            <div x-show="habis(m)" class="grid h-11 w-full place-items-center rounded-2xl bg-leaf-50 text-sm font-bold text-leaf-800/50">Belum tersedia</div>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        <div x-cloak x-show="tampil.length === 0" class="mt-4 rounded-3xl border-2 border-dashed border-leaf-200 bg-white px-6 py-12 text-center">
            <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-leaf-50 text-leaf-400">
                <svg class="h-8 w-8"><use href="#i-search"/></svg>
            </div>
            <p class="mt-3 font-display text-xl font-bold" x-text="menus.length ? 'Menu tidak ditemukan' : 'Menu belum tersedia'"></p>
            <p class="mt-1 text-sm text-leaf-800/70" x-text="menus.length ? 'Coba kata lain atau pilih kategori Semua.' : 'Coba muat ulang halaman sebentar lagi.'"></p>
            <button type="button" x-show="menus.length" @click="q = ''; kat = 'Semua'"
                    class="mt-5 h-11 rounded-2xl bg-leaf-50 px-5 font-bold text-leaf-700 hover:bg-leaf-100">Tampilkan semua menu</button>
        </div>
    </main>

    <?php include __DIR__ . '/../views/cart_drawer.php'; ?>
    <?php include __DIR__ . '/../views/footer.php'; ?>
</body>
</html>