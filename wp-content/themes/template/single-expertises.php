<?php
/**
 * Template Name: Single Expertise
 * Description: Page détail d'une expertise (single custom post type)
 *
 * Placement : single-expertises.php à la racine du thème
 */

get_header(); ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
    *, *::before, *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .single-exp-page {
        font-family: 'Kumbh Sans', sans-serif;
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .single-exp-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .single-exp-page .container-sm {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB — même style serré
    ===================== */
    .sexp-breadcrumb-area {
        background: #f8fafc;
        padding: 28px 0 26px;
        border-bottom: 1px solid #e2e8f0;
    }

    .sexp-bc-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .sexp-bc-left {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sexp-bc-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
    }

    .sexp-bc-nav li {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .sexp-bc-nav a {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        font-family: 'Kumbh Sans', sans-serif;
        transition: color 0.2s;
    }

    .sexp-bc-nav a:hover { color: #c87a0a; }
    .sexp-bc-nav a i { font-size: 13px; }

    .sexp-bc-sep {
        color: #94a3b8;
        display: flex;
        align-items: center;
    }

    .sexp-bc-sep i { font-size: 13px; }

    .sexp-bc-current {
        font-size: 12px;
        font-weight: 600;
        color: #c87a0a;
        font-family: 'Kumbh Sans', sans-serif;
        max-width: 280px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sexp-bc-heading {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sexp-bc-accent-v {
        width: 3px;
        height: 28px;
        background: #c87a0a;
        border-radius: 2px;
        flex-shrink: 0;
    }

    .sexp-bc-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0d3b6e;
        line-height: 1.15;
        font-family: 'Kumbh Sans', sans-serif;
        letter-spacing: -0.01em;
    }

    .sexp-bc-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }

    .sexp-bc-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 4px 14px;
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-bc-badge i {
        font-size: 13px;
        color: #c87a0a;
    }

    .sexp-bc-back {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        font-family: 'Kumbh Sans', sans-serif;
        transition: color 0.2s;
    }

    .sexp-bc-back:hover { color: #c87a0a; }
    .sexp-bc-back i { font-size: 14px; }

    /* =====================
       HERO DE L'EXPERTISE
    ===================== */
    .sexp-hero {
        background: linear-gradient(135deg, #0d3b6e 0%, #1a5fa8 100%);
        padding: 64px 0 56px;
        position: relative;
        overflow: hidden;
    }

    .sexp-hero::after {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 300px;
        height: 300px;
        border: 40px solid rgba(255,255,255,0.04);
        border-radius: 50%;
        pointer-events: none;
    }

    .sexp-hero::before {
        content: '';
        position: absolute;
        bottom: -40px;
        left: -40px;
        width: 200px;
        height: 200px;
        border: 30px solid rgba(200, 122, 10, 0.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .sexp-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        gap: 32px;
    }

    .sexp-hero-icon {
        width: 72px;
        height: 72px;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sexp-hero-icon i {
        font-size: 32px;
        color: #ffffff;
    }

    .sexp-hero-content {
        flex: 1;
    }

    .sexp-hero-tag {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        background: rgba(200, 122, 10, 0.25);
        color: #fbbf24;
        padding: 4px 12px;
        border-radius: 50px;
        margin-bottom: 14px;
        font-family: 'Kumbh Sans', sans-serif;
        border: 1px solid rgba(200,122,10,0.3);
    }

    .sexp-hero-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
        margin-bottom: 16px;
        font-family: 'Kumbh Sans', sans-serif;
        letter-spacing: -0.01em;
    }

    .sexp-hero-accent {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
    }

    .sexp-hero-line {
        width: 32px;
        height: 3px;
        background: #c87a0a;
        border-radius: 2px;
    }

    .sexp-hero-dot {
        width: 6px;
        height: 6px;
        background: #c87a0a;
        border-radius: 50%;
    }

    .sexp-hero-excerpt {
        font-size: 15px;
        font-weight: 400;
        color: rgba(255,255,255,0.75);
        max-width: 620px;
        line-height: 1.7;
        font-family: 'Kumbh Sans', sans-serif;
        text-align: justify;
    }

    /* =====================
       CONTENU PRINCIPAL
    ===================== */
    .sexp-body {
        padding: 64px 0 80px;
    }

    .sexp-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 48px;
        align-items: flex-start;
    }

    /* --- Contenu principal --- */
    .sexp-main {}

    .sexp-featured-img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 36px;
        display: block;
    }

    .sexp-content {
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-content h2 {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 14px;
        margin-top: 36px;
        line-height: 1.3;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-content h2:first-child { margin-top: 0; }

    .sexp-content h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 10px;
        margin-top: 24px;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-content p {
        font-size: 15px;
        color: #475569;
        line-height: 1.8;
        margin-bottom: 18px;
        font-family: 'Kumbh Sans', sans-serif;
        text-align: justify;
    }

    .sexp-content ul,
    .sexp-content ol {
        padding-left: 20px;
        margin-bottom: 18px;
    }

    .sexp-content li {
        font-size: 15px;
        color: #475569;
        line-height: 1.75;
        margin-bottom: 6px;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-content ul li::marker {
        color: #c87a0a;
    }

    .sexp-content ol li::marker {
        color: #0d3b6e;
        font-weight: 600;
    }

    .sexp-content a {
        color: #1a5fa8;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .sexp-content blockquote {
        border-left: 3px solid #c87a0a;
        background: #fefaf3;
        padding: 16px 20px;
        margin: 24px 0;
        border-radius: 0 8px 8px 0;
        font-size: 15px;
        color: #64748b;
        font-style: italic;
        line-height: 1.7;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-content img {
        max-width: 100%;
        border-radius: 10px;
        margin: 16px 0;
    }

    /* Points forts (si ACF champ répéteur) */
    .sexp-points {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 28px 24px;
        margin: 32px 0;
    }

    .sexp-points-title {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #0d3b6e;
        margin-bottom: 18px;
        font-family: 'Kumbh Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sexp-points-title i {
        font-size: 16px;
        color: #c87a0a;
    }

    .sexp-points-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .sexp-points-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 14px;
        color: #475569;
        line-height: 1.55;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-points-list li i {
        font-size: 16px;
        color: #c87a0a;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* --- Sidebar --- */
    .sexp-sidebar {
        display: flex;
        flex-direction: column;
        gap: 24px;
        position: sticky;
        top: 24px;
    }

    .sexp-sidebar-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 24px 20px;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-sidebar-card-title {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #0d3b6e;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0f5fb;
        display: flex;
        align-items: center;
        gap: 7px;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-sidebar-card-title i {
        font-size: 16px;
        color: #c87a0a;
    }

    /* Méta infos */
    .sexp-meta-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .sexp-meta-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #64748b;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-meta-list li i {
        font-size: 16px;
        color: #0d3b6e;
        flex-shrink: 0;
        width: 20px;
        text-align: center;
    }

    .sexp-meta-list li strong {
        font-weight: 600;
        color: #1e293b;
    }

    /* CTA contact */
    .sexp-cta-card {
        background: #0d3b6e;
        border-radius: 16px;
        padding: 24px 20px;
        text-align: center;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-cta-card i {
        font-size: 32px;
        color: rgba(255,255,255,0.5);
        margin-bottom: 12px;
        display: block;
    }

    .sexp-cta-card h4 {
        font-size: 15px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 8px;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-cta-card p {
        font-size: 13px;
        color: rgba(255,255,255,0.6);
        line-height: 1.55;
        margin-bottom: 18px;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sexp-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        padding: 11px 16px;
        background: #c87a0a;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border-radius: 10px;
        font-family: 'Kumbh Sans', sans-serif;
        transition: background 0.2s, transform 0.15s;
    }

    .sexp-cta-btn:hover {
        background: #a86208;
        transform: translateY(-1px);
    }

    .sexp-cta-btn i { font-size: 16px; }

    /* Autres expertises */
    .sexp-related-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .sexp-related-list li {
        border-bottom: 1px solid #f1f5f9;
    }

    .sexp-related-list li:last-child {
        border-bottom: none;
    }

    .sexp-related-list a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px 0;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        font-family: 'Kumbh Sans', sans-serif;
        transition: color 0.2s;
    }

    .sexp-related-list a:hover { color: #0d3b6e; }

    .sexp-related-list a i {
        font-size: 15px;
        color: #c87a0a;
        flex-shrink: 0;
        transition: transform 0.2s;
    }

    .sexp-related-list a:hover i { transform: translateX(3px); }

    /* Navigation bas de page */
    .sexp-nav-bottom {
        padding: 32px 0;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .sexp-nav-bottom-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .sexp-nav-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #0d3b6e;
        text-decoration: none;
        font-family: 'Kumbh Sans', sans-serif;
        padding: 9px 18px;
        border: 1px solid #dde8f4;
        border-radius: 8px;
        background: #ffffff;
        transition: background 0.2s, border-color 0.2s, color 0.2s;
    }

    .sexp-nav-btn:hover {
        background: #0d3b6e;
        border-color: #0d3b6e;
        color: #ffffff;
    }

    .sexp-nav-btn i { font-size: 15px; }

    .sexp-nav-center {
        font-size: 13px;
        color: #94a3b8;
        font-family: 'Kumbh Sans', sans-serif;
    }

    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 900px) {
        .sexp-layout {
            grid-template-columns: 1fr;
        }

        .sexp-sidebar {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .sexp-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }

        .sexp-bc-right {
            align-items: flex-start;
        }

        .sexp-hero-inner {
            flex-direction: column;
            gap: 20px;
        }

        .sexp-hero-title {
            font-size: 1.7rem;
        }

        .sexp-featured-img {
            height: 240px;
        }

        .sexp-body {
            padding: 40px 0 56px;
        }
    }
</style>

<?php
// Données du post courant
$post_id      = get_the_ID();
$post_title   = get_the_title();
$post_content = get_the_content();
$post_excerpt = get_the_excerpt();
$post_date    = get_the_date('d/m/Y');
$post_author  = get_the_author();
$featured_img = get_the_post_thumbnail_url($post_id, 'large');

// Taxonomie catégorie
$terms     = get_the_terms($post_id, 'expertise_category');
$tag_label = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Expertise';

// Icône (champ ACF ou fallback)
$icon_class = get_post_meta($post_id, 'expertise_icon', true);
if (empty($icon_class)) {
    $icon_class = 'ri-tools-line';
}

// Champs ACF optionnels
$points_forts = function_exists('get_field') ? get_field('points_forts') : null; // Répéteur ACF
$duree        = function_exists('get_field') ? get_field('duree_intervention') : null;
$zone         = function_exists('get_field') ? get_field('zone_intervention') : null;
$equipe       = function_exists('get_field') ? get_field('taille_equipe') : null;

// Expertises connexes (même catégorie, excl. courante)
$related_args = [
    'post_type'      => 'expertises',
    'posts_per_page' => 5,
    'post__not_in'   => [$post_id],
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
];
if (!empty($terms) && !is_wp_error($terms)) {
    $related_args['tax_query'] = [[
        'taxonomy' => 'expertise_category',
        'field'    => 'term_id',
        'terms'    => $terms[0]->term_id,
    ]];
}
$related_expertises = new WP_Query($related_args);

// Navigation prev/next
$prev_post = get_previous_post(false, '', 'expertise_category');
$next_post = get_next_post(false, '', 'expertise_category');
?>

<div class="single-exp-page">

    <!-- Breadcrumb -->
    <section class="sexp-breadcrumb-area">
        <div class="container">
            <div class="sexp-bc-inner">
                <div class="sexp-bc-left">
                    <nav aria-label="Fil d'ariane">
                        <ul class="sexp-bc-nav">
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <i class="ri-home-4-line"></i>
                                    Accueil
                                </a>
                            </li>
                            <li>
                                <span class="sexp-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <a href="<?php echo esc_url(get_post_type_archive_link('expertises')); ?>">
                                    Nos expertises
                                </a>
                            </li>
                            <li>
                                <span class="sexp-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <span class="sexp-bc-current"><?php echo esc_html($post_title); ?></span>
                            </li>
                        </ul>
                    </nav>
                    <div class="sexp-bc-heading">
                        <div class="sexp-bc-accent-v"></div>
                        <h1 class="sexp-bc-title"><?php echo esc_html($post_title); ?></h1>
                    </div>
                </div>
                <div class="sexp-bc-right">
                    <span class="sexp-bc-badge">
                        <i class="ri-building-4-line"></i>
                        K-Dynastie BTP
                    </span>
                    <a href="<?php echo esc_url(get_post_type_archive_link('expertises')); ?>" class="sexp-bc-back">
                        <i class="ri-arrow-left-line"></i>
                        Retour aux expertises
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero -->
    <section class="sexp-hero">
        <div class="container">
            <div class="sexp-hero-inner">
                <div class="sexp-hero-icon">
                    <i class="<?php echo esc_attr($icon_class); ?>"></i>
                </div>
                <div class="sexp-hero-content">
                    <span class="sexp-hero-tag"><?php echo esc_html($tag_label); ?></span>
                    <h2 class="sexp-hero-title"><?php echo esc_html($post_title); ?></h2>
                    <div class="sexp-hero-accent">
                        <div class="sexp-hero-line"></div>
                        <div class="sexp-hero-dot"></div>
                        <div class="sexp-hero-line"></div>
                    </div>
                    <?php if (!empty($post_excerpt)) : ?>
                        <p class="sexp-hero-excerpt"><?php echo esc_html(wp_trim_words(wp_strip_all_tags($post_excerpt), 40, '…')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Corps principal -->
    <section class="sexp-body">
        <div class="container">
            <div class="sexp-layout">

                <!-- Contenu -->
                <main class="sexp-main">

                    <?php if ($featured_img) : ?>
                        <img
                            src="<?php echo esc_url($featured_img); ?>"
                            alt="<?php echo esc_attr($post_title); ?>"
                            class="sexp-featured-img"
                        >
                    <?php endif; ?>

                    <?php if (!empty($points_forts) && is_array($points_forts)) : ?>
                        <div class="sexp-points">
                            <p class="sexp-points-title">
                                <i class="ri-star-line"></i>
                                Points clés
                            </p>
                            <ul class="sexp-points-list">
                                <?php foreach ($points_forts as $point) : ?>
                                    <li>
                                        <i class="ri-checkbox-circle-line"></i>
                                        <?php echo esc_html($point['point']); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="sexp-content">
                        <?php the_content(); ?>
                    </div>

                </main>

                <!-- Sidebar -->
                <aside class="sexp-sidebar">

                    <!-- Méta infos -->
                    <div class="sexp-sidebar-card">
                        <p class="sexp-sidebar-card-title">
                            <i class="ri-information-line"></i>
                            Informations
                        </p>
                        <ul class="sexp-meta-list">
                            <li>
                                <i class="ri-price-tag-3-line"></i>
                                <span>Catégorie : <strong><?php echo esc_html($tag_label); ?></strong></span>
                            </li>
                            <li>
                                <i class="ri-calendar-line"></i>
                                <span>Mis à jour : <strong><?php echo esc_html($post_date); ?></strong></span>
                            </li>
                            <?php if ($duree) : ?>
                            <li>
                                <i class="ri-time-line"></i>
                                <span>Durée : <strong><?php echo esc_html($duree); ?></strong></span>
                            </li>
                            <?php endif; ?>
                            <?php if ($zone) : ?>
                            <li>
                                <i class="ri-map-pin-line"></i>
                                <span>Zone : <strong><?php echo esc_html($zone); ?></strong></span>
                            </li>
                            <?php endif; ?>
                            <?php if ($equipe) : ?>
                            <li>
                                <i class="ri-group-line"></i>
                                <span>Équipe : <strong><?php echo esc_html($equipe); ?></strong></span>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- CTA contact -->
                    <div class="sexp-cta-card">
                        <i class="ri-customer-service-2-line"></i>
                        <h4>Un projet en tête&nbsp;?</h4>
                        <p>Nos équipes sont disponibles pour étudier votre projet et vous proposer une solution adaptée.</p>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="sexp-cta-btn">
                            <i class="ri-mail-send-line"></i>
                            Nous contacter
                        </a>
                    </div>

                    <!-- Autres expertises -->
                    <?php if ($related_expertises->have_posts()) : ?>
                    <div class="sexp-sidebar-card">
                        <p class="sexp-sidebar-card-title">
                            <i class="ri-stack-line"></i>
                            Autres expertises
                        </p>
                        <ul class="sexp-related-list">
                            <?php while ($related_expertises->have_posts()) : $related_expertises->the_post(); ?>
                            <li>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                    <i class="ri-arrow-right-line"></i>
                                </a>
                            </li>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                </aside>

            </div>
        </div>
    </section>

    <!-- Navigation prev/next -->
    <div class="sexp-nav-bottom">
        <div class="container">
            <div class="sexp-nav-bottom-inner">
                <?php if ($prev_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="sexp-nav-btn">
                        <i class="ri-arrow-left-line"></i>
                        <?php echo esc_html(get_the_title($prev_post->ID)); ?>
                    </a>
                <?php else : ?>
                    <span></span>
                <?php endif; ?>

                <span class="sexp-nav-center">
                    <a href="<?php echo esc_url(get_post_type_archive_link('expertises')); ?>" style="color:#94a3b8; text-decoration:none; font-family:'Kumbh Sans',sans-serif; font-size:13px;">
                        ← Toutes les expertises
                    </a>
                </span>

                <?php if ($next_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="sexp-nav-btn">
                        <?php echo esc_html(get_the_title($next_post->ID)); ?>
                        <i class="ri-arrow-right-line"></i>
                    </a>
                <?php else : ?>
                    <span></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?php get_footer(); ?>