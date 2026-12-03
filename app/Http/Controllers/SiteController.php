<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'record' => [
                'title' => 'Construction Accounting',
                'category' => 'Construction',
                'blurb' => 'Job code, Site, Percent done, Channel, Handler, External reference',
                'body' => 'Elmforge records Construction Accounting for Construction Accounting in Dhaka.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Construction Accounting',
                'category' => 'Construction',
                'blurb' => 'Account, Contact, City, Quantity, Amount, Tax',
                'body' => 'Elmforge records Accounts · Construction Accounting for Construction Accounting in Dhaka.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Elmforge',
                'category' => 'Construction',
                'blurb' => 'Payer, Due, Money state, Receipt sent, Late fee, Money note',
                'body' => 'Elmforge records Money · Elmforge for Construction Accounting in Dhaka.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Dhaka',
                'category' => 'Construction',
                'blurb' => 'Role title, Phone, Hired, Skill, Overtime ok, Badge',
                'body' => 'Elmforge records Crew · Dhaka for Construction Accounting in Dhaka.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Construction Accounting',
                'category' => 'Construction',
                'blurb' => 'Item, Last cost, Preferred, Supplier contact, Ships from, Currency',
                'body' => 'Elmforge records Suppliers · Construction Accounting for Construction Accounting in Dhaka.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Elmforge',
                'category' => 'Construction',
                'blurb' => 'Witness, Minutes, Happened, Follow up, Closed, Severity',
                'body' => 'Elmforge records Diary · Elmforge for Construction Accounting in Dhaka.',
                'image' => '',
            ],
        ];
    }
}
