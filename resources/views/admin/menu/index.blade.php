@extends('layouts.app')

@section('title', 'Manage Menu | Bean & Bloom')

@section('content')
    <x-admin-shell title="Menu" subtitle="Add, edit, or pause menu items. Manage media and dietary tags.">
        <div id="image-generator" data-url="{{ route('admin.menu.generate_image') }}"></div>

        <div class="grid gap-4 md:grid-cols-[1.1fr_0.9fr]">
            <x-card class="p-6 space-y-4">
                <div class="flex items-center justify-between" id="add-menu-item">
                    <h2 class="text-xl font-semibold text-ink">Add menu item</h2>
                    <div class="flex gap-2">
                        <x-button type="submit" form="add-menu-form" class="text-sm">Save</x-button>
                    </div>
                </div>
                <form id="add-menu-form" action="{{ route('admin.menu.store') }}" method="POST" class="space-y-3" enctype="multipart/form-data">
                        @csrf
                        <x-form-field label="Name" name="name" required />
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <label for="category_id" class="text-sm font-semibold text-muted">Category</label>
                                <select name="category_id" id="category_id" class="w-full rounded-xl border border-border bg-card px-3 py-2.5 text-sm text-ink shadow-sm focus:border-forest focus:ring-2 focus:ring-forest/60" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-form-field label="Price" name="price" type="number" step="0.1" min="1" required />
                        </div>
                        <x-form-field label="Dietary tags" name="dietary_tags" placeholder="vegan, dairy-free, gluten-friendly" />
                        <x-form-field label="Image URL" name="image" type="url" placeholder="https://..." />
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-semibold text-muted">Upload image</label>
                                <input type="file" name="image_upload" accept="image/*" class="mt-1 w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-ink focus:border-forest focus:ring-2 focus:ring-forest/60">
                                <p class="text-xs text-muted mt-1">Optional upload (max 3MB). Stored locally.</p>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-muted">Generative</label>
                                <x-button type="button" variant="ghost" class="w-full justify-center text-sm" data-generate-image>Generate image</x-button>
                                <p class="text-xs text-muted">Fills image URL with a curated cafe shot.</p>
                            </div>
                        </div>
                        <x-form-field label="Description" name="description" as="textarea" />
                        <div class="flex flex-wrap items-center gap-4 text-sm text-muted">
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="is_featured" class="rounded border-border text-forest focus:ring-forest/60">
                                Featured
                            </label>
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="is_active" class="rounded border-border text-forest focus:ring-forest/60" checked>
                                Active
                            </label>
                        </div>
                        <x-button type="submit" class="w-full justify-center">Create item</x-button>
                    </form>
                </x-card>

                <x-card class="p-6 space-y-4">
                    <h2 class="text-xl font-semibold text-ink">Add category</h2>
                    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <x-form-field label="Category name" name="name" required />
                        <x-button type="submit" class="w-full justify-center">Create category</x-button>
                    </form>
                    <div class="rounded-xl border border-border bg-soft px-4 py-3 text-sm text-muted">
                        Current dietary tags:
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($dietaryTags as $tag)
                                <span class="rounded-full bg-card px-3 py-1 text-xs font-semibold text-ink shadow-sm">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </x-card>
            </div>

            @php
                $allItems = $categories->flatMap->menuItems;
            @endphp

            <x-card class="p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-ink">Menu items</h2>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-muted">{{ $allItems->count() }} total</span>
                        <a href="#add-menu-item" class="hidden sm:block">
                            <x-button variant="ghost" class="text-sm">Add item</x-button>
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-[0.08em] text-muted">
                            <tr>
                                <th class="px-3 py-2">Name</th>
                                <th class="px-3 py-2">Category</th>
                                <th class="px-3 py-2">Price</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2">Updated</th>
                                <th class="px-3 py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($allItems as $item)
                                <tr class="border-t border-border/70">
                                    <td class="px-3 py-2 font-semibold text-ink">{{ $item->name }}</td>
                                    <td class="px-3 py-2 text-muted">{{ $item->category?->name }}</td>
                                    <td class="px-3 py-2 font-semibold text-ink">${{ number_format($item->price, 2) }}</td>
                                    <td class="px-3 py-2">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->is_active ? 'bg-soft text-forest' : 'bg-card text-muted border border-border' }}">
                                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        @if ($item->is_featured)
                                            <span class="ml-1 rounded-full bg-forest px-2 py-1 text-[11px] font-semibold text-card">Featured</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-muted">{{ $item->updated_at?->format('M d, g:i a') }}</td>
                                    <td class="px-3 py-2">
                                        <button
                                            type="button"
                                            class="text-sm font-semibold text-forest hover:underline"
                                            data-menu-edit
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->name }}"
                                            data-category="{{ $item->category_id }}"
                                            data-price="{{ $item->price }}"
                                            data-description="{{ $item->description }}"
                                            data-tags="{{ implode(',', $item->dietary_tags ?? []) }}"
                                            data-image="{{ $item->image }}"
                                            data-featured="{{ $item->is_featured ? '1' : '0' }}"
                                            data-active="{{ $item->is_active ? '1' : '0' }}"
                                            data-update-url="{{ route('admin.menu.update', $item) }}"
                                            data-delete-url="{{ route('admin.menu.destroy', $item) }}"
                                        >
                                            Manage
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-3 py-3 text-muted" colspan="6">No items yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

        </div>

        <div id="menu-drawer" class="fixed inset-0 z-[70] hidden items-start justify-end bg-black/40 backdrop-blur-sm p-4">
            <div class="w-full max-w-md rounded-2xl bg-card p-5 shadow-2xl overflow-y-auto max-h-[90vh]">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-xl font-semibold text-ink">Edit menu item</h3>
                    <button type="button" class="text-muted hover:text-ink" data-menu-drawer-close aria-label="Close">✕</button>
                </div>
                <form id="menu-drawer-form" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <x-form-field label="Name" name="name" required />
                    <div class="grid gap-2 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="text-sm font-semibold text-muted">Category</label>
                            <select name="category_id" class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-ink focus:border-forest focus:ring-2 focus:ring-forest/60">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-form-field label="Price" name="price" type="number" step="0.1" min="1" required />
                    </div>
                    <x-form-field label="Dietary tags" name="dietary_tags" placeholder="vegan, dairy-free" />
                    <x-form-field label="Image URL" name="image" type="url" placeholder="https://..." />
                    <input type="file" name="image_upload" accept="image/*" class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-ink focus:border-forest focus:ring-2 focus:ring-forest/60">
                    <x-form-field label="Description" name="description" as="textarea" />
                    <div class="flex flex-wrap items-center gap-3 text-sm text-muted">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_featured" value="1" class="rounded border-border text-forest focus:ring-forest/60">
                            Featured
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1" class="rounded border-border text-forest focus:ring-forest/60">
                            Active
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-2">
                        <x-button type="submit" class="w-full justify-center text-sm">Save changes</x-button>
                        <button type="button" class="text-sm font-semibold text-red-600" data-menu-drawer-delete>Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </x-admin-shell>
@endsection
