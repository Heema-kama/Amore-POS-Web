<?php
$beranda = $beranda ?? false;
include __DIR__ . '/icons.php';
?>

<header x-data class="sticky top-0 z-50 border-b border-leaf-100 bg-white/85 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-3 px-4">
        <a href="<?= BASE_URL ?>/index.php" class="flex min-w-0 items-center gap-3">
            <img src="<?= BASE_URL ?>/assets/logo.jpeg" alt="Logo Amore" width="44" height="44"
                class="h-11 w-11 shrink-0 rounded-xl shadow-sm">
            <div class="min-w-0">
                <h1 class="truncate font-display text-[17px] font-bold leading-none text-ink">Mie Ayam &amp; Bakso Amore
                </h1>
                <p class="mt-1 text-xs font-semibold text-leaf-700">Pesan online</p>
            </div>
        </a>

        <div class="flex shrink-0 items-center gap-2">
            <a href="<?= BASE_URL ?>/status.php"
                class="flex h-11 items-center gap-2 rounded-full bg-leaf-50 px-3.5 text-sm font-bold text-ink transition hover:bg-leaf-100 sm:px-4"
                aria-label="Pesanan saya">
                <svg class="h-5 w-5">
                    <use href="#i-receipt" />
                </svg>
                <span class="hidden sm:inline">Pesanan saya</span>
            </a>

            <?php if ($beranda): ?>
                <button type="button" id="cartBtn" @click="$store.cart.buka()" aria-label="Buka keranjang"
                    class="relative grid h-11 w-11 place-items-center rounded-full bg-ink text-white transition hover:bg-leaf-800 active:scale-95">
                <?php else: ?>
                    <a id="cartBtn" href="<?= BASE_URL ?>/index.php?keranjang=1" aria-label="Buka keranjang"
                        class="relative grid h-11 w-11 place-items-center rounded-full bg-ink text-white transition hover:bg-leaf-800 active:scale-95">
                    <?php endif; ?>
                    <svg class="h-5 w-5">
                        <use href="#i-cart" />
                    </svg>
                    <span x-cloak x-show="$store.cart.count > 0" x-text="$store.cart.count"
                        :class="$store.cart.bump && 'animate-bump'"
                        class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full border-2 border-white bg-sun-400 px-1 text-[11px] font-extrabold leading-none text-ink"></span>
                    <?= $beranda ? '</button>' : '</a>' ?>
        </div>
    </div>
</header>