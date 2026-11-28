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

        return back()->with('success', 'Thanks! Loomlight will follow up within one business day.');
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
            'yarn-retail' => [
                'title' => 'Yarn Retail',
                'summary' => 'Fibers with dye-lot tracking for matching projects.',
                'body' => 'Lot numbers attach to inventory so leftover skeins can finish later projects.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'craft-kits' => [
                'title' => 'Craft Kits',
                'summary' => 'Curated kits for embroidery, crochet, and beginner crafts.',
                'body' => 'Kits pull component stock so shelves and classes do not compete blindly.',
                'image' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80',
            ],
            'workshop-class' => [
                'title' => 'Workshop Class',
                'summary' => 'Instructor-led evenings with reserved seats and materials.',
                'body' => 'Appointments reserve capacity and kit inventory before the door opens.',
                'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1600&q=80',
            ],
            'framing-guidance' => [
                'title' => 'Framing Guidance',
                'summary' => 'Advice and referral notes for finished fiber and paper art.',
                'body' => 'Guidance jobs capture size and finish preferences for follow-up quotes.',
                'image' => 'https://images.unsplash.com/photo-1482160549825-59d1b23cb208?auto=format&fit=crop&w=1600&q=80',
            ],
            'makerspace-rental' => [
                'title' => 'Makerspace Rental',
                'summary' => 'Table and tool-kit rentals for independent makers.',
                'body' => 'Rentals invoice deposits and tool checklists on the same record.',
                'image' => 'https://images.unsplash.com/photo-1609207825181-52d3214556dd?auto=format&fit=crop&w=1600&q=80',
            ],
            'party-craft-night' => [
                'title' => 'Party Craft Night',
                'summary' => 'Private group nights with themed kits.',
                'body' => 'Party bookings reserve seats, kits, and cleanup windows.',
                'image' => 'https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
