<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'password' => Hash::make('AdminPass123!'),
        ]);
        WebsiteSetting::query()->create(WebsiteSetting::defaultAttributes());
    }

    public function test_admin_can_crud_categories(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.categories.store'), [
            'name' => 'Jasa Video Editing',
            'type' => Category::TYPE_SERVICE,
            'description' => 'Editing reels dan TikTok.',
            'sort_order' => 5,
            'is_active' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'Jasa Video Editing')->firstOrFail();

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Jasa Motion & Video',
            'type' => Category::TYPE_SERVICE,
            'description' => 'Updated description',
            'sort_order' => 2,
            'is_active' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Jasa Motion & Video']);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_crud_services_with_thumbnail_upload(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $category = Category::factory()->service()->create(['name' => 'Jasa Desain']);
        $file = UploadedFile::fake()->image('service.jpg', 600, 400);

        $this->post(route('admin.services.store'), [
            'category_id' => $category->id,
            'name' => 'Desain Logo Modern',
            'short_description' => 'Logo brand Gen Z clean.',
            'description' => 'Pembuatan logo lengkap dengan brand guidelines.',
            'price' => 150000,
            'price_label' => 'Mulai dari',
            'thumbnail' => $file,
            'is_available' => 1,
            'is_featured' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::query()->where('name', 'Desain Logo Modern')->firstOrFail();
        $this->assertNotNull($service->thumbnail);
        Storage::disk('public')->assertExists($service->thumbnail);

        $this->put(route('admin.services.update', $service), [
            'category_id' => $category->id,
            'name' => 'Desain Logo & Brand Kit',
            'short_description' => 'Updated short desc.',
            'description' => 'Updated full desc.',
            'price' => 200000,
            'price_label' => 'Mulai dari',
            'is_available' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', ['id' => $service->id, 'name' => 'Desain Logo & Brand Kit', 'price' => 200000]);

        $this->delete(route('admin.services.destroy', $service))->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_admin_can_crud_products_with_multiple_images_and_shopee_url(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $category = Category::factory()->product()->create(['name' => 'Gadget']);

        $this->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Mechanical Keypad Macro',
            'price' => 275000,
            'short_description' => 'Keypad 6 tombol programmable.',
            'description' => 'Cocok untuk shortcut editing dan coding.',
            'specifications' => "Koneksi: USB-C\nSwitch: Hot-swap",
            'shopee_url' => 'https://shopee.co.id/macro-keypad-i.99.88',
            'images' => [
                UploadedFile::fake()->image('pic1.jpg', 500, 500),
                UploadedFile::fake()->image('pic2.png', 500, 500),
            ],
            'is_available' => 1,
            'is_featured' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('name', 'Mechanical Keypad Macro')->with('images')->firstOrFail();
        $this->assertCount(2, $product->images);
        $this->assertTrue($product->images->first()->is_primary);
        Storage::disk('public')->assertExists($product->images->first()->image_path);

        $secondImage = $product->images->last();
        $this->patch(route('admin.products.images.primary', [$product, $secondImage]))->assertRedirect();
        $this->assertTrue($secondImage->fresh()->is_primary);

        $this->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_toggle_featured_crud_testimonials_and_update_website_settings(): void
    {
        $this->actingAs($this->admin);

        $cat = Category::factory()->product()->create();
        $product = Product::factory()->create(['category_id' => $cat->id, 'is_featured' => false]);

        $this->patch(route('admin.featured.products.toggle', $product))->assertRedirect();
        $this->assertTrue($product->fresh()->is_featured);

        $this->post(route('admin.testimonials.store'), [
            'customer_name' => 'Sinta Dewi',
            'customer_role' => 'Desainer',
            'service_or_product' => 'Jasa Desain',
            'rating' => 5,
            'content' => 'Hasil sangat memuaskan dan tepat waktu.',
            'is_active' => 1,
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('customer_name', 'Sinta Dewi')->firstOrFail();

        $this->put(route('admin.settings.website.update'), [
            'store_name' => 'TOKOGENZ PRO',
            'tagline' => 'New Tagline',
            'description' => 'Updated store description.',
            'hero_headline' => 'Solusi Digital Gen Z Terlengkap.',
            'hero_description' => 'Updated hero description.',
            'footer_text' => 'Updated footer.',
        ])->assertRedirect();

        $this->put(route('admin.settings.contact.update'), [
            'whatsapp_number' => '628999888777',
            'contact_email' => 'support@tokogenz.id',
            'contact_address' => 'Bandung',
        ])->assertRedirect();

        $this->put(route('admin.settings.social.update'), [
            'instagram_url' => 'https://instagram.com/tokogenzpro',
            'tiktok_url' => 'https://tiktok.com/@tokogenzpro',
        ])->assertRedirect();

        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee('TOKOGENZ PRO');
        $home->assertSee('Solusi Digital Gen Z Terlengkap.');
        $home->assertSee('Sinta Dewi');
        $home->assertSee('https://instagram.com/tokogenzpro', false);

        $this->delete(route('admin.testimonials.destroy', $testimonial))->assertRedirect();
    }

    public function test_admin_can_update_account_profile_and_password(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('admin.account.profile'), [
            'name' => 'Super Admin TGZ',
            'email' => 'superadmin@tokogenz.id',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'name' => 'Super Admin TGZ',
            'email' => 'superadmin@tokogenz.id',
        ]);

        $this->put(route('admin.account.password'), [
            'current_password' => 'AdminPass123!',
            'password' => 'NewSecurePass456!',
            'password_confirmation' => 'NewSecurePass456!',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('NewSecurePass456!', $this->admin->fresh()->password));
    }
}
