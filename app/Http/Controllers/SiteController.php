<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        $featured = MenuItem::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('price')
            ->take(6)
            ->get();

        $testimonials = [
            [
                'name' => 'Ava, Surry Hills local',
                'role' => 'Design lead',
                'quote' => 'Bean & Bloom is my reset between meetings—calm music, exacting coffee, thoughtful people.',
            ],
            [
                'name' => 'Marcus, photographer',
                'role' => 'Weekend regular',
                'quote' => 'Their single-origin pour over rivals any specialty bar in Sydney.',
            ],
            [
                'name' => 'Sophie, florist',
                'role' => 'Neighbour',
                'quote' => 'I send clients here before appointments. The pastries and oat vanilla latte never miss.',
            ],
        ];

        $highlights = [
            'Small-batch roasting with rotating local partners',
            'House-made syrups & alt-milk friendly bar',
            'Pick-up ready in under 10 minutes',
        ];

        return view('home', [
            'featured' => $featured,
            'testimonials' => $testimonials,
            'highlights' => $highlights,
        ]);
    }

    public function menu(Request $request)
    {
        $search = trim($request->get('q', ''));
        $dietary = $request->get('dietary');

        $categories = Category::with(['menuItems' => function ($query) use ($search, $dietary) {
            $query->where('is_active', true);

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            if ($dietary) {
                $query->whereJsonContains('dietary_tags', $dietary);
            }

            $query->orderBy('is_featured', 'desc')->orderBy('name');
        }])
            ->whereHas('menuItems', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('display_order')
            ->get();

        $dietaryTags = MenuItem::where('is_active', true)
            ->whereNotNull('dietary_tags')
            ->pluck('dietary_tags')
            ->flatten()
            ->unique()
            ->filter()
            ->values();

        return view('menu', [
            'categories' => $categories,
            'dietaryTags' => $dietaryTags,
            'search' => $search,
            'selectedDietary' => $dietary,
        ]);
    }

    public function locations()
    {
        $hours = [
            ['day' => 'Monday - Friday', 'hours' => '6:30am - 4:30pm'],
            ['day' => 'Saturday', 'hours' => '7:00am - 4:00pm'],
            ['day' => 'Sunday', 'hours' => '7:30am - 3:00pm'],
        ];

        $mapEmbed = 'https://maps.google.com/maps?q=123%20Crown%20St%2C%20Surry%20Hills%20NSW&t=&z=15&ie=UTF8&iwloc=&output=embed';
        $holidayNotice = 'Holiday hours: ANZAC Day 8:00am - 2:00pm, closed Christmas Day.';

        return view('locations', [
            'hours' => $hours,
            'mapEmbed' => $mapEmbed,
            'holidayNotice' => $holidayNotice,
        ]);
    }
}
