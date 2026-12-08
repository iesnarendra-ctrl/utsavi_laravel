<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\General;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;

/**
 * Data shared by every page of the Next.js frontend: site settings (header, footer, default SEO)
 * and the collection links shown in the footer. Mirrors frontend/common/footer.blade.php.
 */
class LayoutController extends Controller
{
    public function index(): JsonResponse
    {
        $general = General::where('id', 1)->first();

        $social = [];
        if ($general && !empty($general->social_data)) {
            foreach ((array) json_decode($general->social_data, true) as $item) {
                if (empty($item['social_url'])) {
                    continue;
                }
                $social[] = [
                    'title' => (string) ($item['social_title'] ?? ''),
                    'url'   => (string) $item['social_url'],
                    'icon'  => (string) ($item['social_icon'] ?? ''),
                    'sort'  => (int) ($item['sort_order'] ?? 0),
                ];
            }
            usort($social, fn ($a, $b) => $a['sort'] <=> $b['sort']);
        }

        $categories = ProductCategory::where('status', 1)
            ->where('parent_id', 0)
            ->orderBy('sort_order', 'ASC')
            ->limit(5)
            ->get(['title', 'slug_url'])
            ->map(fn ($c) => ['title' => $c->title, 'slug' => $c->slug_url])
            ->values();

        return response()->json([
            'settings' => [
                'title'            => $general->title ?? config('app.name'),
                'phone'            => $general->phone ?? '',
                'email'            => $general->email ?? '',
                'whatsapp'         => $general->whats_app ?? '',
                'address_html'     => $general->address ?? '',
                'open_hours'       => $general->open_hours ?? '',
                // Same rule as footer.blade.php: the last year in the text becomes the current year.
                'copyright_year'   => preg_replace('/\b20\d{2}\b(?!.*\b20\d{2}\b)/', date('Y'), (string) ($general->copyright_text ?? '')) ?: date('Y'),
                'meta_title'       => $general->title_tag ?? '',
                'meta_description' => $general->meta_description ?? '',
                'meta_keywords'    => $general->meta_keyword ?? '',
                // Public site key of the "I am not a robot" box on the enquiry forms (the secret stays in Laravel).
                'recaptcha_key'    => (string) (config('services.recaptcha.key') ?: ''),
            ],
            'social'              => $social,
            'footer_categories'   => $categories,
        ]);
    }
}
