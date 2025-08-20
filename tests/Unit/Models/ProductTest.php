<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;
    /**
     * @test
     */
    public function it_format_price_in_dollar(): void
    {
        //arrange
        $priceInCents = 1350; // 13.50 in dollars

        //act
        $product = Product::factory()->create([
            'price' => $priceInCents,
        ]);

        //assert
        $this->assertSame(13.50, $product->priceInFormat());
    }
}
