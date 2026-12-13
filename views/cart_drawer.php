<?php
// 
?>

<button x-data x-cloak type="button" @click="$store.cart.buka()" x-show="$store.cart.count > 0 && !$store.cart.open"
    x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-8 opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition duration-150 ease-in"
    x-transition:leave-end="translate-y-8 opacity-0"
    class="safe-bottom fixed inset-x-0 bottom-0 z-40 mx-auto flex w-[calc(100%-2rem)] max-w-md items-center gap-3 rounded-3xl bg-ink p-2.5 pl-5 text-left text-white shadow-pop mb-4">
    <span class="min-w-0 flex-1 leading-tight">
        <span class="block text-xs font-semibold text-white/70"><span x-text="$store.cart.count"></span> item</span>
        <span class="block font-display text-xl font-bold" x-text="rp($store.cart.total)"></span>
    </span>
    <span class="flex h-12 items-center gap-2 rounded-2xl bg-sun-400 px-5 font-extrabold text-ink">
        Lihat keranjang
        <svg class="h-4 w-4">
            <use href="#i-arrow-right" />
        </svg>
    </span>
</button>

<div x-data x-cloak x-show="$store.cart.open"
    x-effect="document.body.classList.toggle('overflow-hidden', $store.cart.open)"
    @keydown.escape.window="$store.cart.tutup()" class="fixed inset-0 z-[70]" role="dialog" aria-modal="true"
    aria-label="Keranjang">

    <div class="absolute inset-0 bg-ink/55 backdrop-blur-sm" x-show="$store.cart.open"
        x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition duration-200"
        x-transition:leave-end="opacity-0" @click="$store.cart.tutup()"></div>

    <section
        class="absolute inset-x-0 bottom-0 flex max-h-[92dvh] flex-col rounded-t-[28px] bg-white shadow-pop sm:inset-y-0 sm:left-auto sm:right-0 sm:max-h-none sm:w-[430px] sm:rounded-none sm:rounded-l-[28px]"
        x-show="$store.cart.open" x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="translate-y-full sm:translate-y-0 sm:translate-x-full"
        x-transition:enter-end="translate-y-0 sm:translate-x-0" x-transition:leave="transition duration-200 ease-in"
        x-transition:leave-start="translate-y-0 sm:translate-x-0"
        x-transition:leave-end="translate-y-full sm:translate-y-0 sm:translate-x-full">

        <div class="mx-auto mt-2.5 h-1.5 w-11 rounded-full bg-leaf-200 sm:hidden"></div>

        <template x-if="$store.cart.done">
            <div class="flex flex-1 flex-col items-center justify-center px-6 py-10 text-center">
                <div
                    class="grid h-24 w-24 animate-pop place-items-center rounded-full bg-leaf-500 text-white shadow-[0_12px_30px_-8px_rgba(58,209,56,.7)]">
                    <svg class="h-12 w-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path class="draw" d="m5 12.5 4.5 4.5L19 7.5" />
                    </svg>
                </div>
                <h2 class="mt-6 animate-rise font-display text-3xl font-extrabold text-ink">Pesanan terkirim</h2>
                <p class="mt-2 max-w-xs animate-rise text-leaf-800/80" style="animation-delay:.1s">
                    Atas nama <strong class="text-ink" x-text="$store.cart.done.nama"></strong>.
                    Kasir sudah menerima pesanan Anda. Tunggu sampai nama Anda dipanggil.
                </p>
                <div class="mt-5 animate-rise rounded-2xl bg-leaf-50 px-5 py-3" style="animation-delay:.18s">
                    <span class="text-sm font-semibold text-leaf-800/80"><span x-text="$store.cart.done.jumlah"></span>
                        item &middot; Total</span>
                    <span class="ml-1 font-display text-xl font-extrabold text-leaf-700"
                        x-text="rp($store.cart.done.total)"></span>
                </div>
                <div class="mt-8 flex w-full animate-rise flex-col gap-3" style="animation-delay:.26s">
                    <a href="<?= BASE_URL ?>/status.php"
                        class="flex h-14 items-center justify-center gap-2 rounded-2xl bg-sun-400 font-display text-lg font-bold text-ink shadow-btn transition active:translate-y-0.5 active:shadow-none">
                        <svg class="h-5 w-5">
                            <use href="#i-receipt" />
                        </svg>
                        Lacak pesanan
                    </a>
                    <button type="button" @click="$store.cart.tutup()"
                        class="h-12 rounded-2xl font-bold text-leaf-700 transition hover:bg-leaf-50">Pesan lagi</button>
                </div>
            </div>
        </template>

        <template x-if="!$store.cart.done">
            <div class="flex min-h-0 flex-1 flex-col">
                <div class="flex items-center justify-between px-5 pb-3 pt-3 sm:pt-5">
                    <div>
                        <h2 class="font-display text-2xl font-extrabold text-ink">Keranjang</h2>
                        <p class="text-sm font-semibold text-leaf-700" x-show="$store.cart.count > 0"><span
                                x-text="$store.cart.count"></span> item dipilih</p>
                    </div>
                    <button type="button" @click="$store.cart.tutup()" aria-label="Tutup keranjang"
                        class="grid h-10 w-10 place-items-center rounded-full bg-leaf-50 text-ink transition hover:bg-leaf-100">
                        <svg class="h-5 w-5">
                            <use href="#i-x" />
                        </svg>
                    </button>
                </div>

                <div x-show="$store.cart.items.length === 0"
                    class="flex flex-1 flex-col items-center justify-center px-8 py-14 text-center">
                    <div class="grid h-20 w-20 place-items-center rounded-full bg-leaf-50 text-leaf-400">
                        <svg class="h-10 w-10">
                            <use href="#i-bowl" />
                        </svg>
                    </div>
                    <p class="mt-4 font-display text-xl font-bold text-ink">Keranjang masih kosong</p>
                    <p class="mt-1 text-sm text-leaf-800/70">Pilih menu favorit Anda, lalu kembali ke sini.</p>
                    <button type="button" @click="$store.cart.tutup()"
                        class="mt-6 h-12 rounded-2xl bg-sun-400 px-6 font-display text-base font-bold text-ink shadow-btn">Lihat
                        menu</button>
                </div>

                <div x-show="$store.cart.items.length > 0" class="min-h-0 flex-1 overflow-y-auto px-5">
                    <ul class="divide-y divide-leaf-100">
                        <template x-for="it in $store.cart.items" :key="it.id">
                            <li class="flex gap-3 py-3.5">
                                <div
                                    class="relative grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-2xl bg-leaf-100 text-leaf-400">
                                    <svg class="h-7 w-7">
                                        <use href="#i-bowl" />
                                    </svg>
                                    <img x-show="it.foto" :src="it.foto" alt="" @error="it.foto = ''"
                                        class="absolute inset-0 h-full w-full object-cover">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="font-display text-[17px] font-bold leading-tight text-ink"
                                            x-text="it.nama"></p>
                                        <button type="button" @click="$store.cart.hapus(it.id)"
                                            :aria-label="'Hapus ' + it.nama"
                                            class="-mr-1 grid h-8 w-8 shrink-0 place-items-center rounded-full text-red-600/80 transition hover:bg-red-50">
                                            <svg class="h-4 w-4">
                                                <use href="#i-trash" />
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-xs font-semibold text-leaf-800/60"
                                        x-text="rp(it.harga) + ' per porsi'"></p>
                                    <div class="mt-2 flex items-center justify-between">
                                        <div class="flex h-9 items-center rounded-full bg-leaf-50">
                                            <button type="button" @click="$store.cart.turun(it.id)"
                                                :aria-label="'Kurangi ' + it.nama"
                                                class="grid h-9 w-9 place-items-center rounded-full text-ink transition hover:bg-leaf-100"><svg
                                                    class="h-4 w-4">
                                                    <use href="#i-minus" />
                                                </svg></button>
                                            <span class="w-7 text-center font-extrabold tabular-nums"
                                                x-text="it.qty"></span>
                                            <button type="button" @click="$store.cart.naik(it.id)"
                                                :aria-label="'Tambah ' + it.nama"
                                                class="grid h-9 w-9 place-items-center rounded-full text-ink transition hover:bg-leaf-100"><svg
                                                    class="h-4 w-4">
                                                    <use href="#i-plus" />
                                                </svg></button>
                                        </div>
                                        <p class="font-display text-lg font-extrabold text-leaf-700"
                                            x-text="rp(it.qty * it.harga)"></p>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </ul>

                    <div class="pb-4 pt-2">
                        <label for="namaLaci" class="mb-1.5 block text-sm font-bold text-ink">Nama pemesan</label>
                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-leaf-600">
                                <use href="#i-user" />
                            </svg>
                            <input id="namaLaci" type="text" maxlength="40" autocomplete="given-name"
                                placeholder="Tulis nama Anda" x-model="$store.cart.nama"
                                @input="$store.cart.simpanNama()"
                                :class="$store.cart.namaError ? 'border-red-500 bg-red-50' : 'border-transparent bg-leaf-50 focus:border-leaf-500 focus:bg-white'"
                                class="h-12 w-full rounded-2xl border-2 pl-11 pr-4 font-semibold text-ink outline-none transition placeholder:font-medium placeholder:text-leaf-800/40">
                        </div>
                        <p x-show="$store.cart.namaError" class="mt-1.5 text-xs font-bold text-red-600">Isi nama dulu
                            supaya kasir tahu pesanan ini milik siapa.</p>
                    </div>
                </div>

                <div x-show="$store.cart.items.length > 0"
                    class="safe-bottom border-t border-leaf-100 bg-white px-5 pt-4">
                    <div x-show="$store.cart.error"
                        class="mb-3 flex items-start gap-2 rounded-2xl bg-red-50 p-3 text-sm font-semibold text-red-700">
                        <svg class="mt-0.5 h-5 w-5 shrink-0">
                            <use href="#i-alert" />
                        </svg>
                        <span x-text="$store.cart.error"></span>
                    </div>
                    <div class="mb-3 flex items-end justify-between">
                        <span class="font-semibold text-leaf-800/70">Total</span>
                        <span class="font-display text-3xl font-extrabold leading-none text-ink"
                            x-text="rp($store.cart.total)"></span>
                    </div>
                    <button type="button" @click="$store.cart.kirim()" :disabled="$store.cart.sending"
                        class="flex h-14 w-full items-center justify-center gap-2 rounded-2xl bg-sun-400 font-display text-lg font-bold text-ink shadow-btn transition active:translate-y-0.5 active:shadow-none disabled:cursor-wait disabled:opacity-70">
                        <svg x-show="$store.cart.sending" class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" opacity=".25" />
                            <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3"
                                stroke-linecap="round" />
                        </svg>
                        <svg x-show="!$store.cart.sending" class="h-5 w-5">
                            <use href="#i-send" />
                        </svg>
                        <span x-text="$store.cart.sending ? 'Mengirim...' : 'Kirim pesanan ke kasir'"></span>
                    </button>
                </div>
            </div>
        </template>
    </section>
</div>