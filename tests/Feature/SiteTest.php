<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('ADMIN_PASSWORD=secret-pass-1');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_every_public_page_loads(): void
    {
        $notice = Post::where('type', 'notice')->latest('published_at')->first();
        foreach (['/', '/about/introduction', '/programs', '/programs/bbs', '/notices', '/notices?category=Admission',
            '/news', '/events', '/team', '/gallery', '/downloads', '/contact', '/search?q=BBS', "/notices/{$notice->slug}", '/message/1'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/notices/does-not-exist')->assertNotFound();
        $this->get('/')->assertSee('Shanischare Multiple Campus')->assertSee($notice->title);
    }

    public function test_navbar_has_home_and_departments(): void
    {
        $home = $this->get('/')->assertSeeInOrder(['Home</a>', 'Programs</span>', 'Departments</span>'], false)->assertDontSee('All programs');
        foreach (['Social Studies', 'English', 'Nepali', 'Management'] as $dept) {
            $home->assertSee("Department of {$dept}");
        }
        $this->get('/about/department-of-english')->assertOk()->assertSee('Departments');
        $this->get('/about/right-to-information')->assertOk();
    }

    public function test_marquee_shows_the_three_newest_notices(): void
    {
        Post::where('type', 'notice')->delete();
        foreach (['Fourth', 'Third', 'Second', 'First'] as $i => $title) {
            Post::create(['type' => 'notice', 'title' => "{$title} notice", 'published_at' => now()->subDays(4 - $i), 'is_pinned' => $title === 'Fourth']);
        }
        Post::create(['type' => 'notice', 'title' => 'Future notice', 'published_at' => now()->addDay()]);

        $latest = $this->get('/')->assertSee('Latest notices')->viewData('latestNotices');
        $this->assertSame(['First notice', 'Second notice', 'Third notice'], $latest->pluck('title')->all());
    }

    public function test_scheduled_notice_stays_hidden(): void
    {
        Post::create(['type' => 'notice', 'title' => 'Future notice', 'published_at' => now()->addDay()]);
        $this->get('/notices')->assertDontSee('Future notice');
        $this->get('/notices/future-notice')->assertNotFound();
    }

    public function test_visitor_can_send_inquiry_and_bots_cannot(): void
    {
        $this->post('/contact', ['name' => 'Ram', 'phone' => '9800000000', 'message' => 'BBS fee?'])->assertSessionHas('ok');
        $this->assertSame(1, Inquiry::count());

        $this->post('/contact', ['name' => 'Bot', 'phone' => '9800000000', 'message' => 'spam', 'website' => 'x'])->assertStatus(422);
        $this->post('/contact', ['name' => '', 'phone' => 'abc', 'message' => ''])->assertSessionHasErrors(['name', 'phone', 'message']);
        $this->assertSame(1, Inquiry::count());
    }

    public function test_admission_inquiry_sends_gpa(): void
    {
        $this->get('/')->assertSee('data-discounts', false)->assertSee('Rs 3,000 off');
        $this->post('/contact', ['name' => 'Sita', 'phone' => '9800000001', 'program' => 'BBS', 'gpa' => '3.45'])->assertSessionHas('ok');
        $this->assertSame('Admission inquiry. +2 GPA: 3.45.', Inquiry::latest('id')->first()->message);
        $this->post('/contact', ['name' => 'Sita', 'phone' => '9800000001', 'gpa' => '5'])->assertSessionHasErrors('gpa');
    }

    public function test_admin_pages_need_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/notices')->assertRedirect('/admin/login');
        $email = User::first()->email;
        User::first()->update(['password' => 'secret-pass-1']);
        $this->post('/admin/login', ['email' => $email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        // Goes back to the page the guest first asked for.
        $this->post('/admin/login', ['email' => $email, 'password' => 'secret-pass-1'])->assertRedirect('/admin/notices');
        $this->assertAuthenticated();
    }

    public function test_admin_can_manage_every_section(): void
    {
        $this->actingAs(User::first());
        $this->get('/admin')->assertOk();
        $this->get('/admin/settings')->assertOk();
        foreach (array_keys(config('admin.resources')) as $resource) {
            $this->get("/admin/{$resource}")->assertOk();
            if (config("admin.resources.{$resource}.create") !== false) {
                $this->get("/admin/{$resource}/create")->assertOk();
            }
        }
        $this->get('/admin/nothing')->assertNotFound();
    }

    public function test_new_notice_shows_on_site_at_once_despite_cache(): void
    {
        Storage::fake('public');
        $this->get('/')->assertOk(); // fills the cache

        $this->actingAs(User::first())->post('/admin/notices', [
            'title' => 'Exam form deadline',
            'published_at' => now()->subMinute()->format('Y-m-d\TH:i'),
            'body' => '<p>Submit forms.</p>',
            'attachment' => UploadedFile::fake()->create('form.pdf', 50, 'application/pdf'),
            'is_pinned' => '1',
        ])->assertRedirect('/admin/notices');

        $post = Post::where('title', 'Exam form deadline')->firstOrFail();
        $this->assertSame('notice', $post->type);
        $this->assertTrue($post->is_pinned);
        Storage::disk('public')->assertExists($post->attachment);
        $this->get('/')->assertSee('Exam form deadline');

        $this->put("/admin/notices/{$post->id}", ['title' => 'Exam form deadline extended', 'published_at' => now()->format('Y-m-d\TH:i'), 'remove_attachment' => '1'])
            ->assertRedirect();
        $this->assertNull($post->fresh()->attachment);
        $this->get('/')->assertSee('Exam form deadline extended');

        $this->delete("/admin/notices/{$post->id}")->assertRedirect();
        $this->get('/')->assertDontSee('Exam form deadline extended');
    }

    public function test_settings_save_and_show(): void
    {
        $this->get('/')->assertOk();
        $this->actingAs(User::first())->post('/admin/settings', ['site_name' => 'New Campus Name', 'phone' => '023-000000'])->assertSessionHas('ok');
        $this->get('/')->assertSee('New Campus Name')->assertSee('023-000000');
    }

    public function test_gallery_album_keeps_and_removes_photos(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first())->post('/admin/albums', [
            'title' => 'Sports week',
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertRedirect();
        $album = Album::where('title', 'Sports week')->firstOrFail();
        $this->assertCount(2, $album->images);

        $this->put("/admin/albums/{$album->id}", ['title' => 'Sports week', 'remove_images' => [$album->images[0], 'settings/other.png']]);
        $this->assertCount(1, $album->fresh()->images);
        Storage::disk('public')->assertMissing($album->images[0]);
        $this->get('/gallery/sports-week')->assertOk();
    }
}
