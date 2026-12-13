<?php

namespace Tests\Feature\Http;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotFoundPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_pages_and_products_offer_a_way_back_to_the_store(): void
    {
        foreach (['/missing-page', '/products/missing-product'] as $url) {
            $this->get($url)->assertNotFound()
                ->assertSee('Không tìm thấy trang')
                ->assertSee('Khám phá sản phẩm')
                ->assertSee(route('products.index'))
                ->assertSee('Về trang chủ');
        }
    }

    public function test_missing_json_endpoint_still_returns_json(): void
    {
        $this->getJson('/missing-page')->assertNotFound()->assertJsonStructure(['message']);
    }
}
