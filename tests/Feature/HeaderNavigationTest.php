<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_and_top_bar_render_correctly_on_storefront(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('AURIXC');
        $response->assertSee('Track Order');
        $response->assertSee('7-Day Easy Returns');
        $response->assertSee('+880 1700-000000');
    }

    public function test_navigation_contains_all_four_departments_and_mobile_drawer(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Categories');
        $response->assertSee('Fashion');
        $response->assertSee('Electronics');
        $response->assertSee('Crockeries');
        $response->assertSee('Cosmetics');
        $response->assertSee('Lookbooks');

        // Mobile drawer elements
        $response->assertSee('id="mobile-drawer"', false);
        $response->assertSee('id="mobile-menu-open-btn"', false);
        $response->assertSee('id="mobile-drawer-close-btn"', false);
        $response->assertSee('drawer-accordion-btn');
    }

    public function test_shop_catalog_filters_across_all_four_categories(): void
    {
        $this->seed();

        foreach (['fashion', 'electronics', 'crockeries', 'cosmetics'] as $slug) {
            $response = $this->get(route('shop.index', ['category' => $slug]));
            $response->assertStatus(200);
        }
    }

    public function test_hero_carousel_renders_with_aurixc_banners(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="hero-carousel"', false);
        $response->assertSee('images/aurixc/hero-main.jpg');
        $response->assertSee('images/aurixc/hero-fashion-cosmetics.jpg');
        $response->assertSee('images/aurixc/hero-electronics-crockeries.jpg');
        $response->assertSee('id="hero-prev-btn"', false);
        $response->assertSee('id="hero-next-btn"', false);
        $response->assertSee('id="hero-counter"', false);
        $response->assertSee('hero-indicator-btn');
    }
}
