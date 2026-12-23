<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Enquiry;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/photos')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/privacy')->assertOk();
        $this->get('/sitemap.xml')->assertOk();
        $this->get('/robots.txt')->assertOk();
        $this->get('/missing-page')->assertNotFound();
    }

    public function test_homepage_renders_the_first_active_admin_hero_image(): void
    {
        config()->set('studio.media_disk', 'public');

        HeroSlide::query()->create([
            'image_path' => 'hero/desktop.webp',
            'mobile_image_path' => 'hero/mobile.webp',
            'alt_text' => 'Photographer beside a white car',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('/storage/hero/desktop.webp', false)
            ->assertSee('/storage/hero/mobile.webp', false)
            ->assertSee("this.src='http://localhost:8000/brand/ketan-grover-owner.png'", false)
            ->assertSee('alt="Photographer beside a white car"', false);
    }

    public function test_admin_can_choose_an_existing_photograph_for_the_homepage_hero(): void
    {
        $admin = User::factory()->admin()->create();
        $photograph = Media::factory()->create([
            'title' => 'Ketan Grover portrait',
            'alt_text' => 'Ketan Grover holding a camera',
            'variants' => ['800' => 'variants/portraits/ketan-800.webp'],
        ]);
        $slide = HeroSlide::query()->create([
            'image_path' => 'hero/old.webp',
            'is_active' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.hero-slides.update', $slide), [
            'media_image_id' => $photograph->id,
            'is_active' => '1',
        ])->assertRedirect(route('admin.hero-slides.edit', $slide));

        $this->assertDatabaseHas('hero_slides', [
            'id' => $slide->id,
            'image_path' => 'variants/portraits/ketan-800.webp',
            'alt_text' => 'Ketan Grover holding a camera',
        ]);
    }

    public function test_disabled_social_links_are_not_rendered(): void
    {
        SocialLink::query()->create([
            'platform' => 'youtube',
            'label' => 'YouTube',
            'url' => 'https://youtube.com/hidden-channel',
            'is_active' => false,
            'sort_order' => 1,
        ]);
        SocialLink::query()->create([
            'platform' => 'facebook',
            'label' => 'Facebook',
            'url' => 'https://facebook.com/hidden-page',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('https://youtube.com/hidden-channel', false)
            ->assertDontSee('https://facebook.com/hidden-page', false)
            ->assertDontSee('aria-label="YouTube"', false)
            ->assertDontSee('aria-label="Facebook"', false);
    }

    public function test_guest_is_sent_to_the_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk();
    }

    public function test_login_url_redirects_to_the_admin_login(): void
    {
        $this->get('/login')
            ->assertRedirect(route('admin.login'));
    }

    public function test_enquiry_is_stored_and_spam_is_rejected(): void
    {
        $this->post('/contact', [
            'name' => 'Aanya Sharma',
            'email' => 'aanya@example.com',
            'phone' => '+91 98765 43210',
            'message' => 'We would like wedding photography in December.',
            'company' => '',
            'started_at' => now()->subSeconds(5)->timestamp,
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('enquiries', [
            'email' => 'aanya@example.com',
            'status' => 'new',
        ]);

        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'phone' => '+91 98765 43210',
            'message' => 'Buy now',
            'company' => 'spam',
            'started_at' => now()->subSeconds(5)->timestamp,
        ])->assertSessionHasErrors('message');

        $this->assertSame(1, Enquiry::query()->count());
    }

    public function test_booking_popup_requires_plan_details_and_stores_a_category_enquiry(): void
    {
        $category = Category::factory()->create(['name' => 'Wedding Photography']);

        $this->post('/contact', [
            'booking_popup' => '1',
            'name' => 'Aanya Sharma',
            'email' => 'aanya@example.com',
            'phone' => '+91 98765 43210',
            'message' => 'We would like to discuss photography.',
            'company' => '',
            'started_at' => now()->subSeconds(5)->timestamp,
        ])->assertSessionHasErrors(['service', 'event_date', 'event_location']);

        $this->post('/contact', [
            'booking_popup' => '1',
            'name' => 'Aanya Sharma',
            'email' => 'aanya@example.com',
            'phone' => '+91 98765 43210',
            'service' => $category->name,
            'event_date' => now()->addMonth()->toDateString(),
            'event_location' => 'Chandigarh',
            'message' => 'We would like to discuss photography.',
            'company' => '',
            'started_at' => now()->subSeconds(5)->timestamp,
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('enquiries', [
            'email' => 'aanya@example.com',
            'service' => 'Wedding Photography',
            'event_location' => 'Chandigarh',
        ]);
    }

    public function test_admin_can_create_a_category_and_editor_cannot_open_settings(): void
    {
        Storage::fake('public');
        Storage::fake('r2');
        config()->set('studio.media_disk', 'r2');
        config()->set('studio.category_disk', 'public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Portrait Sessions',
            'type' => 'photos',
            'cover' => UploadedFile::fake()->image('category.jpg', 80, 100),
            'is_active' => '1',
            'show_in_nav' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('categories', ['slug' => 'portrait-sessions']);
        $category = Category::query()->where('slug', 'portrait-sessions')->firstOrFail();
        Storage::disk('public')->assertExists($category->cover_path);
        Storage::disk('r2')->assertMissing($category->cover_path);

        $editor = User::factory()->create();

        $this->actingAs($editor)->get('/admin/settings')->assertForbidden();
        $this->actingAs($editor)->get('/admin/categories')->assertOk();
    }

    public function test_category_gallery_loads_the_next_page(): void
    {
        $category = Category::factory()->create(['slug' => 'wedding', 'name' => 'Wedding Photography']);
        Category::factory()->create([
            'parent_id' => $category->id,
            'slug' => 'wedding-portraits',
            'name' => 'Wedding Portraits',
        ]);
        Category::factory()->count(4)->create();

        Media::factory()->count(13)->create()->each(function (Media $media) use ($category) {
            $media->categories()->attach($category->id);
        });

        $this->get('/photos/wedding')
            ->assertOk()
            ->assertSee('Wedding Photography')
            ->assertDontSee('<figcaption', false);

        $response = $this->get('/photos')
            ->assertOk()
            ->assertSee('Wedding Photography')
            ->assertSee('Wedding Portraits')
            ->assertSee('All Categories');

        $this->assertSame(5, substr_count($response->getContent(), 'name="service"'));

        $this->getJson('/photos/wedding?page=2')
            ->assertOk()
            ->assertJsonPath('has_more', false)
            ->assertJsonPath('next_page', null);
    }

    public function test_admin_can_upload_multiple_photographs(): void
    {
        Storage::fake('r2');
        config()->set('studio.media_disk', 'r2');
        config()->set('studio.originals_disk', 'r2');
        config()->set('studio.process_async', true);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.media.create'))
            ->assertOk()
            ->assertSee('data-redirect=', false)
            ->assertSee('name="files[]"', false)
            ->assertSee('multiple', false);

        $this->actingAs($admin)->post('/admin/media', [
            'title' => 'Test frame',
            'alt_text' => 'A small test photograph',
            'files' => [
                UploadedFile::fake()->image('portrait.jpg', 80, 100),
                UploadedFile::fake()->image('ceremony.jpg', 120, 80),
            ],
            'is_active' => '1',
        ])->assertRedirect(route('admin.media.index'));

        $media = Media::query()->where('title', 'Test frame 1')->first();

        $this->assertNotNull($media);
        $this->assertDatabaseHas('media', ['title' => 'Test frame 2']);
        $this->assertSame(2, Media::query()->count());
        $this->assertSame('ready', $media->status);
        $this->assertSame('r2', $media->disk);
        $this->assertSame('r2', $media->original_disk);
        $this->assertNotEmpty($media->variants);
        Storage::disk('r2')->assertExists($media->original_path);

        foreach ($media->variants as $variant) {
            Storage::disk('r2')->assertExists($variant);
        }

        $this->actingAs($admin)
            ->get(route('admin.media.edit', $media))
            ->assertOk()
            ->assertSee('data-image-editor', false)
            ->assertSee('data-crop-modal', false)
            ->assertSee('data-edit-current="crop"', false)
            ->assertSee('data-edit-current="rotate-left"', false)
            ->assertSee('data-edit-current="rotate-right"', false);
    }

    public function test_admin_can_archive_selected_photographs(): void
    {
        $admin = User::factory()->admin()->create();
        $keep = Media::factory()->create();
        $selected = Media::factory()->count(2)->create();

        $this->actingAs($admin)
            ->from(route('admin.media.index'))
            ->post(route('admin.media.bulk'), [
                'ids' => $selected->pluck('id')->all(),
                'action' => 'delete',
            ])
            ->assertRedirect(route('admin.media.index'))
            ->assertSessionHas('status', '2 photographs moved to the archive.');

        $this->assertSoftDeleted('media', ['id' => $selected[0]->id]);
        $this->assertSoftDeleted('media', ['id' => $selected[1]->id]);
        $this->assertNotSoftDeleted('media', ['id' => $keep->id]);
    }

    public function test_featuring_a_photograph_also_sets_it_as_the_homepage_hero(): void
    {
        $admin = User::factory()->admin()->create();
        $existingSlide = HeroSlide::query()->create([
            'image_path' => 'variants/hero/old/1920.webp',
            'mobile_image_path' => 'variants/hero/old/mobile.webp',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $photo = Media::factory()->create([
            'title' => 'Selected homepage photograph',
            'alt_text' => 'Selected photograph alt text',
            'variants' => [
                '800' => 'variants/library/selected/800.webp',
                '1920' => 'variants/library/selected/1920.webp',
            ],
            'is_featured' => false,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.media.index'))
            ->post(route('admin.media.bulk'), [
                'ids' => [$photo->id],
                'action' => 'feature',
            ])
            ->assertRedirect(route('admin.media.index'));

        $this->assertTrue($photo->refresh()->is_featured);
        $this->assertSame('variants/library/selected/1920.webp', $existingSlide->refresh()->image_path);
        $this->assertSame('variants/library/selected/1920.webp', $existingSlide->mobile_image_path);
        $this->assertSame('Selected photograph alt text', $existingSlide->alt_text);
    }

    public function test_bulk_delete_requires_a_selection(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.media.index'))
            ->post(route('admin.media.bulk'), ['action' => 'delete'])
            ->assertRedirect(route('admin.media.index'))
            ->assertSessionHasErrors('ids');
    }

    public function test_photographs_page_offers_select_all_and_delete(): void
    {
        $admin = User::factory()->admin()->create();
        Media::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.media.index'))
            ->assertOk()
            ->assertSee('Select all')
            ->assertSee('destroySelected()', false)
            ->assertSee('data-media-select', false);
    }

    public function test_admin_can_archive_one_photograph(): void
    {
        $admin = User::factory()->admin()->create();
        $photo = Media::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.media.destroy', $photo))
            ->assertRedirect(route('admin.media.index'));

        $this->assertSoftDeleted('media', ['id' => $photo->id]);
    }
}
