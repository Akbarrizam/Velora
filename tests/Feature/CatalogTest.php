<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_homepage_displays_products(): void
    {
        $category = Category::factory()->create(['name' => 'Fashion']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Jaket Denim Keren',
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Jaket Denim Keren');
        $response->assertSee('Fashion');
    }

    public function test_catalog_can_filter_by_category(): void
    {
        $catElectronics = Category::factory()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $catBooks = Category::factory()->create(['name' => 'Buku', 'slug' => 'buku']);

        $keyboard = Product::factory()->create([
            'category_id' => $catElectronics->id,
            'name' => 'Mechanical Keyboard',
        ]);

        $novel = Product::factory()->create([
            'category_id' => $catBooks->id,
            'name' => 'Novel Petualangan',
        ]);

        $response = $this->get(route('home', ['category' => 'elektronik']));

        $response->assertOk();
        $response->assertSee('Mechanical Keyboard');
        $response->assertDontSee('Novel Petualangan');
    }

    public function test_catalog_can_search_products(): void
    {
        $productA = Product::factory()->create(['name' => 'Kamera Mirrorless Sony']);
        $productB = Product::factory()->create(['name' => 'Headphone Bluetooth']);

        $response = $this->get(route('home', ['search' => 'Mirrorless']));

        $response->assertOk();
        $response->assertSee('Kamera Mirrorless Sony');
        $response->assertDontSee('Headphone Bluetooth');
    }

    public function test_product_detail_page_can_be_viewed(): void
    {
        $product = Product::factory()->create([
            'name' => 'Sepatu Sneakers Pria',
            'slug' => 'sepatu-sneakers-pria',
            'price' => 450000,
            'stock' => 15,
            'description' => 'Sepatu sneakers berkualitas tinggi.',
            'is_active' => true,
        ]);

        $response = $this->get(route('products.show', $product->slug));

        $response->assertOk();
        $response->assertSee('Sepatu Sneakers Pria');
        $response->assertSee('450.000');
        $response->assertSee('Sepatu sneakers berkualitas tinggi.');
    }

    public function test_inactive_product_returns_404(): void
    {
        $product = Product::factory()->create([
            'slug' => 'produk-nonaktif',
            'is_active' => false,
        ]);

        $response = $this->get(route('products.show', $product->slug));

        $response->assertNotFound();
    }
}
