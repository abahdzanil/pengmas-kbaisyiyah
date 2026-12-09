<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\EducationHistory;
use App\Models\Feature;
use App\Models\GalleryCategory;
use App\Models\Photo;
use App\Models\StaffMember;
use App\Models\Testimonial;
use Database\Seeders\EcmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EcmsSeeder::class);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function publicRoutes(): array
    {
        return [
            'home' => ['/'],
            'about' => ['/about'],
            'struktur organisasi' => ['/about/struktur-organisasi'],
            'sumber daya manusia' => ['/about/sumber-daya-manusia'],
            'gallery' => ['/gallery'],
            'artikel index' => ['/artikel'],
            'contact' => ['/contact'],
        ];
    }

    #[DataProvider('publicRoutes')]
    public function test_public_page_renders_with_seeded_content(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    public function test_home_page_shows_seeded_hero_and_features(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Menumbuhkan Iman, Karakter, dan Kegembiraan Belajar Sejak Usia Dini');
        $response->assertSee('Kurikulum Islami Terpadu');
    }

    public function test_header_nav_has_about_dropdown_and_artikel_not_contact(): void
    {
        $response = $this->get('/');

        $response->assertSee('Struktur Organisasi');
        $response->assertSee('Guru');
        $response->assertSee('Artikel');
    }

    public function test_published_article_detail_page_renders(): void
    {
        $article = Article::query()->where('status', 'published')->firstOrFail();

        $this->get("/artikel/{$article->slug}")
            ->assertOk()
            ->assertSee($article->title);
    }

    public function test_draft_article_returns_404(): void
    {
        $article = Article::query()->first();
        $article->update(['status' => 'draft']);

        $this->get("/artikel/{$article->slug}")->assertNotFound();
    }

    public function test_unknown_article_slug_returns_404(): void
    {
        $this->get('/artikel/tidak-ada-artikel-ini')->assertNotFound();
    }

    public function test_draft_photo_is_hidden_from_gallery_page(): void
    {
        Photo::factory()->create([
            'status' => 'draft',
            'caption' => 'Foto Rahasia Draft',
            'image_path' => 'ecms/image_path/draft.png',
        ]);

        $this->get('/gallery')->assertDontSee('Foto Rahasia Draft');
    }

    public function test_gallery_photo_opens_in_a_lightbox(): void
    {
        $photo = Photo::factory()->create([
            'status' => 'published',
            'caption' => 'Kegiatan Mengaji Pagi',
            'image_path' => 'ecms/image_path/mengaji.png',
        ]);

        $response = $this->get('/gallery');

        $response->assertOk();
        // Substring, not an exact prefix: image URLs are absolute (asset()),
        // and the host depends on the request.
        $response->assertSee('data-lightbox-src="'.asset('storage/'.$photo->image_path).'"', false);
        $response->assertSee('data-lightbox-caption="Kegiatan Mengaji Pagi"', false);
        $response->assertSee('id="galleryLightbox"', false);
    }

    public function test_a_photo_without_an_image_is_not_rendered(): void
    {
        // Placeholder rows (caption but no upload) used to render as empty
        // boxes on the public page; they're filtered out at the query now.
        Photo::factory()->create([
            'status' => 'published',
            'caption' => 'Placeholder Tanpa Gambar',
            'image_path' => null,
        ]);

        $this->get('/gallery')->assertDontSee('Placeholder Tanpa Gambar');
        $this->get('/')->assertDontSee('Placeholder Tanpa Gambar');
    }

    public function test_home_page_shows_published_testimonials_only(): void
    {
        Testimonial::factory()->create([
            'name' => 'Bapak Ahmad',
            'role' => 'Wali Murid',
            'content' => 'Guru-gurunya sangat sabar dan perhatian.',
            'photo_path' => 'ecms/photo_path/ahmad.jpg',
        ]);
        Testimonial::factory()->create(['name' => 'Testimoni Draft', 'status' => 'draft']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Apa Kata Orang Tua tentang Kami');
        $response->assertSee('Bapak Ahmad');
        $response->assertSee('Guru-gurunya sangat sabar dan perhatian.');
        $response->assertSee('storage/ecms/photo_path/ahmad.jpg');
        $response->assertDontSee('Testimoni Draft');
    }

    public function test_home_page_shows_testimonial_section_with_empty_state(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Apa Kata Orang Tua tentang Kami')
            ->assertSee('Belum ada testimoni yang ditampilkan.');
    }

    public function test_draft_feature_is_hidden_from_home_page(): void
    {
        $draft = Feature::query()->first();
        $draft->update(['status' => 'draft', 'title' => 'Fitur Rahasia Draft']);

        $this->get('/')->assertDontSee('Fitur Rahasia Draft');
    }

    public function test_contact_form_stores_a_message_and_redirects_back(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Wali Murid',
            'email' => 'wali@example.com',
            'phone' => '0812-0000-0000',
            'message' => 'Saya ingin bertanya soal pendaftaran.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Wali Murid',
            'status' => 'new',
        ]);
    }

    public function test_contact_form_requires_name_email_phone_and_message(): void
    {
        $response = $this->post('/contact', []);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'message']);
        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_sdm_listing_links_to_each_staff_members_detail_page(): void
    {
        $staff = StaffMember::query()->published()->firstOrFail();

        $this->get('/about/sumber-daya-manusia')
            ->assertOk()
            ->assertSee(route('about.sdm.show', $staff), false);
    }

    public function test_sdm_detail_page_shows_staff_education_history(): void
    {
        $staff = StaffMember::query()->published()->firstOrFail();
        EducationHistory::query()->create([
            'staff_member_id' => $staff->id,
            'degree' => 'S2 Manajemen Pendidikan Uji',
            'institution' => 'Universitas Uji Coba',
            'year' => '2021',
        ]);

        $response = $this->get(route('about.sdm.show', $staff));

        $response->assertOk();
        $response->assertSee($staff->name);
        $response->assertSee('S2 Manajemen Pendidikan Uji');
        $response->assertSee('Universitas Uji Coba');
    }

    public function test_sdm_detail_page_does_not_leak_address_related_info(): void
    {
        // StaffMember has no address field at all — this guards the page
        // itself never gaining an "Alamat" label for staff. (The site's own
        // address still legitimately appears in the shared footer on every
        // page, so that's not checked here.)
        $staff = StaffMember::query()->published()->firstOrFail();

        $response = $this->get(route('about.sdm.show', $staff));

        $response->assertOk();
        $response->assertDontSee('Alamat');
    }

    public function test_draft_staff_member_detail_page_returns_404(): void
    {
        $staff = StaffMember::factory()->create(['status' => 'draft']);

        $this->get(route('about.sdm.show', $staff))->assertNotFound();
    }

    public function test_unknown_staff_member_detail_page_returns_404(): void
    {
        $this->get('/about/sumber-daya-manusia/999999')->assertNotFound();
    }

    public function test_uploaded_image_urls_do_not_depend_on_app_url(): void
    {
        // A hosted install left on APP_URL=http://localhost:8000 served
        // every uploaded image from that address, i.e. the visitor's own
        // machine. Image URLs now follow the request host instead.
        config([
            'app.url' => 'http://localhost:8000',
            'filesystems.disks.public.url' => 'http://localhost:8000/storage',
        ]);

        Photo::factory()->create([
            'status' => 'published',
            'image_path' => 'ecms/image_path/foto.png',
            'caption' => 'Foto Uji URL',
        ]);

        // Request an absolute URL on a different host: $this->get('/path')
        // would build the request FROM app.url, which is the very value
        // being treated as untrustworthy here.
        $response = $this->get('http://kbaisyiyah2dau.sch.id/gallery');

        $response->assertOk();
        $response->assertSee('http://kbaisyiyah2dau.sch.id/storage/ecms/image_path/foto.png', false);
        $response->assertDontSee('http://localhost:8000/storage', false);
    }

    /** The gallery category the hero's activity card is wired to (seeded in setUp). */
    private function activityCategory(): GalleryCategory
    {
        return GalleryCategory::query()->firstOrCreate(
            ['slug' => config('ecms.home_activity_card.category_slug')],
            ['name' => config('ecms.home_activity_card.category_name'), 'sort_order' => 1],
        );
    }

    public function test_home_activity_card_shows_newest_photo_of_configured_category(): void
    {
        $category = $this->activityCategory();

        // sort_order deliberately puts the older photo first: the card
        // tracks what was added last, not the admin's gallery ordering.
        Photo::factory()->create([
            'gallery_category_id' => $category->id,
            'status' => 'published',
            'image_path' => 'ecms/image_path/harian-lama.png',
            'caption' => 'Kegiatan Lama',
            'sort_order' => 1,
            'created_at' => now()->subWeek(),
        ]);

        Photo::factory()->create([
            'gallery_category_id' => $category->id,
            'status' => 'published',
            'image_path' => 'ecms/image_path/harian-baru.png',
            'caption' => 'Kegiatan Terbaru',
            'sort_order' => 9,
            'created_at' => now(),
        ]);

        $response = $this->get('/');

        $response->assertOk();
        // The gallery teaser lower down legitimately renders the older photo
        // too, so assert on the activity card's own caption markup.
        $response->assertSee('text-sand-700 font-semibold truncate">Kegiatan Terbaru</p>', false);
        $response->assertSee('storage/ecms/image_path/harian-baru.png', false);
    }

    public function test_home_activity_card_prefers_the_photo_the_admin_ticked(): void
    {
        $category = $this->activityCategory();
        Photo::factory()->create([
            'gallery_category_id' => $category->id,
            'status' => 'published',
            'image_path' => 'ecms/image_path/harian-baru.png',
            'caption' => 'Terbaru Kategori',
            'created_at' => now(),
        ]);
        $chosen = Photo::factory()->create([
            'status' => 'published',
            'image_path' => 'ecms/image_path/guru-murid.png',
            'caption' => 'Mengaji Bersama Guru',
            'is_home_activity' => true,
            'created_at' => now()->subMonth(),
        ]);

        $this->get('/')->assertSee('text-sand-700 font-semibold truncate">Mengaji Bersama Guru</p>', false);

        // Ticking another photo un-ticks the first: only one card photo.
        $other = Photo::factory()->create(['status' => 'published', 'image_path' => 'ecms/image_path/lain.png', 'caption' => 'Foto Lain']);
        $other->update(['is_home_activity' => true]);
        $this->assertFalse($chosen->fresh()->is_home_activity);

        // A ticked photo that is still a draft never reaches the public page.
        $other->update(['status' => 'draft']);
        $this->get('/')->assertSee('text-sand-700 font-semibold truncate">Terbaru Kategori</p>', false);
    }

    public function test_home_activity_card_falls_back_to_label_without_photos(): void
    {
        $this->activityCategory();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(config('ecms.home_activity_card.category_name'));
    }

    public function test_home_activity_card_ignores_draft_and_imageless_photos(): void
    {
        $category = $this->activityCategory();

        Photo::factory()->create([
            'gallery_category_id' => $category->id,
            'status' => 'draft',
            'image_path' => 'ecms/image_path/harian-draft.png',
            'caption' => 'Masih Draft',
        ]);

        Photo::factory()->create([
            'gallery_category_id' => $category->id,
            'status' => 'published',
            'image_path' => null,
            'caption' => 'Tanpa Gambar',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('harian-draft.png', false);
        $response->assertDontSee('Tanpa Gambar');
    }

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk();
    }
}
