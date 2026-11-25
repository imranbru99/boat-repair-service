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

        return back()->with('success', 'Thanks! Keelwright will follow up within one business day.');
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
            'fiberglass-gelcoat' => [
                'title' => 'Fiberglass & Gelcoat',
                'summary' => 'Structural laminates, blister repair, and color-matched gelcoat.',
                'body' => 'Keelwright opens wet core, rebuilds laminates to schedule, and color-matches gelcoat so Annapolis boats leave the yard fair — not just covered.',
                'image' => 'https://images.unsplash.com/photo-1605281317010-fe5ffe798166?auto=format&fit=crop&w=1600&q=80',
            ],
            'mechanical-systems' => [
                'title' => 'Mechanical Systems',
                'summary' => 'Engines, drives, cooling, and running-gear diagnostics.',
                'body' => 'We baseline compression, cooling, and alignment before quoting — so captains get a repair plan, not a parts roulette.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'haulout-bottom' => [
                'title' => 'Haul-Out & Bottom Work',
                'summary' => 'Travel-lift, pressure wash, barrier coat, and bottom paint.',
                'body' => 'Haul slots, wash, and antifoul are sequenced in the ERP so splash dates stay honest through Chesapeake seasons.',
                'image' => 'https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=1600&q=80',
            ],
            'through-hulls' => [
                'title' => 'Through-Hulls & Seacocks',
                'summary' => 'Rebedding, replacements, and hose upgrades below the waterline.',
                'body' => 'We pull, inspect, and rebed fittings with marine sealants and proper backing — then pressure-test before splash.',
                'image' => 'https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?auto=format&fit=crop&w=1600&q=80',
            ],
            'winterization' => [
                'title' => 'Winterization Packages',
                'summary' => 'Systems drain, fogging, shrink-wrap coordination, and spring commissioning notes.',
                'body' => 'Fuel, freshwater, and raw-water circuits get treated and tagged ready for spring first-fire.',
                'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1600&q=80',
            ],
            'survey-prep' => [
                'title' => 'Survey Prep',
                'summary' => 'Pre-purchase and insurance survey readiness for brokers and buyers.',
                'body' => 'Keelwright stages access, documents known issues, and completes punch-list fixes before the surveyor arrives.',
                'image' => 'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}