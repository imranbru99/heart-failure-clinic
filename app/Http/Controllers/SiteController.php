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

        return back()->with('success', 'Thanks! Cardiora will follow up within one business day.');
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
            'gdmt-titration-clinic' => [
                'title' => 'GDMT Titration Clinic',
                'summary' => 'Medication step-ups with lab boards.',
                'body' => 'Cardiora logs titration steps on the HF case.',
                'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d9601?auto=format&fit=crop&w=1600&q=80',
            ],
            'remote-weight-monitoring' => [
                'title' => 'Remote Weight Monitoring',
                'summary' => 'Daily scale alerts with nurse review.',
                'body' => 'Remote jobs publish alert thresholds beside the invoice.',
                'image' => 'https://images.unsplash.com/photo-1573497019940-c28a57d18df1?auto=format&fit=crop&w=1600&q=80',
            ],
            'iv-diuretic-infusion-day' => [
                'title' => 'IV Diuretic Infusion Day',
                'summary' => 'Same-day infusion windows.',
                'body' => 'Infusion slots barcode vials and visit notes.',
                'image' => 'https://images.unsplash.com/photo-1504439905071-c0f33ab9a19e?auto=format&fit=crop&w=1600&q=80',
            ],
            'device-clinic-handoff' => [
                'title' => 'Device Clinic Handoff',
                'summary' => 'ICD/CRT coordination with device teams.',
                'body' => 'Device handoffs store interrogation ETAs on the file.',
                'image' => 'https://images.unsplash.com/photo-1584438784894-fa80e85c2d7f?auto=format&fit=crop&w=1600&q=80',
            ],
            'advanced-hf-referral' => [
                'title' => 'Advanced HF Referral',
                'summary' => 'Evaluation for advanced therapies.',
                'body' => 'Advanced pathways publish referral packets next to the claim.',
                'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d9601?auto=format&fit=crop&w=1600&q=80',
            ],
            'caregiver-education-visit' => [
                'title' => 'Caregiver Education Visit',
                'summary' => 'Family teaching after discharge.',
                'body' => 'Education visits store teach-back notes on the visit.',
                'image' => 'https://images.unsplash.com/photo-1573497019940-c28a57d18df1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
