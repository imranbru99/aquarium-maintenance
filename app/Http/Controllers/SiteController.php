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

        return back()->with('success', 'Thanks! Clearcurrent will follow up within one business day.');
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
            'freshwater-maintenance' => [
                'title' => 'Freshwater Maintenance',
                'summary' => 'Glass, gravel vacuum, filter check, and parameter logging for planted or community tanks.',
                'body' => 'Clearcurrent freshwater visits keep chemistry notes with the tank record so trends are visible before crashes.',
                'image' => 'https://images.unsplash.com/photo-1524704654690-b56af26e9bf2?auto=format&fit=crop&w=1600&q=80',
            ],
            'reef-polishing-visit' => [
                'title' => 'Reef Polishing Visit',
                'summary' => 'Saltwater glass, skimmer checks, and alkalinity notes for reef systems.',
                'body' => 'Reef visits prioritize stability — we document salinity and alkalinity, not just shine the front pane.',
                'image' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80',
            ],
            'water-change-service' => [
                'title' => 'Water Change Service',
                'summary' => 'Scheduled water changes with matched temperature and salinity.',
                'body' => 'Water changes are logged with volume and parameters so livestock stress stays low.',
                'image' => 'https://images.unsplash.com/photo-1522069169877-c996ed0908d0?auto=format&fit=crop&w=1600&q=80',
            ],
            'equipment-service' => [
                'title' => 'Equipment Service',
                'summary' => 'Pump, heater, and filter media service with parts tracked from inventory.',
                'body' => 'Failed heaters and clogged media are caught on route before they become livestock emergencies.',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80',
            ],
            'algae-remediation' => [
                'title' => 'Algae Remediation',
                'summary' => 'Cause-focused algae plans — light, nutrients, and maintenance cadence.',
                'body' => 'We treat algae as a systems symptom and adjust visit plans accordingly.',
                'image' => 'https://images.unsplash.com/photo-1583212292454-1fe6229603b7?auto=format&fit=crop&w=1600&q=80',
            ],
            'new-tank-cycling' => [
                'title' => 'New-Tank Cycling Support',
                'summary' => 'Guided cycling with test logs until the tank is livestock-ready.',
                'body' => 'Cycling support prevents impatient stocking that crashes new systems.',
                'image' => 'https://images.unsplash.com/photo-1437623889155-075d4f4e78f2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
