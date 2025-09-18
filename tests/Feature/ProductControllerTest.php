<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    /** @test */
    public function it_can_filter_products_by_price_range()
    {
        Product::factory()->create(['name' => 'A', 'price' => 50, 'stock' => 10]);
        Product::factory()->create(['name' => 'B', 'price' => 100, 'stock' => 5]);
        Product::factory()->create(['name' => 'C', 'price' => 150, 'stock' => 8]);

        $filtered = Product::filter(['min_price' => 60, 'max_price' => 120])->get();

        $this->assertCount(1, $filtered);
        $this->assertEquals(100, $filtered->first()->price);
    }
}
