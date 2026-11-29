<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_and_category_relationship(): void
    {
        $category = Category::create(['name' => 'Informatique']);
        $response = $this->postJson('/api/products', [
            'name' => 'Portable', 'price' => 999.50, 'quantity' => 5, 'category_id' => $category->id,
        ])->assertCreated()->assertJsonPath('data.price', '999.50');
        $id = $response->json('data.id');
        $this->assertSame($category->id, Product::findOrFail($id)->category->id);
        $this->assertCount(1, $category->products);
        $this->getJson("/api/products/$id")->assertOk()->assertJsonPath('data.name', 'Portable');
        $this->patchJson("/api/products/$id", ['quantity' => 7])
            ->assertOk()->assertJsonPath('data.quantity', 7)->assertJsonPath('data.name', 'Portable');
        $this->deleteJson("/api/products/$id")->assertNoContent();
        $this->getJson("/api/products/$id")->assertNotFound();
    }

    public function test_invalid_input_and_unknown_category_are_rejected(): void
    {
        $this->postJson('/api/products', ['name' => '', 'price' => -1, 'quantity' => -5, 'category_id' => 99])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'price', 'quantity', 'category_id']);
        $this->postJson('/api/products', ['name' => 'P', 'price' => '1000000.00', 'quantity' => 1])
            ->assertUnprocessable()->assertJsonValidationErrors('price');
        $this->getJson('/api/products?price_min=100&price_max=10')
            ->assertUnprocessable()->assertJsonValidationErrors('price_max');
        $this->getJson('/api/products?price_max=10')->assertOk();
    }

    public function test_filter_sort_pagination_and_safe_fallback(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Product::create(['name' => "Produit $i", 'price' => $i, 'quantity' => 13 - $i]);
        }
        $this->getJson('/api/products?price_min=2&price_max=12&sort=price,quantity&direction=desc')
            ->assertOk()->assertJsonPath('meta.total', 11)->assertJsonPath('data.0.price', '12.00')
            ->assertJsonPath('meta.last_page', 2)->assertJsonPath('meta.per_page', 10)
            ->assertJsonFragment(['price' => '3.00']);
        $this->getJson('/api/products?name=Produit%201&sort=invalid')
            ->assertOk()->assertJsonPath('meta.total', 4)->assertJsonPath('data.0.name', 'Produit 1');
        $this->getJson('/api/products?direction=sideways')->assertUnprocessable();
    }

    public function test_deleting_a_category_cascades_to_its_products(): void
    {
        $category = Category::create(['name' => 'Livres']);
        $product = Product::create(['name' => 'Livre', 'price' => 10, 'quantity' => 1, 'category_id' => $category->id]);
        $category->delete();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
