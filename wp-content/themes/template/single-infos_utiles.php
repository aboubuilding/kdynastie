<?php
/**
 * Template Name: Single Infos utiles
 * Description: Page détail d'un article d'infos utiles (conseils, actualités)
 *
 * Placement : single-infos_utiles.php à la racine du thème
 */

get_header(); ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
    /* Force Kumbh Sans sur tous les textes */
    * {
        font-family: 'Kumbh Sans', sans-serif !important;
    }
    /* Restaure les icônes RemixIcon */
    [class^="ri-"], [class*=" ri-"] {
        font-family: 'remixicon' !important;
    }

    *, *::before, *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .single-info-page {
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .single-info-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB compact
    ===================== */
    .info-breadcrumb-area {
        background: #f8fafc;
        padding: 28px 0 26px;
        border-bottom: 1px solid #e2e8f0;
    }

    .info-bc-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .info-bc-left {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .info-bc-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
    }

    .info-bc-nav li {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .info-bc-nav a {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .info-bc-nav a:hover { color: #c87a0a; }
    .info-bc-nav a i { font-size: 13px; }

    .info-bc-sep {
        color: #94a3b8;
        display: flex;
        align-items: center;
    }
    .info-bc-sep i { font-size: 13px; }

    .info-bc-current {
        font-size: 12px;
        font-weight: 600;
        color: #c87a0a;
        max-width: 280px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .info-bc-heading {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-bc-accent-v {
        width: 3px;
        height: 28px;
        background: #c87a0a;
        border-radius: 2px;
        flex-shrink: 0;
    }

    .info-bc-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0d3b6e;
        line-height: 1.15;
        letter-spacing: -0.01em;
    }

    .info-bc-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }

    .info-bc-badge {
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

    .info-bc-badge i {
        font-size: 13px;
        color: #c87a0a;
    }

    .info-bc-back {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .info-bc-back:hover { color: #c87a0a; }
    .info-bc-back i { font-size: 14px; }

    /* =====================
       HERO DE L'ARTICLE
    ===================== */
    .info-hero {
        background: linear-gradient(135deg, #0d3b6e 0%, #1a5fa8 100%);
        padding: 64px 0 56px;
        position: relative;
        overflow: hidden;
    }

    .info-hero::after {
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

    .info-hero::before {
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

    .info-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        gap: 32px;
    }

    .info-hero-icon {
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

    .info-hero-icon i {
        font-size: 32px;
        color: #ffffff;
    }

    .info-hero-content {
        flex: 1;
    }

    .info-hero-tag {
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

    .info-hero-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
        margin-bottom: 16px;
        letter-spacing: -0.01em;
    }

    .info-hero-accent {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
    }

    .info-hero-line {
        width: 32px;
        height: 3px;
        background: #c87a0a;
        border-radius: 2px;
    }

    .info-hero-dot {
        width: 6px;
        height: 6px;
        background: #c87a0a;
        border-radius: 50%;
    }

    .info-hero-excerpt {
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
    .info-body {
        padding: 64px 0 80px;
    }

    .info-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 48px;
        align-items: flex-start;
    }

    .info-featured-img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 36px;
        display: block;
    }

    .info-content {
        font-family: 'Kumbh Sans', sans-serif;
    }

    .info-content h2 {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 14px;
        margin-top: 36px;
        line-height: 1.3;
    }
    .info-content h2:first-child { margin-top: 0; }
    .info-content h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 10px;
        margin-top: 24px;
    }
    .info-content p {
        font-size: 15px;
        color: #475569;
        line-height: 1.8;
        margin-bottom: 18px;
        text-align: justify;
    }
    .info-content ul, .info-content ol {
        padding-left: 20px;
        margin-bottom: 18px;
    }
    .info-content li {
        font-size: 15px;
        color: #475569;
        line-height: 1.75;
        margin-bottom: 6px;
    }
    .info-content ul li::marker { color: #c87a0a; }
    .info-content ol li::marker { color: #0d3b6e; font-weight: 600; }
    .info-content a {
        color: #1a5fa8;
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    .info-content blockquote {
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
    .info-content img {
        max-width: 100%;
        border-radius: 10px;
        margin: 16px 0;
    }

    /* Points forts (optionnel) */
    .info-points {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 28px 24px;
        margin: 32px 0;
    }
    .info-points-title {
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
    .info-points-title i { font-size: 16px; color: #c87a0a; }
    .info-points-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .info-points-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 14px;
        color: #475569;
        line-height: 1.55;
    }
    .info-points-list li i {
        font-size: 16px;
        color: #c87a0a;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* --- Sidebar --- */
    .info-sidebar {
        display: flex;
        flex-direction: column;
        gap: 24px;
        position: sticky;
        top: 24px;
    }
    .info-sidebar-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 24px 20px;
    }
    .info-sidebar-card-title {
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
    .info-sidebar-card-title i {
        font-size: 16px;
        color: #c87a0a;
    }
    .info-meta-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .info-meta-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #64748b;
    }
    .info-meta-list li i {
        font-size: 16px;
        color: #0d3b6e;
        flex-shrink: 0;
        width: 20px;
        text-align: center;
    }
    .info-meta-list li strong {
        font-weight: 600;
        color: #1e293b;
    }
    .info-cta-card {
        background: #0d3b6e;
        border-radius: 16px;
        padding: 24px 20px;
        text-align: center;
    }
    .info-cta-card i {
        font-size: 32px;
        color: rgba(255,255,255,0.5);
        margin-bottom: 12px;
        display: block;
    }
    .info-cta-card h4 {
        font-size: 15px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 8px;
    }
    .info-cta-card p {
        font-size: 13px;
        color: rgba(255,255,255,0.6);
        line-height: 1.55;
        margin-bottom: 18px;
    }
    .info-cta-btn {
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
    .info-cta-btn:hover {
        background: #a86208;
        transform: translateY(-1px);
    }
    .info-cta-btn i { font-size: 16px; }

    .info-related-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    .info-related-list li {
        border-bottom: 1px solid #f1f5f9;
    }
    .info-related-list li:last-child { border-bottom: none; }
    .info-related-list a {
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
    .info-related-list a:hover { color: #0d3b6e; }
    .info-related-list a i {
        font-size: 15px;
        color: #c87a0a;
        flex-shrink: 0;
        transition: transform 0.2s;
    }
    .info-related-list a:hover i { transform: translateX(3px); }

    /* Navigation bas de page */
    .info-nav-bottom {
        padding: 32px 0;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .info-nav-bottom-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .info-nav-btn {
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
    .info-nav-btn:hover {
        background: #0d3b6e;
        border-color: #0d3b6e;
        color: #ffffff;
    }
    .info-nav-btn i { font-size: 15px; }
    .info-nav-center {
        font-size: 13px;
        color: #94a3b8;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .info-layout {
            grid-template-columns: 1fr;
        }
        .info-sidebar {
            position: static;
        }
    }
    @media (max-width: 768px) {
        .info-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }
        .info-bc-right {
            align-items: flex-start;
        }
        .info-hero-inner {
            flex-direction: column;
            gap: 20px;
        }
        .info-hero-title {
            font-size: 1.7rem;
        }
        .info-featured-img {
            height: 240px;
        }
        .info-body {
            padding: 40px 0 56px;
        }
    }
</style>

<?php
// Données de l'article courant
$post_id      = get_the_ID();
$post_title   = get_the_title();
$post_content = get_the_content();
$post_excerpt = get_the_excerpt();
$post_date    = get_the_date('d F Y');
$post_author  = get_the_author();
$featured_img = get_the_post_thumbnail_url($post_id, 'large');

// Catégorie (taxonomie 'infos_categorie')
$terms     = get_the_terms($post_id, 'infos_categorie');
$tag_label = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Conseil';

// Icône par défaut pour le hero
$icon_class = 'ri-file-info-line';

// Temps de lecture estimé (optionnel, via champ personnalisé)
$reading_time = get_post_meta($post_id, 'reading_time', true);

// Articles connexes (même catégorie, excluant le courant)
$related_args = [
    'post_type'      => 'infos_utiles',
    'posts_per_page' => 5,
    'post__not_in'   => [$post_id],
    'orderby'        => 'date',
    'order'          => 'DESC',
];
if (!empty($terms) && !is_wp_error($terms)) {
    $related_args['tax_query'] = [[
        'taxonomy' => 'infos_categorie',
        'field'    => 'term_id',
        'terms'    => $terms[0]->term_id,
    ]];
}
$related_infos = new WP_Query($related_args);

// Navigation prev/next
$prev_post = get_previous_post(false, '', 'infos_categorie');
$next_post = get_next_post(false, '', 'infos_categorie');
?>

<div class="single-info-page">

    <!-- Breadcrumb -->
    <section class="info-breadcrumb-area">
        <div class="container">
            <div class="info-bc-inner">
                <div class="info-bc-left">
                    <nav aria-label="Fil d'ariane">
                        <ul class="info-bc-nav">
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <i class="ri-home-4-line"></i>
                                    Accueil
                                </a>
                            </li>
                            <li>
                                <span class="info-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <a href="<?php echo esc_url(get_post_type_archive_link('infos_utiles')); ?>">
                                    Infos utiles
                                </a>
                            </li>
                            <li>
                                <span class="info-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <span class="info-bc-current"><?php echo esc_html($post_title); ?></span>
                            </li>
                        </ul>
                    </nav>
                    <div class="info-bc-heading">
                        <div class="info-bc-accent-v"></div>
                        <h1 class="info-bc-title"><?php echo esc_html($post_title); ?></h1>
                    </div>
                </div>
                <div class="info-bc-right">
                    <span class="info-bc-badge">
                        <i class="ri-building-4-line"></i>
                        K-Dynastie BTP
                    </span>
                    <a href="<?php echo esc_url(get_post_type_archive_link('infos_utiles')); ?>" class="info-bc-back">
                        <i class="ri-arrow-left-line"></i>
                        Retour aux infos utiles
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero -->
    <section class="info-hero">
        <div class="container">
            <div class="info-hero-inner">
                <div class="info-hero-icon">
                    <i class="<?php echo esc_attr($icon_class); ?>"></i>
                </div>
                <div class="info-hero-content">
                    <span class="info-hero-tag"><?php echo esc_html($tag_label); ?></span>
                    <h2 class="info-hero-title"><?php echo esc_html($post_title); ?></h2>
                    <div class="info-hero-accent">
                        <div class="info-hero-line"></div>
                        <div class="info-hero-dot"></div>
                        <div class="info-hero-line"></div>
                    </div>
                    <?php if (!empty($post_excerpt)) : ?>
                        <p class="info-hero-excerpt"><?php echo esc_html(wp_trim_words(wp_strip_all_tags($post_excerpt), 40, '…')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Corps principal -->
    <section class="info-body">
        <div class="container">
            <div class="info-layout">

                <!-- Contenu principal -->
                <main class="info-main">
                    <?php if ($featured_img) : ?>
                        <img src="<?php echo esc_url($featured_img); ?>" alt="<?php echo esc_attr($post_title); ?>" class="info-featured-img">
                    <?php endif; ?>

                    <div class="info-content">
                        <?php the_content(); ?>
                    </div>
                </main>

                <!-- Sidebar -->
                <aside class="info-sidebar">
                    <div class="info-sidebar-card">
                        <p class="info-sidebar-card-title">
                            <i class="ri-information-line"></i>
                            Informations
                        </p>
                        <ul class="info-meta-list">
                            <li>
                                <i class="ri-price-tag-3-line"></i>
                                <span>Catégorie : <strong><?php echo esc_html($tag_label); ?></strong></span>
                            </li>
                            <li>
                                <i class="ri-user-line"></i>
                                <span>Auteur : <strong><?php echo esc_html($post_author); ?></strong></span>
                            </li>
                            <li>
                                <i class="ri-calendar-line"></i>
                                <span>Publié le : <strong><?php echo esc_html($post_date); ?></strong></span>
                            </li>
                            <?php if ($reading_time) : ?>
                            <li>
                                <i class="ri-time-line"></i>
                                <span>Temps de lecture : <strong><?php echo esc_html($reading_time); ?> min</strong></span>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="info-cta-card">
                        <i class="ri-customer-service-2-line"></i>
                        <h4>Des questions ?</h4>
                        <p>Contactez nos experts pour des conseils personnalisés.</p>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="info-cta-btn">
                            <i class="ri-mail-send-line"></i>
                            Nous contacter
                        </a>
                    </div>

                    <?php if ($related_infos->have_posts()) : ?>
                    <div class="info-sidebar-card">
                        <p class="info-sidebar-card-title">
                            <i class="ri-stack-line"></i>
                            Articles similaires
                        </p>
                        <ul class="info-related-list">
                            <?php while ($related_infos->have_posts()) : $related_infos->the_post(); ?>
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
    <div class="info-nav-bottom">
        <div class="container">
            <div class="info-nav-bottom-inner">
                <?php if ($prev_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="info-nav-btn">
                        <i class="ri-arrow-left-line"></i>
                        <?php echo esc_html(get_the_title($prev_post->ID)); ?>
                    </a>
                <?php else : ?>
                    <span></span>
                <?php endif; ?>

                <span class="info-nav-center">
                    <a href="<?php echo esc_url(get_post_type_archive_link('infos_utiles')); ?>" style="color:#94a3b8; text-decoration:none; font-size:13px;">
                        ← Tous les articles
                    </a>
                </span>

                <?php if ($next_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="info-nav-btn">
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