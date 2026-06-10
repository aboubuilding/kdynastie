<?php
/**
 * Template Name: Projets en cours
 * Description: Affiche la liste des projets en cours (custom post type)
 */

get_header(); ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
    /* Police Kumbh Sans pour tous les éléments textuels */
    * {
        font-family: 'Kumbh Sans', sans-serif;
    }
    /* Restauration des icônes RemixIcon */
    [class^="ri-"], [class*=" ri-"] {
        font-family: 'remixicon' !important;
    }

    *, *::before, *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .projets-page {
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .projets-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB — compact
    ===================== */
    .proj-breadcrumb-area {
        background: #f8fafc;
        padding: 28px 0 26px;
        border-bottom: 1px solid #e2e8f0;
    }

    .proj-bc-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .proj-bc-left {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .proj-bc-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
    }

    .proj-bc-nav li {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .proj-bc-nav a {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .proj-bc-nav a:hover { color: #c87a0a; }
    .proj-bc-nav a i { font-size: 13px; }

    .proj-bc-sep {
        color: #94a3b8;
        display: flex;
        align-items: center;
    }
    .proj-bc-sep i { font-size: 13px; }

    .proj-bc-current {
        font-size: 12px;
        font-weight: 600;
        color: #c87a0a;
    }

    .proj-bc-heading {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .proj-bc-accent-v {
        width: 3px;
        height: 28px;
        background: #c87a0a;
        border-radius: 2px;
        flex-shrink: 0;
    }

    .proj-bc-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0d3b6e;
        line-height: 1.15;
        letter-spacing: -0.01em;
    }

    .proj-bc-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
    }

    .proj-bc-badge {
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

    .proj-bc-badge i {
        font-size: 13px;
        color: #c87a0a;
    }

    .proj-bc-desc {
        font-size: 12.5px;
        font-weight: 400;
        color: #94a3b8;
        max-width: 400px;
        text-align: right;
        line-height: 1.5;
         font-family: 'Kumbh Sans', sans-serif;
    }

    /* =====================
       SECTION PROJETS
    ===================== */
    .proj-section {
        padding: 60px 0 72px;
        background: #ffffff;
    }

    .proj-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 28px;
    }

    /* =====================
       CARTES PROJET
    ===================== */
    .projet-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        display: flex;
        flex-direction: column;
    }

    .projet-card:hover {
        transform: translateY(-6px);
        border-color: #cbd5e1;
        box-shadow: 0 16px 36px rgba(13, 59, 110, 0.08);
    }

    /* image */
    .projet-thumb {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: #f1f5f9;
    }

    .projet-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .projet-card:hover .projet-thumb img {
        transform: scale(1.03);
    }

    /* badge avancement sur l'image (affiché si champ existant) */
    .projet-badge {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(0,0,0,0.75);
        backdrop-filter: blur(6px);
        padding: 4px 12px;
        border-radius: 40px;
        font-size: 11px;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.3px;
        z-index: 2;
    }

    .projet-badge i {
        font-size: 12px;
        margin-right: 4px;
        color: #c87a0a;
    }

    /* contenu */
    .projet-content {
        padding: 20px 22px 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .projet-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .projet-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }

    .projet-title a:hover {
        color: #c87a0a;
    }

    .projet-sep {
        width: 28px;
        height: 2px;
        background: #c87a0a;
        border-radius: 2px;
        margin: 12px 0 10px;
    }

    .projet-desc {
        font-size: 13.5px;
        font-weight: 400;
        color: #64748b;
        line-height: 1.65;
        margin-bottom: 18px;
        text-align: justify;
        font-family: 'Kumbh Sans', sans-serif;
    }

    /* progress bar (affichée uniquement si champ avancement existe et >0) */
    .progress-wrapper {
        margin: 8px 0 16px;
    }

    .progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #0d3b6e;
        letter-spacing: 0.3px;
    }

    .progress-bar-bg {
        background: #e2e8f0;
        border-radius: 20px;
        height: 6px;
        overflow: hidden;
    }

    .progress-fill {
        background: #c87a0a;
        width: 0%;
        height: 100%;
        border-radius: 20px;
        transition: width 0.6s ease;
    }

    /* bouton */
    .projet-btn {
        margin-top: auto;
    }

    .projet-btn a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #0d3b6e;
        text-decoration: none;
        transition: color 0.2s;
    }

    .projet-btn a i {
        font-size: 15px;
        transition: transform 0.2s;
    }

    .projet-card:hover .projet-btn a {
        color: #c87a0a;
    }

    .projet-card:hover .projet-btn a i {
        transform: translateX(4px);
    }

    /* état vide */
    .proj-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
        font-size: 15px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }

    .proj-empty i {
        font-size: 48px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 16px;
    }

    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 768px) {
        .proj-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }

        .proj-bc-right {
            align-items: flex-start;
        }

        .proj-bc-desc {
            text-align: left;
            max-width: 100%;
            font-family: 'Kumbh Sans', sans-serif;
        }

        .proj-bc-title {
            font-size: 1.35rem;
        }

        .proj-grid {
            grid-template-columns: 1fr;
        }

        .proj-section {
            padding: 40px 0 52px;
        }
    }
</style>

<div class="projets-page">

    <!-- Breadcrumb -->
    <section class="proj-breadcrumb-area">
        <div class="container">
            <div class="proj-bc-inner">

                <div class="proj-bc-left">
                    <nav aria-label="Fil d'ariane">
                        <ul class="proj-bc-nav">
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <i class="ri-home-4-line"></i>
                                    Accueil
                                </a>
                            </li>
                            <li>
                                <span class="proj-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <span class="proj-bc-current">Projets en cours</span>
                            </li>
                        </ul>
                    </nav>
                    <div class="proj-bc-heading">
                        <div class="proj-bc-accent-v"></div>
                        <h1 class="proj-bc-title">Projets en cours</h1>
                    </div>
                </div>

                <div class="proj-bc-right">
                    <span class="proj-bc-badge">
                        <i class="ri-hard-hat-2-line"></i>
                        Chantiers K-Dynastie
                    </span>
                    <p class="proj-bc-desc">Découvrez les infrastructures que nous réalisons actuellement pour transformer le Togo et l’Afrique.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Grille des projets -->
    <section class="proj-section">
        <div class="container">
            <div class="proj-grid">
                <?php
                $projets = new WP_Query([
                    'post_type'      => 'projets',
                    'posts_per_page' => -1,
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC'
                ]);

                if ($projets->have_posts()) :
                    while ($projets->have_posts()) : $projets->the_post();
                        // Récupération du champ personnalisé 'avancement'
                        $progress = get_post_meta(get_the_ID(), 'avancement', true);
                        $progress = is_numeric($progress) ? (int)$progress : null;

                        // Résumé : extrait ou contenu tronqué
                        $excerpt = get_the_excerpt();
                        if (empty($excerpt)) {
                            $excerpt = get_the_content();
                        }
                        $excerpt = wp_trim_words(wp_strip_all_tags($excerpt), 20, '…');
                ?>
                        <div class="projet-card">
                            <div class="projet-thumb">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php the_post_thumbnail_url('medium_large'); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-project.jpg" alt="Projet K DYSNATIE">
                                <?php endif; ?>
                                <?php if (!is_null($progress)) : ?>
                                <div class="projet-badge">
                                    <i class="ri-bar-chart-2-line"></i> Avancement : <?php echo $progress; ?>%
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="projet-content">
                                <h3 class="projet-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="projet-sep"></div>
                                <p class="projet-desc"><?php echo esc_html($excerpt); ?></p>
                                <?php if (!is_null($progress) && $progress > 0) : ?>
                                <div class="progress-wrapper">
                                    <div class="progress-label">
                                        <span>Avancement</span>
                                        <span><?php echo $progress; ?>%</span>
                                    </div>
                                    <div class="progress-bar-bg">
                                        <div class="progress-fill" style="width: <?php echo $progress; ?>%;"></div>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="projet-btn">
                                    <a href="<?php the_permalink(); ?>">
                                        Suivre le projet
                                        <i class="ri-arrow-right-line"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <div class="proj-empty">
                        <i class="ri-inbox-line"></i>
                        <p>Aucun projet en cours pour le moment.<br>Veuillez créer des articles dans le type <strong>Projets</strong>.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>