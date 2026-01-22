@php
    $flash = session('status');
@endphp

<div
    id="app-toast"
    data-message="{{ $flash }}"
    data-type="success"
    class="fixed left-1/2 top-6 z-[60] hidden -translate-x-1/2 transform transition-all duration-300 ease-out opacity-0"
    role="status"
    aria-live="polite"
>
    <div class="card-surface flex items-center gap-3 px-4 py-3 shadow-xl border border-border/80">
        <div class="h-9 w-9 rounded-full bg-forest text-card grid place-items-center text-sm">☕</div>
        <p class="text-sm font-semibold text-ink" data-toast-text></p>
        <button type="button" class="ml-2 text-muted hover:text-ink focus-ring" data-toast-close aria-label="Close toast">
            &#10005;
        </button>
    </div>
</div>
