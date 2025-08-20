<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;
    /**
     @test
     */
    public function visitor_can_able_to_view_a_published_product()
    {
        //arrange
        // $product = Product::create([
        //     'published_at' => now(), // Published product
        //     'title' => 'Example Product Title',
        //     'description' => 'This is a sample product description.',
        //     'price' => 1350,
        //     'quantity' => 10,
        // ]);

        //act
        $response = $this->get(route('products.show', $product->id));

        //assert
        $response->assertStatus(200);
        $response->assertViewIs('products.show');
        $response->assertSee('Example Product Title');
        $response->assertSee('This is a sample product description.');
        $response->assertSee(13.50);
        $response->assertSee('10');
    }

    /**
     * @test
     */
    public function it_throws_an_exception_when_product_not_found()
    {
        //arrange
        Product::create([
            'title' => 'Example Product Title',
            'description' => 'This is a sample product description.',
            'price' => 1350,
            'quantity' => 10,
        ]);

        //act
        $response = $this->get(route('products.show', 9999)); // Non-existent product ID

        //assert
        $response->assertStatus(404);
    }

    /**
     * @test
     */
    public function visitor_cannot_view_a_unpublished_product()
    {
        //arrange
        $product = Product::create([
            'published_at' => null, // Unpublished product
            'title' => 'Example Product Title',
            'description' => 'This is a sample product description.',
            'price' => 1350,
            'quantity' => 10,
        ]);

        //act
        $response = $this->get(route('products.show',$product->id));

        //assert
        $response->assertStatus(404);
    }
}
