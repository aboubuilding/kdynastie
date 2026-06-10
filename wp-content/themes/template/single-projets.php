<?php
/**
 * Template Name: Single Projet
 * Description: Page détail d'un projet en cours (single custom post type)
 *
 * Placement : single-projets.php à la racine du thème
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

    .single-projet-page {
        font-family: 'Kumbh Sans', sans-serif;
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .single-projet-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .single-projet-page .container-sm {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB — même style serré
    ===================== */
    .sp-breadcrumb-area {
        background: #f8fafc;
        padding: 28px 0 26px;
        border-bottom: 1px solid #e2e8f0;
    }

    .sp-bc-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .sp-bc-left {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sp-bc-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
    }

    .sp-bc-nav li {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .sp-bc-nav a {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .sp-bc-nav a:hover { color: #c87a0a; }
    .sp-bc-nav a i { font-size: 13px; }

    .sp-bc-sep {
        color: #94a3b8;
        display: flex;
        align-items: center;
    }
    .sp-bc-sep i { font-size: 13px; }

    .sp-bc-current {
        font-size: 12px;
        font-weight: 600;
        color: #c87a0a;
        max-width: 280px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sp-bc-heading {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sp-bc-accent-v {
        width: 3px;
        height: 28px;
        background: #c87a0a;
        border-radius: 2px;
        flex-shrink: 0;
    }

    .sp-bc-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0d3b6e;
        line-height: 1.15;
        letter-spacing: -0.01em;
    }

    .sp-bc-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }

    .sp-bc-badge {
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
    }

    .sp-bc-badge i {
        font-size: 13px;
        color: #c87a0a;
    }

    .sp-bc-back {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .sp-bc-back:hover { color: #c87a0a; }
    .sp-bc-back i { font-size: 14px; }

    /* =====================
       HERO DU PROJET
    ===================== */
    .sp-hero {
        background: linear-gradient(135deg, #0d3b6e 0%, #1a5fa8 100%);
        padding: 64px 0 56px;
        position: relative;
        overflow: hidden;
    }

    .sp-hero::after {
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

    .sp-hero::before {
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

    .sp-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        gap: 32px;
    }

    .sp-hero-icon {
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

    .sp-hero-icon i {
        font-size: 32px;
        color: #ffffff;
    }

    .sp-hero-content {
        flex: 1;
    }

    .sp-hero-tag {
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
        border: 1px solid rgba(200,122,10,0.3);
    }

    .sp-hero-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
        margin-bottom: 16px;
        letter-spacing: -0.01em;
    }

    .sp-hero-accent {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
    }

    .sp-hero-line {
        width: 32px;
        height: 3px;
        background: #c87a0a;
        border-radius: 2px;
    }

    .sp-hero-dot {
        width: 6px;
        height: 6px;
        background: #c87a0a;
        border-radius: 50%;
    }

    .sp-hero-excerpt {
        font-size: 15px;
        font-weight: 400;
        color: rgba(255,255,255,0.75);
        max-width: 620px;
        line-height: 1.7;
        text-align: justify;
    }

    /* =====================
       CONTENU PRINCIPAL
    ===================== */
    .sp-body {
        padding: 64px 0 80px;
    }

    .sp-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 48px;
        align-items: flex-start;
    }

    .sp-featured-img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 36px;
        display: block;
    }

    .sp-content {
        font-family: 'Kumbh Sans', sans-serif;
    }

    .sp-content h2 {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 14px;
        margin-top: 36px;
        line-height: 1.3;
    }
    .sp-content h2:first-child { margin-top: 0; }
    .sp-content h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 10px;
        margin-top: 24px;
    }
    .sp-content p {
        font-size: 15px;
        color: #475569;
        line-height: 1.8;
        margin-bottom: 18px;
        text-align: justify;
    }
    .sp-content ul, .sp-content ol {
        padding-left: 20px;
        margin-bottom: 18px;
    }
    .sp-content li {
        font-size: 15px;
        color: #475569;
        line-height: 1.75;
        margin-bottom: 6px;
    }
    .sp-content ul li::marker { color: #c87a0a; }
    .sp-content ol li::marker { color: #0d3b6e; font-weight: 600; }
    .sp-content a {
        color: #1a5fa8;
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    .sp-content blockquote {
        border-left: 3px solid #c87a0a;
        background: #fefaf3;
        padding: 16px 20px;
        margin: 24px 0;
        border-radius: 0 8px 8px 0;
        font-size: 15px;
        color: #64748b;
        font-style: italic;
        line-height: 1.7;
    }
    .sp-content img {
        max-width: 100%;
        border-radius: 10px;
        margin: 16px 0;
    }

    /* Points forts si utilisés */
    .sp-points {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 28px 24px;
        margin: 32px 0;
    }
    .sp-points-title {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #0d3b6e;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sp-points-title i { font-size: 16px; color: #c87a0a; }
    .sp-points-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .sp-points-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 14px;
        color: #475569;
        line-height: 1.55;
    }
    .sp-points-list li i {
        font-size: 16px;
        color: #c87a0a;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* Progress bar (pour le champ avancement) */
    .sp-progress {
        margin: 16px 0;
        background: #f1f5f9;
        border-radius: 12px;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
    }
    .sp-progress-header {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .sp-progress-bar-bg {
        background: #e2e8f0;
        border-radius: 20px;
        height: 8px;
        overflow: hidden;
    }
    .sp-progress-fill {
        background: #c87a0a;
        width: 0%;
        height: 100%;
        border-radius: 20px;
        transition: width 0.6s ease;
    }

    /* --- Sidebar --- */
    .sp-sidebar {
        display: flex;
        flex-direction: column;
        gap: 24px;
        position: sticky;
        top: 24px;
    }
    .sp-sidebar-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 24px 20px;
    }
    .sp-sidebar-card-title {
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
    }
    .sp-sidebar-card-title i {
        font-size: 16px;
        color: #c87a0a;
    }
    .sp-meta-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .sp-meta-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #64748b;
    }
    .sp-meta-list li i {
        font-size: 16px;
        color: #0d3b6e;
        flex-shrink: 0;
        width: 20px;
        text-align: center;
    }
    .sp-meta-list li strong {
        font-weight: 600;
        color: #1e293b;
    }
    .sp-cta-card {
        background: #0d3b6e;
        border-radius: 16px;
        padding: 24px 20px;
        text-align: center;
    }
    .sp-cta-card i {
        font-size: 32px;
        color: rgba(255,255,255,0.5);
        margin-bottom: 12px;
        display: block;
    }
    .sp-cta-card h4 {
        font-size: 15px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 8px;
    }
    .sp-cta-card p {
        font-size: 13px;
        color: rgba(255,255,255,0.6);
        line-height: 1.55;
        margin-bottom: 18px;
    }
    .sp-cta-btn {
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
        transition: background 0.2s, transform 0.15s;
    }
    .sp-cta-btn:hover {
        background: #a86208;
        transform: translateY(-1px);
    }
    .sp-cta-btn i { font-size: 16px; }

    .sp-related-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    .sp-related-list li {
        border-bottom: 1px solid #f1f5f9;
    }
    .sp-related-list li:last-child { border-bottom: none; }
    .sp-related-list a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px 0;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        transition: color 0.2s;
    }
    .sp-related-list a:hover { color: #0d3b6e; }
    .sp-related-list a i {
        font-size: 15px;
        color: #c87a0a;
        flex-shrink: 0;
        transition: transform 0.2s;
    }
    .sp-related-list a:hover i { transform: translateX(3px); }

    /* Navigation bas de page */
    .sp-nav-bottom {
        padding: 32px 0;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .sp-nav-bottom-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .sp-nav-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #0d3b6e;
        text-decoration: none;
        padding: 9px 18px;
        border: 1px solid #dde8f4;
        border-radius: 8px;
        background: #ffffff;
        transition: background 0.2s, border-color 0.2s, color 0.2s;
    }
    .sp-nav-btn:hover {
        background: #0d3b6e;
        border-color: #0d3b6e;
        color: #ffffff;
    }
    .sp-nav-btn i { font-size: 15px; }
    .sp-nav-center {
        font-size: 13px;
        color: #94a3b8;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .sp-layout {
            grid-template-columns: 1fr;
        }
        .sp-sidebar {
            position: static;
        }
    }
    @media (max-width: 768px) {
        .sp-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }
        .sp-bc-right {
            align-items: flex-start;
        }
        .sp-hero-inner {
            flex-direction: column;
            gap: 20px;
        }
        .sp-hero-title {
            font-size: 1.7rem;
        }
        .sp-featured-img {
            height: 240px;
        }
        .sp-body {
            padding: 40px 0 56px;
        }
    }
</style>

<?php
// Données du projet courant
$post_id      = get_the_ID();
$post_title   = get_the_title();
$post_content = get_the_content();
$post_excerpt = get_the_excerpt();
$post_date    = get_the_date('d/m/Y');
$featured_img = get_the_post_thumbnail_url($post_id, 'large');

// Récupération du champ personnalisé 'avancement' (entier)
$progress = get_post_meta($post_id, 'avancement', true);
$progress = is_numeric($progress) ? (int)$progress : null;

// Catégorie (optionnelle, via taxonomie 'projet_category')
$terms     = get_the_terms($post_id, 'projet_category');
$tag_label = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Projet en cours';

// Icône par défaut pour le hero
$icon_class = 'ri-hard-hat-2-line';

// Récupération d'un champ "date_fin" ou "localisation" si besoin
$date_fin   = get_post_meta($post_id, 'date_fin_previsionnelle', true);
$localisation = get_post_meta($post_id, 'localisation', true);
$maitre_ouvrage = get_post_meta($post_id, 'maitre_ouvrage', true);

// Autres projets (excluant le courant, même catégorie)
$related_args = [
    'post_type'      => 'projets',
    'posts_per_page' => 5,
    'post__not_in'   => [$post_id],
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
];
if (!empty($terms) && !is_wp_error($terms)) {
    $related_args['tax_query'] = [[
        'taxonomy' => 'projet_category',
        'field'    => 'term_id',
        'terms'    => $terms[0]->term_id,
    ]];
}
$related_projets = new WP_Query($related_args);

// Navigation prev/next
$prev_post = get_previous_post(false, '', 'projet_category');
$next_post = get_next_post(false, '', 'projet_category');
?>

<div class="single-projet-page">

    <!-- Breadcrumb -->
    <section class="sp-breadcrumb-area">
        <div class="container">
            <div class="sp-bc-inner">
                <div class="sp-bc-left">
                    <nav aria-label="Fil d'ariane">
                        <ul class="sp-bc-nav">
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <i class="ri-home-4-line"></i>
                                    Accueil
                                </a>
                            </li>
                            <li>
                                <span class="sp-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <a href="<?php echo esc_url(get_post_type_archive_link('projets')); ?>">
                                    Projets en cours
                                </a>
                            </li>
                            <li>
                                <span class="sp-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <span class="sp-bc-current"><?php echo esc_html($post_title); ?></span>
                            </li>
                        </ul>
                    </nav>
                    <div class="sp-bc-heading">
                        <div class="sp-bc-accent-v"></div>
                        <h1 class="sp-bc-title"><?php echo esc_html($post_title); ?></h1>
                    </div>
                </div>
                <div class="sp-bc-right">
                    <span class="sp-bc-badge">
                        <i class="ri-hard-hat-2-line"></i>
                        K-Dynastie BTP
                    </span>
                    <a href="<?php echo esc_url(get_post_type_archive_link('projets')); ?>" class="sp-bc-back">
                        <i class="ri-arrow-left-line"></i>
                        Retour aux projets
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero -->
    <section class="sp-hero">
        <div class="container">
            <div class="sp-hero-inner">
                <div class="sp-hero-icon">
                    <i class="<?php echo esc_attr($icon_class); ?>"></i>
                </div>
                <div class="sp-hero-content">
                    <span class="sp-hero-tag"><?php echo esc_html($tag_label); ?></span>
                    <h2 class="sp-hero-title"><?php echo esc_html($post_title); ?></h2>
                    <div class="sp-hero-accent">
                        <div class="sp-hero-line"></div>
                        <div class="sp-hero-dot"></div>
                        <div class="sp-hero-line"></div>
                    </div>
                    <?php if (!empty($post_excerpt)) : ?>
                        <p class="sp-hero-excerpt"><?php echo esc_html(wp_trim_words(wp_strip_all_tags($post_excerpt), 40, '…')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Corps principal -->
    <section class="sp-body">
        <div class="container">
            <div class="sp-layout">

                <!-- Contenu principal -->
                <main class="sp-main">
                    <?php if ($featured_img) : ?>
                        <img src="<?php echo esc_url($featured_img); ?>" alt="<?php echo esc_attr($post_title); ?>" class="sp-featured-img">
                    <?php endif; ?>

                    <!-- Affichage de la barre de progression si le champ avancement existe -->
                    <?php if (!is_null($progress) && $progress > 0) : ?>
                        <div class="sp-progress">
                            <div class="sp-progress-header">
                                <span><i class="ri-bar-chart-2-line"></i> Avancement du projet</span>
                                <span><?php echo $progress; ?>%</span>
                            </div>
                            <div class="sp-progress-bar-bg">
                                <div class="sp-progress-fill" style="width: <?php echo $progress; ?>%;"></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="sp-content">
                        <?php the_content(); ?>
                    </div>
                </main>

                <!-- Sidebar -->
                <aside class="sp-sidebar">
                    <div class="sp-sidebar-card">
                        <p class="sp-sidebar-card-title">
                            <i class="ri-information-line"></i>
                            Informations
                        </p>
                        <ul class="sp-meta-list">
                            <li>
                                <i class="ri-price-tag-3-line"></i>
                                <span>Catégorie : <strong><?php echo esc_html($tag_label); ?></strong></span>
                            </li>
                            <li>
                                <i class="ri-calendar-line"></i>
                                <span>Début : <strong><?php echo esc_html($post_date); ?></strong></span>
                            </li>
                            <?php if ($date_fin) : ?>
                            <li>
                                <i class="ri-calendar-check-line"></i>
                                <span>Fin prévue : <strong><?php echo esc_html($date_fin); ?></strong></span>
                            </li>
                            <?php endif; ?>
                            <?php if ($localisation) : ?>
                            <li>
                                <i class="ri-map-pin-line"></i>
                                <span>Localisation : <strong><?php echo esc_html($localisation); ?></strong></span>
                            </li>
                            <?php endif; ?>
                            <?php if ($maitre_ouvrage) : ?>
                            <li>
                                <i class="ri-government-line"></i>
                                <span>Maître d’ouvrage : <strong><?php echo esc_html($maitre_ouvrage); ?></strong></span>
                            </li>
                            <?php endif; ?>
                            <?php if (!is_null($progress)) : ?>
                            <li>
                                <i class="ri-bar-chart-2-line"></i>
                                <span>Avancement : <strong><?php echo $progress; ?>%</strong></span>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="sp-cta-card">
                        <i class="ri-customer-service-2-line"></i>
                        <h4>Vous avez un projet similaire ?</h4>
                        <p>Contactez-nous pour un devis ou plus d’informations.</p>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="sp-cta-btn">
                            <i class="ri-mail-send-line"></i>
                            Nous contacter
                        </a>
                    </div>

                    <?php if ($related_projets->have_posts()) : ?>
                    <div class="sp-sidebar-card">
                        <p class="sp-sidebar-card-title">
                            <i class="ri-stack-line"></i>
                            Autres projets
                        </p>
                        <ul class="sp-related-list">
                            <?php while ($related_projets->have_posts()) : $related_projets->the_post(); ?>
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
    <div class="sp-nav-bottom">
        <div class="container">
            <div class="sp-nav-bottom-inner">
                <?php if ($prev_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="sp-nav-btn">
                        <i class="ri-arrow-left-line"></i>
                        <?php echo esc_html(get_the_title($prev_post->ID)); ?>
                    </a>
                <?php else : ?>
                    <span></span>
                <?php endif; ?>

                <span class="sp-nav-center">
                    <a href="<?php echo esc_url(get_post_type_archive_link('projets')); ?>" style="color:#94a3b8; text-decoration:none; font-size:13px;">
                        ← Tous les projets
                    </a>
                </span>

                <?php if ($next_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="sp-nav-btn">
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