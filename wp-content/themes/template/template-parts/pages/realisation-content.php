<?php
/**
 * Template Name: Nos réalisations
 * Description: Affiche la liste des réalisations (custom post type)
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

    .realisations-page {
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .realisations-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB — compact (identique aux expertises)
    ===================== */
    .real-breadcrumb-area {
        background: #f8fafc;
        padding: 28px 0 26px;
        border-bottom: 1px solid #e2e8f0;
    }

    .real-bc-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .real-bc-left {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .real-bc-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
    }

    .real-bc-nav li {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .real-bc-nav a {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .real-bc-nav a:hover { color: #c87a0a; }
    .real-bc-nav a i { font-size: 13px; }

    .real-bc-sep {
        color: #94a3b8;
        display: flex;
        align-items: center;
    }
    .real-bc-sep i { font-size: 13px; }

    .real-bc-current {
        font-size: 12px;
        font-weight: 600;
        color: #c87a0a;
        max-width: 280px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .real-bc-heading {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .real-bc-accent-v {
        width: 3px;
        height: 28px;
        background: #c87a0a;
        border-radius: 2px;
        flex-shrink: 0;
    }

    .real-bc-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0d3b6e;
        line-height: 1.15;
        letter-spacing: -0.01em;
    }

    .real-bc-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
    }

    .real-bc-badge {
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

    .real-bc-badge i {
        font-size: 13px;
        color: #c87a0a;
    }

    .real-bc-desc {
        font-size: 12.5px;
        font-weight: 400;
        color: #94a3b8;
        max-width: 400px;
        text-align: right;
        line-height: 1.5;
    }

    /* =====================
       SECTION RÉALISATIONS (grille)
    ===================== */
    .real-section {
        padding: 60px 0 72px;
        background: #ffffff;
    }

    .real-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 30px;
    }

    /* =====================
       CARTES RÉALISATION
    ===================== */
    .real-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        display: flex;
        flex-direction: column;
    }

    .real-card:hover {
        transform: translateY(-6px);
        border-color: #cbd5e1;
        box-shadow: 0 16px 36px rgba(13, 59, 110, 0.08);
    }

    .real-thumb {
        position: relative;
        height: 240px;
        overflow: hidden;
        background: #f1f5f9;
    }

    .real-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .real-card:hover .real-thumb img {
        transform: scale(1.03);
    }

    .real-content {
        padding: 24px 22px 26px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .real-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .real-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }

    .real-title a:hover {
        color: #c87a0a;
    }

    .real-line {
        width: 50px;
        height: 3px;
        background: #c87a0a;
        display: block;
        margin: 12px 0 14px;
    }

    .real-desc {
        font-size: 14px;
        font-weight: 400;
        color: #64748b;
        line-height: 1.65;
        margin-bottom: 20px;
        text-align: justify;
    }

    .real-btn {
        margin-top: auto;
    }

    .real-btn a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .real-btn a i {
        font-size: 15px;
        transition: transform 0.2s;
    }

    .real-card:hover .real-btn a {
        color: #c87a0a;
    }

    .real-card:hover .real-btn a i {
        transform: translateX(4px);
    }

    /* Load more button */
    .real-load-more {
        text-align: center;
        margin-top: 50px;
    }

    .real-load-more-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #0d3b6e;
        color: #ffffff;
        padding: 10px 28px;
        border-radius: 40px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s, transform 0.2s;
        border: none;
        cursor: pointer;
    }

    .real-load-more-btn:hover {
        background: #c87a0a;
        transform: translateY(-2px);
    }

    /* État vide */
    .real-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
        font-size: 15px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }

    .real-empty i {
        font-size: 48px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 16px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .real-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }

        .real-bc-right {
            align-items: flex-start;
        }

        .real-bc-desc {
            text-align: left;
            max-width: 100%;
        }

        .real-bc-title {
            font-size: 1.35rem;
        }

        .real-grid {
            grid-template-columns: 1fr;
        }

        .real-section {
            padding: 40px 0 56px;
        }
    }
</style>

<?php
// Requête pour récupérer les réalisations (CPT 'realisations')
$realisations = new WP_Query([
    'post_type'      => 'realisations',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC'
]);
?>

<div class="realisations-page">

    <!-- Breadcrumb -->
    <section class="real-breadcrumb-area">
        <div class="container">
            <div class="real-bc-inner">
                <div class="real-bc-left">
                    <nav aria-label="Fil d'ariane">
                        <ul class="real-bc-nav">
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <i class="ri-home-4-line"></i>
                                    Accueil
                                </a>
                            </li>
                            <li>
                                <span class="real-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <span class="real-bc-current">Nos réalisations</span>
                            </li>
                        </ul>
                    </nav>
                    <div class="real-bc-heading">
                        <div class="real-bc-accent-v"></div>
                        <h1 class="real-bc-title">Nos réalisations</h1>
                    </div>
                </div>
                <div class="real-bc-right">
                    <span class="real-bc-badge">
                        <i class="ri-building-4-line"></i>
                        K-Dynastie BTP
                    </span>
                    <p class="real-bc-desc">Découvrez une sélection de nos projets phares en construction, génie civil et infrastructures.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Grille des réalisations -->
    <section class="real-section">
        <div class="container">
            <div class="real-grid">
                <?php if ($realisations->have_posts()) : ?>
                    <?php while ($realisations->have_posts()) : $realisations->the_post();
                        $excerpt = get_the_excerpt();
                        if (empty($excerpt)) {
                            $excerpt = get_the_content();
                        }
                        $excerpt = wp_trim_words(wp_strip_all_tags($excerpt), 18, '…');
                    ?>
                        <div class="real-card">
                            <div class="real-thumb">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php the_post_thumbnail_url('medium_large'); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-project.jpg" alt="Réalisation K DYSNATIE">
                                <?php endif; ?>
                            </div>
                            <div class="real-content">
                                <h3 class="real-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="real-line"></div>
                                <p class="real-desc"><?php echo esc_html($excerpt); ?></p>
                                <div class="real-btn">
                                    <a href="<?php the_permalink(); ?>">
                                        Voir le projet
                                        <i class="ri-arrow-right-line"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                <?php else : ?>
                    <div class="real-empty">
                        <i class="ri-inbox-line"></i>
                        <p>Aucune réalisation disponible pour le moment.<br>Veuillez créer des articles dans le type <strong>Réalisations</strong>.</p>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Bouton "Charger plus" (optionnel, si vous voulez une pagination AJAX, vous pouvez l'activer plus tard) -->
            <div class="real-load-more">
                <a href="#" class="real-load-more-btn">Charger plus de réalisations <i class="ri-arrow-down-line"></i></a>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>