@php
/*
 | SEO head tags (title, description, canonical, robots, hreflang, Open Graph, Twitter, JSON-LD).
 | Rewritten 2026-12-04. Everything is computed defensively so a missing field can never break a page.
 | Original file: _backup-2026-12-04/resources/views/frontend/includes/metanames.blade.php
 */
$__brand = 'Uthsavi';
$__title = ''; $__desc = ''; $__keywords = ''; $__image = ''; $__ogType = 'website';
$__canonical = url()->current(); $__robots = 'index, follow, max-image-preview:large';
$__schema = []; $__crumbs = [];
try {
    $__g = \App\Helpers\GeneralHelper::Generals();
    if (!empty($__g->title)) { $__brand = trim($__g->title); }
    $__clean = function ($t, $len = 160) {
        $t = html_entity_decode(strip_tags((string) $t), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $t = trim(preg_replace('/\s+/u', ' ', $t));
        return \Illuminate\Support\Str::limit($t, $len, '…');
    };
    $__abs = function ($path) { return $path ? (preg_match('#^https?://#', $path) ? $path : asset(ltrim($path, '/'))) : ''; };

    // 1) Title / description / keywords from the record of this page (same priority as before)
    $__src = null;
    if (Route::is('index') && !empty($__g)) { $__src = $__g; }
    if (!empty($contant)) { $__src = $contant; }
    if (!empty($info)) { $__src = $info; }
    if ($__src) {
        $__title = trim((string) ($__src->title_tag ?? ''));
        $__desc = trim((string) ($__src->meta_description ?? ''));
        $__keywords = trim((string) ($__src->meta_keyword ?? ''));
    }

    // 2) Fallback title: page name + brand
    $__pageName = '';
    $__isAuthor = !empty($info) && $info instanceof \App\Models\Author;
    if ($__isAuthor) { $__pageName = $__clean($info->name, 60) . (!empty($info->designation) ? ' – ' . $__clean($info->designation, 40) : ''); }
    elseif (!empty($info->title)) { $__pageName = $__clean($info->title, 70); }
    elseif (!empty($error)) { $__pageName = 'Page Not Found'; }
    else {
        $__rn = optional(Route::current())->getName();
        $__pageName = \Illuminate\Support\Str::headline($__rn ?: (request()->segment(1) ?: 'Home'));
    }
    if ($__title === '') { $__title = $__pageName . ' | ' . $__brand; }

    // 3) Fallback description
    if ($__desc === '') {
        $__d = $__isAuthor ? ($info->short_bio ?: $info->full_bio) : ($info->short_desc ?? $info->description ?? $contant->description ?? '');
        $__desc = $__d ? $__clean($__d, 158) : $__title;
    }

    // 4) Image for social sharing
    $__imgDirs = [
        \App\Models\Product::class => 'product_images', \App\Models\Blog::class => 'blog_images',
        \App\Models\ProductCategory::class => 'category_images', \App\Models\Cms::class => 'cms_images',
        \App\Models\Blogcat::class => 'blog_images',
    ];
    if (!empty($info) && !empty($info->image)) {
        foreach ($__imgDirs as $__cls => $__dir) { if ($info instanceof $__cls) { $__image = $__abs($__dir . '/' . $info->image); break; } }
    }
    if ($__isAuthor && $info->photoUrl()) { $__image = $info->photoUrl(); }
    if (!$__image && !empty($contant->image)) { $__image = $__abs('contant_images/' . $contant->image); }
    if (!$__image) {
        $__bn = \App\Models\Banner::where('status', 1)->orderBy('sort_order', 'ASC')->value('image');
        $__image = $__bn ? $__abs('banner_images/' . $__bn) : asset('images/logo-black.webp');
    }

    // 5) Canonical: self-referencing, without query string. Duplicate CMS copy points to the main page.
    if (request()->is('page/order-with-uthsavi')) { $__canonical = url('order-with-uthsavi'); }

    // 6) Robots: keep private / utility pages out of the index
    if (!empty($error) || !empty($preview) || request()->is('login', 'register', 'forgot-password', 'reset-password*', 'mycart', 'search', 'user/*', 'dashboard', 'profile', 'utpanel*', 'cart*', 'minicart*', 'filter/*')) {
        $__robots = 'noindex, follow';
    }

    // 7) Structured data (always built with json_encode)
    $__home = url('/');
    $__org = ['@type' => 'FurnitureStore', '@id' => $__home . '/#organization', 'name' => $__brand, 'url' => $__home . '/',
        'logo' => asset('images/logo-black.webp')];
    if (!empty($__g->phone)) { $__org['telephone'] = trim($__g->phone); }
    if (!empty($__g->email)) { $__org['email'] = trim($__g->email); }
    if (!empty($__g->address)) { $__org['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $__clean($__g->address, 300), 'addressCountry' => 'IN']; }
    $__org['image'] = $__image;
    $__same = [];
    if (!empty($__g->social_data)) { foreach ((array) json_decode($__g->social_data) as $__s) { if (!empty($__s->social_url) && preg_match('#^https?://#', $__s->social_url)) { $__same[] = $__s->social_url; } } }
    if ($__same) { $__org['sameAs'] = array_values(array_unique($__same)); }
    $__orgRef = ['@id' => $__home . '/#organization'];

    if (Route::is('index')) {
        $__schema[] = $__org;
        $__schema[] = ['@type' => 'WebSite', '@id' => $__home . '/#website', 'url' => $__home . '/', 'name' => $__brand, 'publisher' => $__orgRef, 'inLanguage' => 'en'];
    } else {
        $__crumbs[] = ['Home', $__home . '/'];
        if (!empty($info) && $info instanceof \App\Models\Product) {
            $__crumbs[] = ['Collection', url('products')];
            $__crumbs[] = [$__clean($info->title, 100), $__canonical];
            $__p = ['@type' => 'Product', 'name' => $__clean($info->title, 150), 'url' => $__canonical, 'image' => [$__image],
                'description' => $__clean($info->short_desc ?: ($info->description ?: $__desc), 500), 'brand' => ['@type' => 'Brand', 'name' => $__brand]];
            if (!empty($info->product_code)) { $__p['sku'] = trim($info->product_code); }
            if (!empty($info->material)) { $__p['material'] = $__clean($info->material, 100); }
            $__price = is_numeric($info->price) ? (float) $info->price : 0;
            if ($__price > 0 && !empty($info->discount) && is_numeric($info->discount)) { $__price = $__price - ($__price * $info->discount / 100); }
            if ($__price > 0) { $__p['offers'] = ['@type' => 'Offer', 'url' => $__canonical, 'priceCurrency' => 'INR', 'price' => round($__price, 2), 'seller' => $__orgRef]; }
            $__schema[] = $__p;
            $__ogType = 'product';
        } elseif (!empty($info) && $info instanceof \App\Models\Blog) {
            $__crumbs[] = ['Blog', url('blog')];
            $__crumbs[] = [$__clean($info->title, 100), $__canonical];
            $__pub = !empty($info->published_at) ? $info->published_at : ($info->blog_date ?? null);
            try { $__pub = $__pub ? \Carbon\Carbon::parse($__pub)->toIso8601String() : optional($info->created_at)->toIso8601String(); } catch (\Throwable $e) { $__pub = optional($info->created_at)->toIso8601String(); }
            $__b = ['@type' => 'BlogPosting', 'headline' => $__clean($info->title, 110), 'url' => $__canonical, 'mainEntityOfPage' => $__canonical,
                'image' => [$__image], 'description' => $__desc, 'publisher' => $__orgRef, 'inLanguage' => 'en'];
            if ($__pub) { $__b['datePublished'] = $__pub; }
            try {
                if (!empty($info->last_updated_at)) { $__b['dateModified'] = \Carbon\Carbon::parse($info->last_updated_at, 'UTC')->toIso8601String(); }
                elseif (!empty($info->updated_at)) { $__b['dateModified'] = $info->updated_at->toIso8601String(); }
            } catch (\Throwable $e) {}
            $__au = null;
            try { $__au = !empty($info->author_id) ? $info->author : null; } catch (\Throwable $e) { $__au = null; }
            $__an = trim((string) ($info->author_name ?? ''));
            if ($__au && (int) $__au->status === 1) {
                $__b['author'] = ['@type' => 'Person', '@id' => url('author/' . $__au->slug) . '#person', 'name' => $__au->name, 'url' => url('author/' . $__au->slug)];
            } else {
                $__b['author'] = $__an !== '' ? ['@type' => 'Person', 'name' => $__an] : $__orgRef;
            }
            $__schema[] = $__b;
            $__schema[] = $__org;
            $__ogType = 'article';
        } elseif ($__isAuthor) {
            $__crumbs[] = ['Blog', url('blog')];
            $__crumbs[] = [$__clean($info->name, 100), $__canonical];
            $__person = ['@type' => 'Person', '@id' => $__canonical . '#person', 'name' => $__clean($info->name, 100), 'url' => $__canonical, 'worksFor' => $__orgRef];
            if (!empty($info->designation)) { $__person['jobTitle'] = $__clean($info->designation, 100); }
            if (!empty($info->short_bio) || !empty($info->full_bio)) { $__person['description'] = $__clean($info->short_bio ?: $info->full_bio, 300); }
            if ($info->photoUrl()) { $__person['image'] = $info->photoUrl(); }
            if ($info->socialList()) { $__person['sameAs'] = $info->socialList(); }
            if (!empty($info->expertise)) { $__person['knowsAbout'] = array_values(array_filter(array_map('trim', preg_split('/[,\n]+/', (string) $info->expertise)))); }
            if (!empty($info->languages)) { $__person['knowsLanguage'] = array_values(array_filter(array_map('trim', preg_split('/[,\n]+/', (string) $info->languages)))); }
            $__schema[] = ['@type' => 'ProfilePage', 'url' => $__canonical, 'mainEntity' => $__person];
            $__schema[] = $__org;
            $__ogType = 'profile';
        } elseif (!empty($info) && ($info instanceof \App\Models\ProductCategory)) {
            $__crumbs[] = ['Collection', url('products')];
            $__crumbs[] = [$__clean($info->title, 100), $__canonical];
        } elseif (!empty($info) && ($info instanceof \App\Models\Blogcat)) {
            $__crumbs[] = ['Blog', url('blog')];
            $__crumbs[] = [$__clean($info->title, 100), $__canonical];
        } elseif (empty($error)) {
            $__crumbs[] = [$__pageName, $__canonical];
        }
        if (count($__crumbs) > 1 && empty($error)) {
            $__items = [];
            foreach ($__crumbs as $__i => $__c) { $__items[] = ['@type' => 'ListItem', 'position' => $__i + 1, 'name' => $__c[0], 'item' => $__c[1]]; }
            $__schema[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $__items];
        }
    }
} catch (\Throwable $__e) {
    report($__e);
    if ($__title === '') { $__title = $__brand; }
}
$__jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_PARTIAL_OUTPUT_ON_ERROR;
@endphp
<title>{{ $__title }}</title>
@if($__keywords !== '')
<meta name="keywords" content="{{ $__keywords }}" />
@endif
<meta name="description" content="{{ $__desc }}">
<meta name="robots" content="{{ $__robots }}">
@if(empty($error))
<link rel="canonical" href="{{ $__canonical }}" />
<link rel="alternate" hreflang="en" href="{{ $__canonical }}" />
<link rel="alternate" hreflang="x-default" href="{{ $__canonical }}" />
@endif
<meta property="og:locale" content="en_IN">
<meta property="og:type" content="{{ $__ogType }}">
<meta property="og:site_name" content="{{ $__brand }}">
<meta property="og:title" content="{{ $__title }}">
<meta property="og:description" content="{{ $__desc }}">
<meta property="og:url" content="{{ $__canonical }}">
<meta property="og:image" content="{{ $__image }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $__title }}">
<meta name="twitter:description" content="{{ $__desc }}">
<meta name="twitter:image" content="{{ $__image }}">
@if(!empty($__schema))
<script type="application/ld+json">{!! json_encode(['@' . 'context' => 'https://schema.org', '@graph' => $__schema], $__jsonFlags) !!}</script>
@endif
