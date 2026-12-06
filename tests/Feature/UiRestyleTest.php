<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiRestyleTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_renders_restyled_shell_and_cards(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        Product::create([
            'name' => 'Mouse Nirkabel',
            'description' => 'Sensor 16000 DPI',
            'price' => 150000,
            'category_id' => $category->id,
        ]);

        $response = $this->get('/products');

        $response->assertOk();
        $response->assertSee('data-nav-rail', false);
        $response->assertSee('data-filter-input', false);
        $response->assertSee('data-product-card', false);
        $response->assertSee('Mouse Nirkabel');
    }

    public function test_products_index_shows_honest_empty_state(): void
    {
        $response = $this->get('/products');

        $response->assertOk();
        $response->assertSee('Belum ada produk');
    }

    public function test_categories_index_renders_restyled_cards(): void
    {
        $category = Category::create(['name' => 'Aksesoris']);
        Product::create([
            'name' => 'Tali Jam',
            'price' => 50000,
            'category_id' => $category->id,
        ]);

        $response = $this->get('/categories');

        $response->assertOk();
        $response->assertSee('data-nav-rail', false);
        $response->assertSee('data-category-card', false);
        $response->assertSee('Aksesoris');
    }
}