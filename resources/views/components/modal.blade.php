@props(['id'])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
    <div class="card-surface relative w-full max-w-xl p-6" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
        <button type="button" class="absolute right-3 top-3 text-muted hover:text-ink focus-ring js-modal-close" aria-label="Close">
            &#10005;
        </button>
        {{ $slot }}
    </div>
</div>
