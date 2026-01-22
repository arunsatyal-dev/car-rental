<footer class="mt-16 border-t border-border/80 bg-card/70">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 md:grid-cols-4">
        <div class="space-y-3">
            <div class="font-display text-xl">Bean & Bloom</div>
            <p class="text-sm text-muted">123 Crown St, Surry Hills NSW</p>
            <p class="text-sm text-muted">7 days • Pickup & dine-in</p>
            <p class="text-sm text-muted">hello@beanbloom.au</p>
        </div>
        <div class="space-y-3">
            <div class="font-semibold text-ink">Hours</div>
            <p class="text-sm text-muted">Mon-Fri: 6:30a - 4:30p</p>
            <p class="text-sm text-muted">Sat: 7:00a - 4:00p</p>
            <p class="text-sm text-muted">Sun: 7:30a - 3:00p</p>
        </div>
        <div class="space-y-3">
            <div class="font-semibold text-ink">Visit</div>
            <a href="{{ route('menu') }}" class="block text-sm text-muted hover:text-ink">Menu</a>
            <a href="{{ route('order.show') }}" class="block text-sm text-muted hover:text-ink">Order pickup</a>
            <a href="{{ route('contact.form') }}" class="block text-sm text-muted hover:text-ink">Contact</a>
            <a href="{{ route('admin.login') }}" class="block text-sm text-muted hover:text-ink">Admin / CMS</a>
        </div>
        <div class="space-y-3">
            <div class="font-semibold text-ink">Stay in the loop</div>
            <p class="text-sm text-muted">Seasonal drops, cupping events, brew tips.</p>
            <x-button href="{{ route('order.show') }}" class="w-full justify-center">Order now</x-button>
        </div>
    </div>
    <div class="border-t border-border/60 py-4 text-center text-xs text-muted">
        Crafted in Sydney · Modern cozy, premium, warm
    </div>
</footer>
