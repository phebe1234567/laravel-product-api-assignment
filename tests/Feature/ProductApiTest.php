<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
   public function test_products_endpoint_returns_successful_response()
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(200);
    }

    public function test_protected_route_requires_authentication()
    {
        $response = $this->postJson('/api/products', [
            'name' => 'Laptop',
            'price' => 50000,
            'stock' => 10
        ]);

        $response->assertStatus(401);
    }
}