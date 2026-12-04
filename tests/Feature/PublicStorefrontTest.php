<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PublicStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_brand_sections_and_dynamic_data(): void
    {
        WebsiteSetting::query()->create(WebsiteSetting::defaultAttributes());

        $serviceCat = Category::factory()->service()->create(['name' => 'Jasa SEB', 'slug' => 'jasa-seb']);
        $productCat = Category::factory()->product()->create(['name' => 'Aksesoris Tech', 'slug' => 'aksesoris-tech']);

        $service = Service::factory()->create([
            'category_id' => $serviceCat->id,
            'name' => 'Setup SEB Kilat',
            'is_featured' => true,
            'is_available' => true,
        ]);

        $product = Product::factory()->create([
            'category_id' => $productCat->id,
            'name' => 'Keyboard Aura75',
            'is_featured' => true,
            'is_available' => true,
        ]);

        Testimonial::factory()->create([
            'customer_name' => 'Budi Santoso',
            'content' => 'Pelayanan cepat dan memuaskan.',
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('TOKOGENZ');
        $response->assertSee('Your Digital Needs, One Place.');
        $response->assertSee('Jasa SEB');
        $response->assertSee($service->name);
        $response->assertSee($product->name);
        $response->assertSee('Budi Santoso');
    }

    public function test_service_catalog_filters_by_category_and_shows_whatsapp_link_on_detail(): void
    {
        WebsiteSetting::query()->create([
            'store_name' => 'TOKOGENZ',
            'hero_headline' => 'Your Digital Needs, One Place.',
            'whatsapp_number' => '081234567899',
        ]);

        $sebCategory = Category::factory()->service()->create(['name' => 'Jasa SEB', 'slug' => 'jasa-seb']);
        $designCategory = Category::factory()->service()->create(['name' => 'Jasa Desain', 'slug' => 'jasa-desain']);

        $sebService = Service::factory()->create([
            'category_id' => $sebCategory->id,
            'name' => 'Instalasi SEB Ujian',
            'slug' => 'instalasi-seb-ujian',
        ]);

        $designService = Service::factory()->create([
            'category_id' => $designCategory->id,
            'name' => 'Desain Poster Event',
            'slug' => 'desain-poster-event',
        ]);

        $this->get(route('services.category', 'jasa-seb'))
            ->assertOk()
            ->assertSee($sebService->name)
            ->assertDontSee($designService->name);

        $detail = $this->get(route('services.show', $sebService->slug));
        $detail->assertOk();
        $detail->assertSee('https://wa.me/6281234567899', false);
        $detail->assertSee('Pesan Sekarang via WhatsApp');
    }

    public function test_product_catalog_supports_search_filter_and_price_sorting(): void
    {
        $catA = Category::factory()->product()->create(['name' => 'Audio', 'slug' => 'audio']);
        $catB = Category::factory()->product()->create(['name' => 'Desk', 'slug' => 'desk']);

        $cheap = Product::factory()->create([
            'category_id' => $catA->id,
            'name' => 'Earphone Alpha',
            'price' => 90000,
        ]);
        $expensive = Product::factory()->create([
            'category_id' => $catA->id,
            'name' => 'Headphone Omega',
            'price' => 450000,
        ]);
        $other = Product::factory()->create([
            'category_id' => $catB->id,
            'name' => 'Deskmat Neon',
            'price' => 120000,
        ]);

        $filtered = $this->get(route('products.index', ['kategori' => 'audio', 'sort' => 'termurah']));
        $filtered->assertOk();
        $filtered->assertSeeInOrder([$cheap->name, $expensive->name]);
        $filtered->assertDontSee($other->name);

        $descSorted = $this->get(route('products.index', ['kategori' => 'audio', 'sort' => 'termahal']));
        $descSorted->assertOk();
        $descSorted->assertSeeInOrder([$expensive->name, $cheap->name]);

        $searched = $this->get(route('products.index', ['q' => 'Deskmat']));
        $searched->assertOk();
        $searched->assertSee($other->name);
        $searched->assertDontSee($cheap->name);
    }

    public function test_product_detail_redirects_to_shopee_when_available_and_hides_button_when_missing(): void
    {
        $category = Category::factory()->product()->create();

        $availableProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Mouse Wireless Pro',
            'slug' => 'mouse-wireless-pro',
            'shopee_url' => 'https://shopee.co.id/mouse-wireless-pro-i.111.222',
            'is_available' => true,
        ]);

        ProductImage::query()->create([
            'product_id' => $availableProduct->id,
            'image_path' => '/images/demo/product-keyboard.svg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        $unavailableProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Mic Coming Soon',
            'slug' => 'mic-coming-soon',
            'shopee_url' => null,
            'is_available' => true,
        ]);

        $resAvailable = $this->get(route('products.show', $availableProduct->slug));
        $resAvailable->assertOk();
        $resAvailable->assertSee('BELI SEKARANG DI SHOPEE');
        $resAvailable->assertSee('https://shopee.co.id/mouse-wireless-pro-i.111.222', false);
        $resAvailable->assertSee('target="_blank"', false);

        $resUnavailable = $this->get(route('products.show', $unavailableProduct->slug));
        $resUnavailable->assertOk();
        $resUnavailable->assertDontSee('BELI SEKARANG DI SHOPEE');
        $resUnavailable->assertSee('Produk belum tersedia untuk pembelian saat ini.');
    }

    public function test_static_pages_and_global_search_work(): void
    {
        WebsiteSetting::query()->create(WebsiteSetting::defaultAttributes());
        $cat = Category::factory()->service()->create(['name' => 'Jasa Laporan', 'slug' => 'jasa-laporan']);
        Service::factory()->create(['category_id' => $cat->id, 'name' => 'Layout Skripsi Rapi']);

        $this->get(route('about'))->assertOk()->assertSee('TOKOGENZ');
        $this->get(route('contact'))->assertOk()->assertSee('WhatsApp Admin');
        $this->get(route('search', ['q' => 'Skripsi']))->assertOk()->assertSee('Layout Skripsi Rapi');
    }

    public function test_website_setting_handles_database_cache_and_corrupt_incomplete_class_safely(): void
    {
        config()->set('cache.default', 'database');
        config()->set('cache.serializable_classes', false);
        Cache::forgetDriver('database');

        $setting = WebsiteSetting::query()->create(WebsiteSetting::defaultAttributes());

        // Simulate legacy/invalid serialized object stored in database cache
        Cache::put('tokogenz_website_settings', new \__PHP_Incomplete_Class, 3600);

        $resolved = WebsiteSetting::current();
        $this->assertInstanceOf(WebsiteSetting::class, $resolved);
        $this->assertSame($setting->store_name, $resolved->store_name);
        $this->assertIsArray(Cache::get('tokogenz_website_settings'));

        // Verify both public homepage and admin dashboard load cleanly with database cache
        $this->get(route('home'))->assertOk()->assertSee($setting->hero_headline);
        $this->get(route('admin.login'))->assertOk();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard Overview');
    }
}
