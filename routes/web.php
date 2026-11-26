<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = [
        [
            'id' => 1,
            'name' => 'Mechanical Keyboard 65%',
            'category' => 'Gadget',
            'price' => 850000,
            'badge' => 'HOT',
            'badge_color' => 'bg-[#FF6B6B]',
            'image' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id' => 2,
            'name' => 'Hoodie Boxy Heavyweight',
            'category' => 'Apparel',
            'price' => 320000,
            'badge' => 'BARU',
            'badge_color' => 'bg-[#4ADE80]',
            'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id' => 3,
            'name' => 'Tote Bag Kanvas Tebal',
            'category' => 'Aksesoris',
            'price' => 115000,
            'badge' => '-20%',
            'badge_color' => 'bg-[#FFDE00]',
            'image' => 'https://images.unsplash.com/photo-1597484661643-2f5fef640dd1?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id' => 4,
            'name' => 'Headphone Wireless Retro',
            'category' => 'Gadget',
            'price' => 640000,
            'badge' => 'LIMITED',
            'badge_color' => 'bg-[#38BDF8]',
            'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80',
        ],
    ];

    return view('shop.index', compact('products'));
})->name('shop.index');