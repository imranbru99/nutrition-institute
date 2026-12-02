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

        return back()->with('success', 'Thanks! Nutriforge will follow up within one business day.');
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
            'dietary-assessment-diagnostic' => [
                'title' => 'Dietary Assessment Diagnostic',
                'summary' => 'Baseline skills map before the first tutoring pack.',
                'body' => 'Nutriforge starts with a skills map so tutoring hours hit the gaps that actually move grades.',
                'image' => 'https://images.unsplash.com/photo-1490645935967-10de6d4575ae?auto=format&fit=crop&w=1600&q=80',
            ],
            'macro-math-coaching' => [
                'title' => 'Macro-Math Coaching',
                'summary' => 'Concept rebuilds and practice sets by grade band.',
                'body' => 'Math jobs store topic notes so the next session builds on the last — not a cold restart.',
                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80',
            ],
            'clinical-nutrition-block' => [
                'title' => 'Clinical Nutrition Block',
                'summary' => 'Decoding, fluency, and comprehension coaching.',
                'body' => 'Reading blocks pace phonics and comprehension without shame spirals.',
                'image' => 'https://images.unsplash.com/photo-1498837167922-ddd556994c7f?auto=format&fit=crop&w=1600&q=80',
            ],
            'michigan-avenue-kitchen-lab' => [
                'title' => 'Michigan Avenue Kitchen Lab',
                'summary' => 'Supervised after-school work with start rituals.',
                'body' => 'Labs capture attendance and subject focus so parents see what got finished.',
                'image' => 'https://images.unsplash.com/photo-1490812557786-973e3c34416f?auto=format&fit=crop&w=1600&q=80',
            ],
            'nutrition-science-cohort' => [
                'title' => 'Nutrition Science Cohort',
                'summary' => 'Peer cohorts with shared goals and check-ins.',
                'body' => 'Cohorts keep attendance and homework checkpoints on the ERP enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1546554137-7d0e79a0f52c?auto=format&fit=crop&w=1600&q=80',
            ],
            'registered-dietitian-progress-review' => [
                'title' => 'Registered Dietitian Progress Review',
                'summary' => 'Monthly reviews with next-step goals.',
                'body' => 'Reviews attach score trends and classroom notes families can share with teachers.',
                'image' => 'https://images.unsplash.com/photo-1494979878371-67d29c629b7e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
