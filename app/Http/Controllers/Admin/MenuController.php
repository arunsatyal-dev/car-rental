<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::with(['menuItems' => function ($query) {
            $query->orderBy('is_featured', 'desc')->orderBy('name');
        }])->orderBy('display_order')->get();

        $dietaryTags = MenuItem::whereNotNull('dietary_tags')
            ->pluck('dietary_tags')
            ->flatten()
            ->unique()
            ->filter()
            ->values();

        return view('admin.menu.index', [
            'categories' => $categories,
            'dietaryTags' => $dietaryTags,
            'sampleImages' => $this->sampleImages(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:1'],
            'dietary_tags' => ['nullable', 'string'],
            'image' => ['nullable', 'url'],
            'image_upload' => ['nullable', 'image', 'max:3072'],
        ]);

        $slug = Str::slug($data['name']);
        if (MenuItem::where('slug', $slug)->exists()) {
            $slug .= '-' . MenuItem::count();
        }

        $imagePath = $data['image'] ?? null;
        if ($request->hasFile('image_upload')) {
            $path = $request->file('image_upload')->store('menu-images', 'public');
            $imagePath = asset('storage/' . $path);
        }

        MenuItem::create([
            'name' => $data['name'],
            'slug' => $slug,
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'dietary_tags' => $this->parseTags($data['dietary_tags'] ?? ''),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'image' => $imagePath,
        ]);

        return back()->with('status', 'Menu item created.');
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:1'],
            'dietary_tags' => ['nullable', 'string'],
            'image' => ['nullable', 'url'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'image_upload' => ['nullable', 'image', 'max:3072'],
        ]);

        $slug = $menuItem->slug;
        if ($menuItem->name !== $data['name']) {
            $slug = Str::slug($data['name']);
            if (MenuItem::where('slug', $slug)->where('id', '!=', $menuItem->id)->exists()) {
                $slug .= '-' . $menuItem->id;
            }
        }

        $imagePath = $data['image'] ?? $menuItem->image;
        if ($request->hasFile('image_upload')) {
            $path = $request->file('image_upload')->store('menu-images', 'public');
            $imagePath = asset('storage/' . $path);
        }

        $menuItem->update([
            'name' => $data['name'],
            'slug' => $slug,
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'dietary_tags' => $this->parseTags($data['dietary_tags'] ?? ''),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'image' => $imagePath,
        ]);

        return back()->with('status', 'Menu item updated.');
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();

        return back()->with('status', 'Menu item removed.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $slug = Str::slug($data['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . Category::count();
        }

        Category::create([
            'name' => $data['name'],
            'slug' => $slug,
            'display_order' => (Category::max('display_order') ?? 0) + 1,
        ]);

        return back()->with('status', 'Category added.');
    }

    protected function parseTags(string $value): array
    {
        return collect(explode(',', $value))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->values()
            ->all();
    }

    public function generateImage()
    {
        $samples = $this->sampleImages();

        return response()->json([
            'url' => $samples[array_rand($samples)],
        ]);
    }

    protected function sampleImages(): array
    {
        return [
            'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1436491911682-72ab1d398f59?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1517705008128-361805f42e86?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1527169402691-feff5539e52c?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1497534446932-c925b458314e?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1509365465985-25d11c17e812?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=900&q=80',
        ];
    }
}
