<?php
// 
?>

<div x-data x-cloak x-show="$store.toast.show" x-transition:enter="transition duration-200 ease-out"
    x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0" role="status" aria-live="polite"
    class="fixed bottom-28 left-1/2 z-[95] max-w-[90vw] -translate-x-1/2 rounded-2xl bg-ink px-4 py-2.5 text-center text-sm font-bold text-white shadow-pop">
    <span x-text="$store.toast.msg"></span>
</div>