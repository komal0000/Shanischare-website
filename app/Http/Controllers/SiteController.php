<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Download;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Person;
use App\Models\Post;
use App\Models\Program;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SiteController extends Controller
{
    /** Edits clear the cache at once; the 10 minute limit lets scheduled posts appear on time. */
    private function cached(string $key, Closure $callback): mixed
    {
        return Cache::remember($key, 600, $callback);
    }

    public function home()
    {
        $latestNotices = $this->cached('home.latest', fn () => Post::live('notice')->reorder('published_at', 'desc')->limit(3)->get());

        return view('site.home', ['latestNotices' => $latestNotices] + $this->cached('home', fn () => [
            'notices' => Post::live('notice')->limit(5)->get(),
            'news' => Post::live('news')->whereNotNull('image')->limit(3)->get(),
            'programs' => Program::orderBy('sort')->get(),
            'messages' => Person::whereNotNull('message')->where('message', '!=', '')->orderBy('sort')->limit(3)->get(),
            'faces' => Person::whereIn('group', ['admin', 'teaching', 'non_teaching'])->whereNotNull('photo')->orderBy('sort')->orderBy('id')->get(),
            'popup' => Post::live('notice')->where('is_popup', true)->first(),
        ]));
    }

    public function page(string $slug)
    {
        $page = $this->cached("page.$slug", fn () => Page::where('slug', $slug)->where('is_published', true)->first());
        abort_unless($page, 404);

        return view('site.page', compact('page'));
    }

    public function programs()
    {
        return view('site.programs', ['programs' => $this->cached('programs', fn () => Program::orderBy('sort')->get())]);
    }

    public function program(string $slug)
    {
        $program = $this->cached("program.$slug", fn () => Program::where('slug', $slug)->first());
        abort_unless($program, 404);

        return view('site.program', compact('program'));
    }

    public function posts(Request $request)
    {
        $type = $request->route('type');
        $page = max(1, $request->integer('page', 1));
        $category = (string) $request->query('category', '');
        $posts = $this->cached("posts.$type.$category.$page", fn () => Post::live($type)
            ->when($category, fn ($q) => $q->where('category', $category))
            ->paginate(12)->withQueryString());
        $categories = $type === 'notice' ? config('admin.resources.notices.fields.category.options') : [];

        return view('site.posts', compact('posts', 'type', 'categories', 'category'));
    }

    public function post(Request $request)
    {
        // Read by name: the route default "type" and the URL "slug" would mix up as positional arguments.
        [$type, $slug] = [$request->route('type'), $request->route('slug')];
        $post = $this->cached("post.$type.$slug", fn () => Post::live($type)->where('slug', $slug)->first());
        abort_unless($post, 404);
        $recent = $this->cached("recent.$type", fn () => Post::live($type)->limit(6)->get());

        return view('site.post', compact('post', 'recent', 'type'));
    }

    public function team()
    {
        $groups = $this->cached('team', fn () => Person::orderBy('sort')->orderBy('id')->get()->groupBy('group'));

        return view('site.team', compact('groups'));
    }

    public function message(Person $person)
    {
        abort_if(blank($person->message), 404);

        return view('site.message', compact('person'));
    }

    public function gallery()
    {
        return view('site.gallery', ['albums' => $this->cached('albums', fn () => Album::orderByDesc('album_date')->get())]);
    }

    public function album(Album $album)
    {
        return view('site.album', compact('album'));
    }

    public function downloads(Request $request)
    {
        $category = (string) $request->query('category', '');
        $downloads = $this->cached("downloads.$category", fn () => Download::where('published_at', '<=', now())
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderByDesc('published_at')->get());
        $categories = config('admin.resources.downloads.fields.category.options');

        return view('site.downloads', compact('downloads', 'categories', 'category'));
    }

    public function contact()
    {
        return view('site.contact', ['programs' => $this->cached('programs', fn () => Program::orderBy('sort')->get())]);
    }

    public function sendInquiry(Request $request)
    {
        abort_if(filled($request->input('website')), 422); // honeypot: only bots fill this hidden field

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'email' => 'nullable|email|max:150',
            'program' => 'nullable|string|max:120',
            'gpa' => 'nullable|numeric|between:0,4',
            'message' => 'required_without:gpa|nullable|string|max:2000',
        ]);
        // The home page inquiry form sends a GPA instead of a message.
        $data['message'] = trim(($data['message'] ?? 'Admission inquiry.').(isset($data['gpa']) ? " +2 GPA: {$data['gpa']}." : ''));
        unset($data['gpa']);
        Inquiry::create($data);

        return back()->with('ok', 'Thank you. Your message reached the campus office. We will call you soon.');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $results = collect();
        if (mb_strlen($q) >= 2) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
            $results = collect()
                ->concat(Program::where('name', 'like', $like)->orWhere('short_name', 'like', $like)->limit(5)->get()
                    ->map(fn ($p) => ['type' => 'Program', 'title' => $p->name, 'url' => route('programs.show', $p->slug), 'date' => null]))
                ->concat(Page::where('is_published', true)->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('body', 'like', $like))->limit(5)->get()
                    ->map(fn ($p) => ['type' => 'Page', 'title' => $p->title, 'url' => route('page', $p->slug), 'date' => null]))
                ->concat(Post::live()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('body', 'like', $like))->limit(20)->get()
                    ->map(fn ($p) => ['type' => Post::TYPES[$p->type], 'title' => $p->title, 'url' => $p->link(), 'date' => $p->published_at]))
                ->concat(Download::where('title', 'like', $like)->limit(10)->get()
                    ->map(fn ($d) => ['type' => 'Download', 'title' => $d->title, 'url' => Download::url($d->file), 'date' => $d->published_at]));
        }

        return view('site.search', compact('q', 'results'));
    }
}
