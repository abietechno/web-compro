<?php
// CORS headers untuk React frontend
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$path = $_GET['path'] ?? '';

switch ($path) {
    case 'content':
        getFullContent();
        break;
    case 'services':
        getServices();
        break;
    case 'portfolio':
        getPortfolio();
        break;
    case 'products':
        getProducts();
        break;
    case 'projects':
        getProjects();
        break;
    default:
        echo json_encode(['error' => 'Endpoint not found']);
        http_response_code(404);
}

// ─── Helpers ───────────────────────────────────────────────────────────────

function getFullContent(): void {
    $db = getDB();
    $lang = $_GET['lang'] ?? 'id';
    $l = ($lang === 'en') ? 'en' : 'id';

    // Company profile
    $rows = $db->query("SELECT `key`, value FROM company_profile")->fetchAll();
    $profile = [];
    foreach ($rows as $row) {
        $profile[$row['key']] = $row['value'];
    }

    // Services
    $services = $db->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    $servicesOut = array_map(fn($s) => [
        'slug'        => $s['slug'],
        'icon_name'   => $s['icon_name'],
        'label'       => $s["label_$l"],
        'description' => $s["description_$l"],
        'image_url'   => $s['image_url'],
        'features'    => json_decode($s["features_$l"] ?? '[]'),
        'gallery'     => json_decode($s['gallery'] ?? '[]'),
        'feat_cards'  => json_decode($s["feat_cards_$l"] ?? '[]'),
    ], $services);

    // Products (formerly Portfolio table)
    $products = [];
    try {
        $products = $db->query("SELECT * FROM products WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    } catch (\Exception $e) {
        // Fallback jika rename gagal
        $products = $db->query("SELECT * FROM portfolio WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    }
    $productsOut = array_map(fn($p) => [
        'id'          => $p['slug'],
        'clientName'  => $p["client_name_$l"],
        'alt'         => $p["alt_$l"],
        'coverImage'  => $p['cover_image'],
        'type'        => $p['type'],
        'gallery'     => json_decode($p['gallery'] ?? '[]'),
    ], $products);

    // Projects
    $projectsOut = [];
    try {
        $projects = $db->query("SELECT * FROM projects WHERE is_active=1 ORDER BY sort_order")->fetchAll();
        $projectsOut = array_map(fn($p) => [
            'id'          => $p['slug'],
            'clientName'  => $p["client_name_$l"],
            'alt'         => $p["alt_$l"],
            'coverImage'  => $p['cover_image'],
            'type'        => $p['type'],
            'gallery'     => json_decode($p['gallery'] ?? '[]'),
        ], $projects);
    } catch (\Exception $e) {
        // Table doesn't exist yet, skip or return empty
    }

    // Testimonials
    $testimonials = $db->query("SELECT * FROM testimonials WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    $testimonialsOut = array_map(fn($t) => [
        'quote'    => $t["quote_$l"],
        'author'   => $t['author'],
        'role'     => $t["role_$l"],
        'imageUrl' => $t['image_url'],
    ], $testimonials);

    // Team
    $team = $db->query("SELECT * FROM team_members WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    $teamOut = array_map(fn($m) => [
        'name'     => $m['name'],
        'role'     => $m["role_$l"],
        'imageUrl' => $m['image_url'],
    ], $team);

    // Company Values
    $valuesOut = [];
    try {
        $values = $db->query("SELECT * FROM company_values WHERE is_active=1 ORDER BY sort_order")->fetchAll();
        $valuesOut = array_map(fn($v) => [
            'title'       => $v["title_$l"],
            'description' => $v["description_$l"],
            'icon'        => $v['icon_name'],
        ], $values);
    } catch (\Exception $e) {
        // Table doesn't exist yet, skip
    }

    // SEO settings per halaman
    $seoRows = [];
    try {
        $seoData = $db->query("SELECT page_key, title_$l as title, description_$l as description, keywords_$l as keywords, og_image FROM seo_settings")->fetchAll();
        foreach ($seoData as $row) {
            $seoRows[$row['page_key']] = [
                'title'       => $row['title'],
                'description' => $row['description'],
                'keywords'    => $row['keywords'],
                'ogImage'     => $row['og_image'],
            ];
        }
    } catch (\Exception $e) {
        // Tabel belum ada, skip
    }

    // Sales Contacts (untuk floating button)
    $contactsOut = [];
    try {
        $contacts = $db->query("SELECT id, name, phone, whatsapp_message FROM sales_contacts WHERE is_active=1 ORDER BY sort_order")->fetchAll();
        $contactsOut = array_map(fn($c) => [
            'id'              => $c['id'],
            'name'            => $c['name'],
            'phone'           => $c['phone'],
            'whatsappMessage' => $c['whatsapp_message'] ?: ($profile["whatsapp_message_$l"] ?? ''),
        ], $contacts);
    } catch (\Exception $e) {
        $contactsOut = [[
            'id'              => 1,
            'name'            => 'Konsultan Utama',
            'phone'           => $profile['phone'] ?? '',
            'whatsappMessage' => $profile["whatsapp_message_$l"] ?? '',
        ]];
    }

    echo json_encode([
        'companyProfile' => [
            'name'              => $profile['name'] ?? '',
            'tagline'           => $profile["tagline_$l"] ?? '',
            'logoUrl'           => $profile['logo_url'] ?? '',
            'address'           => $profile['address'] ?? '',
            'phone'             => $profile['phone'] ?? '',
            'email'             => $profile['email'] ?? '',
            'about'             => $profile["about_$l"] ?? '',
            'googleMapsEmbedUrl'=> $profile['maps_embed_url'] ?? '',
            'heroImageUrl'      => $profile['hero_image_url'] ?? '',
            'footerBgColor'     => $profile['footer_bg_color'] ?? '#111827',
            'footerTextColor'   => $profile['footer_text_color'] ?? '#9ca3af',
            'footerAccentColor' => $profile['footer_accent_color'] ?? '#ef4444',
        ],
        'siteSettings' => [
            'siteUrl'             => $profile['seo_site_url'] ?? '',
            'siteName'            => $profile["seo_site_name_$l"] ?? '',
            'googleAnalytics'     => $profile['seo_google_analytics'] ?? '',
            'googleVerification'  => $profile['seo_google_verification'] ?? '',
            'twitterHandle'       => $profile['seo_twitter_handle'] ?? '',
        ],
        'seoPages'        => $seoRows,
        'heroTitle'       => $profile["hero_title_$l"] ?? '',
        'heroSubtitle'    => $profile["hero_subtitle_$l"] ?? '',
        'whatsappMessage' => $profile["whatsapp_message_$l"] ?? '',
        'homeTexts' => [
            'latestPortfolioTitle'    => $profile["home_portfolio_title_$l"] ?? '',
            'latestPortfolioSubtitle' => $profile["home_portfolio_subtitle_$l"] ?? '',
            'featuredServicesTitle'   => $profile["home_services_title_$l"] ?? '',
            'featuredServicesSubtitle'=> $profile["home_services_subtitle_$l"] ?? '',
            'aboutTitle'              => $profile["home_about_title_$l"] ?? '',
            'testimonialsTitle'       => $profile["home_testimonials_title_$l"] ?? '',
            'testimonialsSubtitle'    => $profile["home_testimonials_subtitle_$l"] ?? '',
            'viewAllProjectsBtn'      => $profile["home_view_all_btn_$l"] ?? '',
            'moreAboutUsBtn'          => $profile["home_more_about_btn_$l"] ?? '',
            'exploreServicesBtn'      => $profile["home_explore_btn_$l"] ?? '',
            'viewPortfolioBtn'        => $profile["home_portfolio_btn_$l"] ?? '',
            'chatProductBtn'          => $profile["home_chat_product_btn_$l"] ?? 'Tanya Produk',
        ],
        'ctaTexts' => [
            'title'    => $profile["cta_title_$l"] ?? '',
            'subtitle' => $profile["cta_subtitle_$l"] ?? '',
            'button'   => $profile["cta_button_$l"] ?? '',
        ],
        'footerTexts' => [
            'copyright'     => $profile["footer_copyright_$l"] ?? ($profile['name'] ?? ''),
            'servicesTitle' => $profile["footer_services_title_$l"] ?? '',
            'companyTitle'  => $profile["footer_company_title_$l"] ?? '',
        ],
        'uiLabels' => [
            'contactConsultant' => $profile["ui_contact_consultant_$l"] ?: ($l === 'en' ? 'Contact Consultant' : 'Hubungi Konsultan'),
            'viewDetails'       => $profile["ui_view_details_$l"]       ?: ($l === 'en' ? 'View Details'       : 'Lihat Detail'),
            'learnMore'         => $profile["ui_learn_more_$l"]         ?: ($l === 'en' ? 'Learn More'         : 'Pelajari Lebih Lanjut'),
            'allRightsReserved' => $profile["ui_footer_copyright_$l"]  ?: ($profile['name'] ?? ''),
            'services'          => $profile["ui_footer_services_$l"]   ?: ($l === 'en' ? 'Services'   : 'Layanan'),
            'company'           => $profile["ui_footer_company_$l"]    ?: ($l === 'en' ? 'Company'    : 'Perusahaan'),
        ],
        'services'        => $servicesOut,
        'portfolioData'   => $productsOut, // Keep for backward compatibility
        'productsData'    => $productsOut,
        'projectsData'    => $projectsOut,
        'testimonials'    => $testimonialsOut,
        'teamMembers'     => $teamOut,
        'companyValues'   => $valuesOut,
        'salesContacts'   => $contactsOut,
    ], JSON_UNESCAPED_UNICODE);
}

function getServices(): void {
    $db  = getDB();
    $lang = $_GET['lang'] ?? 'id';
    $l   = ($lang === 'en') ? 'en' : 'id';
    $rows = $db->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    $out  = array_map(fn($s) => [
        'slug'        => $s['slug'],
        'icon_name'   => $s['icon_name'],
        'label'       => $s["label_$l"],
        'description' => $s["description_$l"],
        'image_url'   => $s['image_url'],
        'features'    => json_decode($s["features_$l"] ?? '[]'),
        'gallery'     => json_decode($s['gallery'] ?? '[]'),
        'feat_cards'  => json_decode($s["feat_cards_$l"] ?? '[]'),
    ], $rows);
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
}

function getPortfolio(): void {
    getProducts();
}

function getProducts(): void {
    $db  = getDB();
    $lang = $_GET['lang'] ?? 'id';
    $l   = ($lang === 'en') ? 'en' : 'id';
    $rows = [];
    try {
        $rows = $db->query("SELECT * FROM products WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    } catch (\Exception $e) {
        $rows = $db->query("SELECT * FROM portfolio WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    }
    $out  = array_map(fn($p) => [
        'id'         => $p['slug'],
        'clientName' => $p["client_name_$l"],
        'alt'        => $p["alt_$l"],
        'coverImage' => $p['cover_image'],
        'type'       => $p['type'],
        'gallery'    => json_decode($p['gallery'] ?? '[]'),
    ], $rows);
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
}

function getProjects(): void {
    $db  = getDB();
    $lang = $_GET['lang'] ?? 'id';
    $l   = ($lang === 'en') ? 'en' : 'id';
    $rows = [];
    try {
        $rows = $db->query("SELECT * FROM projects WHERE is_active=1 ORDER BY sort_order")->fetchAll();
    } catch (\Exception $e) {
        // Table doesn't exist or is empty
    }
    $out  = array_map(fn($p) => [
        'id'         => $p['slug'],
        'clientName' => $p["client_name_$l"],
        'alt'        => $p["alt_$l"],
        'coverImage' => $p['cover_image'],
        'type'       => $p['type'],
        'gallery'    => json_decode($p['gallery'] ?? '[]'),
    ], $rows);
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
}
