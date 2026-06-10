<?php
/**
 * Template Name: Nos expertises
 * Description: Affiche la liste des expertises (custom post type)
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

    .expertises-page {
        font-family: 'Kumbh Sans', sans-serif;
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .expertises-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB — serré
    ===================== */
    .exp-breadcrumb-area {
        background: #f8fafc;
        padding: 28px 0 26px;
        border-bottom: 1px solid #e2e8f0;
    }

    .exp-bc-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .exp-bc-left {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .exp-bc-nav {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
    }

    .exp-bc-nav li {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .exp-bc-nav a {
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

    .exp-bc-nav a:hover { color: #c87a0a; }
    .exp-bc-nav a i { font-size: 13px; }

    .exp-bc-sep {
        color: #94a3b8;
        display: flex;
        align-items: center;
    }

    .exp-bc-sep i { font-size: 13px; }

    .exp-bc-current {
        font-size: 12px;
        font-weight: 600;
        color: #c87a0a;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .exp-bc-heading {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .exp-bc-accent-v {
        width: 3px;
        height: 28px;
        background: #c87a0a;
        border-radius: 2px;
        flex-shrink: 0;
    }

    .exp-bc-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0d3b6e;
        line-height: 1.15;
        font-family: 'Kumbh Sans', sans-serif;
        letter-spacing: -0.01em;
    }

    .exp-bc-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
    }

    .exp-bc-badge {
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

    .exp-bc-badge i {
        font-size: 13px;
        color: #c87a0a;
    }

    .exp-bc-desc {
        font-size: 12.5px;
        font-weight: 400;
        color: #94a3b8;
        max-width: 400px;
        text-align: right;
        line-height: 1.5;
        font-family: 'Kumbh Sans', sans-serif;
    }

    /* =====================
       SECTION EXPERTISES
    ===================== */
    .exp-section {
        padding: 60px 0 72px;
        background: #ffffff;
    }

    .exp-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 28px;
    }

    /* =====================
       CARDS
    ===================== */
    .expertise-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        padding: 32px 26px 26px;
        position: relative;
        overflow: hidden;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        font-family: 'Kumbh Sans', sans-serif;
        display: flex;
        flex-direction: column;
    }

    .expertise-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: #c87a0a;
        transform: scaleX(0);
        transform-origin: left center;
        transition: transform 0.3s ease;
    }

    .expertise-card:hover {
        transform: translateY(-6px);
        border-color: #cbd5e1;
        box-shadow: 0 16px 36px rgba(13, 59, 110, 0.08);
    }

    .expertise-card:hover::before { transform: scaleX(1); }

    .expertise-card-tag {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        background: rgba(200, 122, 10, 0.1);
        color: #a86208;
        padding: 3px 10px;
        border-radius: 50px;
        margin-bottom: 14px;
        align-self: flex-start;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .expertise-icon {
        width: 50px;
        height: 50px;
        background: #f0f5fb;
        border: 1px solid #dde8f4;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        transition: background 0.25s ease, border-color 0.25s ease;
        flex-shrink: 0;
    }

    .expertise-icon i {
        font-size: 22px;
        color: #0d3b6e;
        transition: color 0.25s ease;
    }

    .expertise-card:hover .expertise-icon {
        background: #0d3b6e;
        border-color: #0d3b6e;
    }

    .expertise-card:hover .expertise-icon i { color: #ffffff; }

    .expertise-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 10px;
        line-height: 1.3;
        font-family: 'Kumbh Sans', sans-serif;
    }

    .expertise-sep {
        width: 28px;
        height: 2px;
        background: #c87a0a;
        border-radius: 2px;
        margin-bottom: 12px;
    }

    .expertise-desc {
        font-size: 13.5px;
        font-weight: 400;
        color: #64748b;
        line-height: 1.65;
        margin-bottom: 20px;
        font-family: 'Kumbh Sans', sans-serif;
        text-align: justify;
        flex: 1;
    }

    .expertise-btn {
        margin-top: auto;
    }

    .expertise-btn a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #0d3b6e;
        text-decoration: none;
        font-family: 'Kumbh Sans', sans-serif;
        transition: color 0.2s;
    }

    .expertise-btn a i {
        font-size: 15px;
        transition: transform 0.2s;
    }

    .expertise-card:hover .expertise-btn a { color: #c87a0a; }
    .expertise-card:hover .expertise-btn a i { transform: translateX(4px); }

    /* Etat vide */
    .exp-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
        font-size: 15px;
        font-family: 'Kumbh Sans', sans-serif;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }

    .exp-empty i {
        font-size: 48px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 16px;
    }

    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 768px) {
        .exp-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }

        .exp-bc-right {
            align-items: flex-start;
        }

        .exp-bc-desc {
            text-align: left;
            max-width: 100%;
        }

        .exp-bc-title {
            font-size: 1.35rem;
        }

        .exp-grid {
            grid-template-columns: 1fr;
        }

        .exp-section {
            padding: 40px 0 52px;
        }
    }
</style>

<div class="expertises-page">

    <!-- Breadcrumb -->
    <section class="exp-breadcrumb-area">
        <div class="container">
            <div class="exp-bc-inner">

                <div class="exp-bc-left">
                    <nav aria-label="Fil d'ariane">
                        <ul class="exp-bc-nav">
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <i class="ri-home-4-line"></i>
                                    Accueil
                                </a>
                            </li>
                            <li>
                                <span class="exp-bc-sep"><i class="ri-arrow-right-s-line"></i></span>
                                <span class="exp-bc-current">Nos expertises</span>
                            </li>
                        </ul>
                    </nav>
                    <div class="exp-bc-heading">
                        <div class="exp-bc-accent-v"></div>
                        <h1 class="exp-bc-title">Nos expertises</h1>
                    </div>
                </div>

                <div class="exp-bc-right">
                    <span class="exp-bc-badge">
                        <i class="ri-building-4-line"></i>
                        K-Dynastie BTP
                    </span>
                    <p class="exp-bc-desc">Des compétences techniques pointues pour tous vos besoins en construction et génie civil.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Grille des expertises -->
    <section class="exp-section">
        <div class="container">
            <div class="exp-grid">
                <?php
                $icons = [
                    'ri-road-map-line',
                    'ri-roadster-line',
                    'ri-building-line',
                    'ri-water-flash-line',
                    'ri-home-4-line',
                    'ri-file-copy-line',
                    'ri-hard-drive-line',
                    'ri-tools-line',
                    'ri-pencil-ruler-line',
                    'ri-bar-chart-2-line',
                    'ri-group-line',
                    'ri-shield-check-line'
                ];

                $expertises = new WP_Query([
                    'post_type'      => 'expertises',
                    'posts_per_page' => -1,
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC'
                ]);

                if ($expertises->have_posts()) :
                    $index = 0;
                    while ($expertises->have_posts()) : $expertises->the_post();
                        $icon = $icons[$index % count($icons)];
                        $index++;

                        $resume = get_the_excerpt();
                        if (empty($resume)) {
                            $resume = get_the_content();
                        }
                        // Limité à 100 mots, texte justifié via CSS
                        $resume = wp_trim_words(wp_strip_all_tags($resume), 15, '…');

                        $terms = get_the_terms(get_the_ID(), 'expertise_category');
                        $tag_label = (!empty($terms) && !is_wp_error($terms)) ? esc_html($terms[0]->name) : 'Expertise';
                ?>
                        <div class="expertise-card">
                            <span class="expertise-card-tag"><?php echo $tag_label; ?></span>
                            <div class="expertise-icon">
                                <i class="<?php echo esc_attr($icon); ?>"></i>
                            </div>
                            <h3 class="expertise-title"><?php the_title(); ?></h3>
                            <div class="expertise-sep"></div>
                            <p class="expertise-desc"><?php echo esc_html($resume); ?></p>
                            <div class="expertise-btn">
                                <a href="<?php the_permalink(); ?>">
                                    En savoir plus
                                    <i class="ri-arrow-right-line"></i>
                                </a>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <div class="exp-empty">
                        <i class="ri-inbox-line"></i>
                        <p>Aucune expertise disponible pour le moment.<br>Veuillez créer des articles dans le type <strong>Expertises</strong>.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>