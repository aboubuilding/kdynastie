<?php
/**
 * Template Name: Single Engin
 * Description: Page détail d'un engin (custom post type)
 *
 * Placement : single-engins.php à la racine du thème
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

    .single-engin-page {
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .single-engin-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB compact
    ===================== */
    .engin-breadcrumb-area {
        background: #f8fafc;
        padding: 28px 0 26px;
        border-bottom: 1px solid #e2e8f0;
    }

    .engin-bc-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .engin-bc-left {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .engin-bc-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
    }

    .engin-bc-nav li {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .engin-bc-nav a {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .engin-bc-nav a:hover { color: #c87a0a; }
    .engin-bc-nav a i { font-size: 13px; }

    .engin-bc-sep {
        color: #94a3b8;
        display: flex;
        align-items: center;
    }
    .engin-bc-sep i { font-size: 13px; }

    .engin-bc-current {
        font-size: 12px;
        font-weight: 600;
        color: #c87a0a;
        max-width: 280px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .engin-bc-heading {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .engin-bc-accent-v {
        width: 3px;
        height: 28px;
        background: #c87a0a;
        border-radius: 2px;
        flex-shrink: 0;
    }

    .engin-bc-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0d3b6e;
        line-height: 1.15;
        letter-spacing: -0.01em;
    }

    .engin-bc-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }

    .engin-bc-badge {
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

    .engin-bc-badge i {
        font-size: 13px;
        color: #c87a0a;
    }

    .engin-bc-back {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .engin-bc-back:hover { color: #c87a0a; }
    .engin-bc-back i { font-size: 14px; }

    /* =====================
       HERO DE L'ENGIN
    ===================== */
    .engin-hero {
        background: linear-gradient(135deg, #0d3b6e 0%, #1a5fa8 100%);
        padding: 64px 0 56px;
        position: relative;
        overflow: hidden;
    }

    .engin-hero::after {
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

    .engin-hero::before {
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

    .engin-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        gap: 32px;
    }

    .engin-hero-icon {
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

    .engin-hero-icon i {
        font-size: 32px;
        color: #ffffff;
    }

    .engin-hero-content {
        flex: 1;
    }

    .engin-hero-tag {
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

    .engin-hero-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
        margin-bottom: 16px;
        letter-spacing: -0.01em;
    }

    .engin-hero-accent {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
    }

    .engin-hero-line {
        width: 32px;
        height: 3px;
        background: #c87a0a;
        border-radius: 2px;
    }

    .engin-hero-dot {
        width: 6px;
        height: 6px;
        background: #c87a0a;
        border-radius: 50%;
    }

    .engin-hero-excerpt {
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
    .engin-body {
        padding: 64px 0 80px;
    }

    .engin-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 48px;
        align-items: flex-start;
    }

    .engin-featured-img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 36px;
        display: block;
    }

    .engin-content {
        font-family: 'Kumbh Sans', sans-serif;
    }

    .engin-content h2 {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 14px;
        margin-top: 36px;
        line-height: 1.3;
    }
    .engin-content h2:first-child { margin-top: 0; }
    .engin-content h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 10px;
        margin-top: 24px;
    }
    .engin-content p {
        font-size: 15px;
        color: #475569;
        line-height: 1.8;
        margin-bottom: 18px;
        text-align: justify;
    }
    .engin-content ul, .engin-content ol {
        padding-left: 20px;
        margin-bottom: 18px;
    }
    .engin-content li {
        font-size: 15px;
        color: #475569;
        line-height: 1.75;
        margin-bottom: 6px;
    }
    .engin-content ul li::marker { color: #c87a0a; }
    .engin-content ol li::marker { color: #0d3b6e; font-weight: 600; }
    .engin-content a {
        color: #1a5fa8;
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    .engin-content blockquote {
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
    .engin-content img {
        max-width: 100%;
        border-radius: 10px;
        margin: 16px 0;
    }

    /* --- Sidebar --- */
    .engin-sidebar {
        display: flex;
        flex-direction: column;
        gap: 24px;
        position: sticky;
        top: 24px;
    }
    .engin-sidebar-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 24px 20px;
    }
    .engin-sidebar-card-title {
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
    .engin-sidebar-card-title i {
        font-size: 16px;
        color: #c87a0a;
    }
    .engin-specs-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .engin-specs-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #64748b;
    }
    .engin-specs-list li i {
        font-size: 16px;
        color: #0d3b6e;
        flex-shrink: 0;
        width: 20px;
        text-align: center;
    }
    .engin-specs-list li strong {
        font-weight: 600;
        color: #1e293b;
    }
    .engin-cta-card {
        background: #0d3b6e;
        border-radius: 16px;
        padding: 24px 20px;
        text-align: center;
    }
    .engin-cta-card i {
        font-size: 32px;
        color: rgba(255,255,255,0.5);
        margin-bottom: 12px;
        display: block;
    }
    .engin-cta-card h4 {
        font-size: 15px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 8px;
    }
    .engin-cta-card p {
        font-size: 13px;
        color: rgba(255,255,255,0.6);
        line-height: 1.55;
        margin-bottom: 18px;
    }
    .engin-cta-btn {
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
    .engin-cta-btn:hover {
        background: #a86208;
        transform: translateY(-1px);
    }
    .engin-cta-btn i { font-size: 16px; }

    .engin-related-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    .engin-related-list li {
        border-bottom: 1px solid #f1f5f9;
    }
    .engin-related-list li:last-child { border-bottom: none; }
    .engin-related-list a {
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
    .engin-related-list a:hover { color: #0d3b6e; }
    .engin-related-list a i {
        font-size: 15px;
        color: #c87a0a;
        flex-shrink: 0;
        transition: transform 0.2s;
    }
    .engin-related-list a:hover i { transform: translateX(3px); }

    /* Navigation bas de page */
    .engin-nav-bottom {
        padding: 32px 0;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .engin-nav-bottom-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .engin-nav-btn {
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
    .engin-nav-btn:hover {
        background: #0d3b6e;
        border-color: #0d3b6e;
        color: #ffffff;
    }
    .engin-nav-btn i { font-size: 15px; }
    .engin-nav-center {
        font-size: 13px;
        color: #94a3b8;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .engin-layout {
            grid-template-columns: 1fr;
        }
        .engin-sidebar {
            position: static;
        }
    }
    @media (max-width: 768px) {
        .engin-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }
        .engin-bc-right {
            align-items: flex-start;
        }
        .engin-hero-inner {
            flex-direction: column;
            gap: 20px;
        }
        .engin-hero-title {
            font-size: 1.7rem;
        }
        .engin-featured-img {
            height: 240px;
        }
        .engin-body {
            padding: 40px 0 56px;
        }
    }
</style>

<?php
// Données de l'engin courant
$post_id      = get_the_ID();
$post_title   = get_the_title();
$post_content = get_the_content();
$post_excerpt = get_the_excerpt();
$post_date    = get_the_date('d/m/Y');
$featured_img = get_the_post_thumbnail_url($post_id, 'large');

// Catégorie (taxonomie optionnelle 'engin_categorie')
$terms     = get_the_terms($post_id, 'engin_categorie');
$tag_label = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Engin BTP';

// Icône par défaut pour le hero (engin)
$icon_class = 'ri-hard-hat-2-line';

// Caractéristiques techniques (champs personnalisés)
$poids   = get_post_meta($post_id, 'engin_poids', true);
$godet   = get_post_meta($post_id, 'engin_godet', true);
$moteur  = get_post_meta($post_id, 'engin_moteur', true);
$lame    = get_post_meta($post_id, 'engin_lame', true);
$volume  = get_post_meta($post_id, 'engin_volume', true);
$largeur = get_post_meta($post_id, 'engin_largeur', true);
$charge_utile = get_post_meta($post_id, 'engin_charge_utile', true);

// Autres engins (même catégorie, excluant le courant)
$related_args = [
    'post_type'      => 'engins',
    'posts_per_page' => 5,
    'post__not_in'   => [$post_id],
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
];
if (!empty($terms) && !is_wp_error($terms)) {
    $related_args['tax_query'] = [[
        'taxonomy' => 'engin_categorie',
        'field'    => 'term_id',
        'terms'    => $terms[0]->term_id,
    ]];
}
$related_engins = new WP_Query($related_args);

// Navigation prev/next
$prev_post = get_previous_post(false, '', 'engin_categorie');
$next_post = get_next_post(false, '', 'engin_categorie');
?>

<div class="single-engin-page">

    <!-- Breadcrumb -->
    <section class="engin-breadcrumb-area">
        <div class="container">
            <div class="engin-bc-inner">
                <div class="engin-bc-left">
                    <nav aria-label="Fil d'ariane">
                        <ul class="engin-bc-nav">
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <i class="ri-home-4-line"></i>
                                    Accueil
                                </a>
                            </li>
                            <li>
                                <span class="engin-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <a href="<?php echo esc_url(get_post_type_archive_link('engins')); ?>">
                                    Parc des engins
                                </a>
                            </li>
                            <li>
                                <span class="engin-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <span class="engin-bc-current"><?php echo esc_html($post_title); ?></span>
                            </li>
                        </ul>
                    </nav>
                    <div class="engin-bc-heading">
                        <div class="engin-bc-accent-v"></div>
                        <h1 class="engin-bc-title"><?php echo esc_html($post_title); ?></h1>
                    </div>
                </div>
                <div class="engin-bc-right">
                    <span class="engin-bc-badge">
                        <i class="ri-hard-hat-2-line"></i>
                        K-Dynastie BTP
                    </span>
                    <a href="<?php echo esc_url(get_post_type_archive_link('engins')); ?>" class="engin-bc-back">
                        <i class="ri-arrow-left-line"></i>
                        Retour au parc
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero -->
    <section class="engin-hero">
        <div class="container">
            <div class="engin-hero-inner">
                <div class="engin-hero-icon">
                    <i class="<?php echo esc_attr($icon_class); ?>"></i>
                </div>
                <div class="engin-hero-content">
                    <span class="engin-hero-tag"><?php echo esc_html($tag_label); ?></span>
                    <h2 class="engin-hero-title"><?php echo esc_html($post_title); ?></h2>
                    <div class="engin-hero-accent">
                        <div class="engin-hero-line"></div>
                        <div class="engin-hero-dot"></div>
                        <div class="engin-hero-line"></div>
                    </div>
                    <?php if (!empty($post_excerpt)) : ?>
                        <p class="engin-hero-excerpt"><?php echo esc_html(wp_trim_words(wp_strip_all_tags($post_excerpt), 40, '…')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Corps principal -->
    <section class="engin-body">
        <div class="container">
            <div class="engin-layout">

                <!-- Contenu principal -->
                <main class="engin-main">
                    <?php if ($featured_img) : ?>
                        <img src="<?php echo esc_url($featured_img); ?>" alt="<?php echo esc_attr($post_title); ?>" class="engin-featured-img">
                    <?php endif; ?>

                    <div class="engin-content">
                        <?php the_content(); ?>
                    </div>
                </main>

                <!-- Sidebar -->
                <aside class="engin-sidebar">

                    <!-- Fiche technique -->
                    <div class="engin-sidebar-card">
                        <p class="engin-sidebar-card-title">
                            <i class="ri-information-line"></i>
                            Fiche technique
                        </p>
                        <ul class="engin-specs-list">
                            <?php if (!empty($poids)) : ?>
                            <li><i class="ri-dashboard-line"></i> <span>Poids : <strong><?php echo esc_html($poids); ?></strong></span></li>
                            <?php endif; ?>
                            <?php if (!empty($godet)) : ?>
                            <li><i class="ri-tools-line"></i> <span>Godet : <strong><?php echo esc_html($godet); ?></strong></span></li>
                            <?php endif; ?>
                            <?php if (!empty($moteur)) : ?>
                            <li><i class="ri-flashlight-line"></i> <span>Moteur : <strong><?php echo esc_html($moteur); ?></strong></span></li>
                            <?php endif; ?>
                            <?php if (!empty($lame)) : ?>
                            <li><i class="ri-tools-line"></i> <span>Lame : <strong><?php echo esc_html($lame); ?></strong></span></li>
                            <?php endif; ?>
                            <?php if (!empty($volume)) : ?>
                            <li><i class="ri-dashboard-line"></i> <span>Volume : <strong><?php echo esc_html($volume); ?></strong></span></li>
                            <?php endif; ?>
                            <?php if (!empty($largeur)) : ?>
                            <li><i class="ri-dashboard-line"></i> <span>Largeur : <strong><?php echo esc_html($largeur); ?></strong></span></li>
                            <?php endif; ?>
                            <?php if (!empty($charge_utile)) : ?>
                            <li><i class="ri-dashboard-line"></i> <span>Charge utile : <strong><?php echo esc_html($charge_utile); ?></strong></span></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- CTA devis -->
                    <div class="engin-cta-card">
                        <i class="ri-customer-service-2-line"></i>
                        <h4>Vous avez besoin de cet engin ?</h4>
                        <p>Contactez-nous pour une location ou une prestation.</p>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="engin-cta-btn">
                            <i class="ri-mail-send-line"></i>
                            Demander un devis
                        </a>
                    </div>

                    <!-- Autres engins -->
                    <?php if ($related_engins->have_posts()) : ?>
                    <div class="engin-sidebar-card">
                        <p class="engin-sidebar-card-title">
                            <i class="ri-stack-line"></i>
                            Autres engins
                        </p>
                        <ul class="engin-related-list">
                            <?php while ($related_engins->have_posts()) : $related_engins->the_post(); ?>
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
    <div class="engin-nav-bottom">
        <div class="container">
            <div class="engin-nav-bottom-inner">
                <?php if ($prev_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="engin-nav-btn">
                        <i class="ri-arrow-left-line"></i>
                        <?php echo esc_html(get_the_title($prev_post->ID)); ?>
                    </a>
                <?php else : ?>
                    <span></span>
                <?php endif; ?>

                <span class="engin-nav-center">
                    <a href="<?php echo esc_url(get_post_type_archive_link('engins')); ?>" style="color:#94a3b8; text-decoration:none; font-size:13px;">
                        ← Tous les engins
                    </a>
                </span>

                <?php if ($next_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="engin-nav-btn">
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