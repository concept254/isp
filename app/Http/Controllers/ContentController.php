<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Product;
use App\Models\Service;
use App\Support\Notifier;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function gallery()
    {
        $items = GalleryItem::active()->get();
        $this->seo('Gallery | ISP Technologies SA', 'A look inside our facilities, processes and products.');

        return view('gallery', [
            'items' => $items->map(fn ($g) => ['id' => $g->id, 'title' => $g->title, 'caption' => $g->caption, 'category' => $g->category, 'image' => $g->image_url])->values(),
            'categories' => $items->pluck('category')->unique()->values(),
        ]);
    }

    public function faqs()
    {
        $this->seo('Frequently Asked Questions | ISP Technologies SA', 'Answers about data erasure, collections, remarketing, orders and support.');

        return view('faqs', ['faqs' => Faq::active()->get()->groupBy('category')]);
    }

    public function support()
    {
        $this->seo('Support | ISP Technologies SA', 'Get help from ISP Technologies: registered client tickets, WhatsApp, phone and email support.');

        return view('support', ['faqs' => Faq::active()->where('category', 'Support & Accounts')->get()]);
    }

    public function contact()
    {
        $this->seo('Contact Us | ISP Technologies SA', 'Contact ISP Technologies SA in Johannesburg, Maputo and our partner network. Call, WhatsApp, email or send a message.');

        $branches = Branch::active()->get();

        return view('contact', ['branches' => $branches->groupBy('country')]);
    }

    public function contactSend(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:40',
            'company' => 'nullable|string|max:160',
            'subject' => 'nullable|string|max:160',
            'message' => 'required|string|max:4000',
            'website' => 'prohibited',
        ]);

        unset($data['website']);

        $inquiry = Inquiry::create($data + ['type' => 'contact', 'user_id' => auth()->id()]);
        Notifier::admin('New enquiry: '.($data['subject'] ?? null ?: 'Website contact form'), 'emails.inquiry-admin', ['inquiry' => $inquiry], $inquiry->email);
        Notifier::send($inquiry->email, 'We received your message', 'emails.inquiry-customer', ['inquiry' => $inquiry]);

        return back()->with('success', 'Thank you. Your message has been sent and a copy emailed to you. We will respond shortly.');
    }

    public function page(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();
        $this->seo($page->meta_title ?: $page->title, $page->meta_description ?: $page->intro);

        return view('page', compact('page'));
    }

    public function sitemap()
    {
        $urls = collect(['/', '/about', '/services', '/products', '/specials', '/news', '/gallery', '/faqs', '/support', '/contact', '/brands', '/track-order'])
            ->map(fn ($u) => ['loc' => url($u), 'mod' => now()]);
        foreach (Service::active()->get() as $s) {
            $urls->push(['loc' => route('services.show', $s->slug), 'mod' => $s->updated_at]);
        }
        foreach (\App\Models\Brand::active()->get() as $b) {
            $urls->push(['loc' => route('brand.show', $b->slug), 'mod' => $b->updated_at]);
        }
        foreach (Product::active()->get() as $p) {
            $urls->push(['loc' => route('products.show', $p->slug), 'mod' => $p->updated_at]);
        }
        foreach (NewsPost::published()->get() as $n) {
            $urls->push(['loc' => route('news.show', $n->slug), 'mod' => $n->updated_at]);
        }
        foreach (Page::published()->get() as $pg) {
            $urls->push(['loc' => route('page', $pg->slug), 'mod' => $pg->updated_at]);
        }

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /account\nDisallow: /cart\nDisallow: /checkout\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
