<?php
/**
 * Template Name: Parc des engins
 * Description: Affiche la liste des engins (custom post type)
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

    .engins-page {
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .engins-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB — compact (identique aux projets)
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
        gap: 6px;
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

    .engin-bc-desc {
        font-size: 12.5px;
        font-weight: 400;
        color: #94a3b8;
        max-width: 400px;
        text-align: right;
        line-height: 1.5;
    }

    /* =====================
       SECTION ENGINS
    ===================== */
    .engin-section {
        padding: 60px 0 72px;
        background: #ffffff;
    }

    .engin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 28px;
    }

    /* =====================
       CARTES ENGIN
    ===================== */
    .engin-card {
        background: #ffffff;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        display: flex;
        flex-direction: column;
    }

    .engin-card:hover {
        transform: translateY(-6px);
        border-color: #cbd5e1;
        box-shadow: 0 16px 36px rgba(13, 59, 110, 0.08);
    }

    .engin-thumb {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: #f1f5f9;
    }

    .engin-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .engin-card:hover .engin-thumb img {
        transform: scale(1.03);
    }

    .engin-content {
        padding: 20px 22px 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .engin-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #0d3b6e;
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .engin-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }

    .engin-title a:hover {
        color: #c87a0a;
    }

    .engin-line {
        width: 28px;
        height: 2px;
        background: #c87a0a;
        border-radius: 2px;
        margin: 12px 0 10px;
    }

    .engin-desc {
        font-size: 13.5px;
        font-weight: 400;
        color: #64748b;
        line-height: 1.65;
        margin-bottom: 18px;
        text-align: justify;
    }

    .engin-specs {
        list-style: none;
        margin: 0 0 20px 0;
        padding: 0;
    }

    .engin-specs li {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 500;
        color: #475569;
        margin-bottom: 8px;
    }

    .engin-specs li i {
        font-size: 14px;
        color: #c87a0a;
        width: 18px;
    }

    .engin-actions {
        display: flex;
        gap: 12px;
        margin-top: auto;
        flex-wrap: wrap;
    }

    .engin-btn {
        flex: 1;
    }

    .engin-btn a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #0d3b6e;
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 8px;
        background: #f1f5f9;
        transition: all 0.2s;
        width: 100%;
    }

    .engin-btn a i {
        font-size: 15px;
        transition: transform 0.2s;
    }

    .engin-btn a:hover {
        background: #0d3b6e;
        color: #ffffff;
    }

    .engin-btn a:hover i {
        transform: translateX(4px);
        color: #ffffff;
    }

    .engin-btn-primary a {
        background: #0d3b6e;
        color: #ffffff;
    }

    .engin-btn-primary a:hover {
        background: #c87a0a;
    }

    /* État vide */
    .engin-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
        font-size: 15px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }

    .engin-empty i {
        font-size: 48px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 16px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .engin-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }

        .engin-bc-right {
            align-items: flex-start;
        }

        .engin-bc-desc {
            text-align: left;
            max-width: 100%;
        }

        .engin-bc-title {
            font-size: 1.35rem;
        }

        .engin-grid {
            grid-template-columns: 1fr;
        }

        .engin-section {
            padding: 40px 0 56px;
        }

        .engin-actions {
            flex-direction: column;
        }
    }
</style>

<div class="engins-page">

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
                                <span class="engin-bc-current">Parc des engins</span>
                            </li>
                        </ul>
                    </nav>
                    <div class="engin-bc-heading">
                        <div class="engin-bc-accent-v"></div>
                        <h1 class="engin-bc-title">Parc des engins</h1>
                    </div>
                </div>
                <div class="engin-bc-right">
                    <span class="engin-bc-badge">
                        <i class="ri-hard-hat-2-line"></i>
                        K-Dynastie BTP
                    </span>
                    <p class="engin-bc-desc">Une flotte moderne et performante pour mener à bien tous vos chantiers, dans les délais et en toute sécurité.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Grille des engins -->
    <section class="engin-section">
        <div class="container">
            <div class="engin-grid">
                <?php
                $engins = new WP_Query([
                    'post_type'      => 'engins',
                    'posts_per_page' => -1,
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC'
                ]);

                if ($engins->have_posts()) :
                    while ($engins->have_posts()) : $engins->the_post();
                        // Récupération des caractéristiques (champs personnalisés)
                        $poids   = get_post_meta(get_the_ID(), 'engin_poids', true);
                        $godet   = get_post_meta(get_the_ID(), 'engin_godet', true);
                        $moteur  = get_post_meta(get_the_ID(), 'engin_moteur', true);
                        $lame    = get_post_meta(get_the_ID(), 'engin_lame', true);
                        $volume  = get_post_meta(get_the_ID(), 'engin_volume', true);
                        $largeur = get_post_meta(get_the_ID(), 'engin_largeur', true);
                        $charge_utile = get_post_meta(get_the_ID(), 'engin_charge_utile', true);

                        // Description courte (extrait)
                        $excerpt = get_the_excerpt();
                        if (empty($excerpt)) {
                            $excerpt = get_the_content();
                        }
                        $excerpt = wp_trim_words(wp_strip_all_tags($excerpt), 15, '…');
                ?>
                        <div class="engin-card">
                            <div class="engin-thumb">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php the_post_thumbnail_url('medium_large'); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-engin.jpg" alt="Engin K DYSNATIE">
                                <?php endif; ?>
                            </div>
                            <div class="engin-content">
                                <h3 class="engin-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="engin-line"></div>
                                <p class="engin-desc"><?php echo esc_html($excerpt); ?></p>
                                <ul class="engin-specs">
                                    <?php if (!empty($poids)) : ?>
                                    <li><i class="ri-dashboard-line"></i> Poids : <?php echo esc_html($poids); ?></li>
                                    <?php endif; ?>
                                    <?php if (!empty($godet)) : ?>
                                    <li><i class="ri-tools-line"></i> Godet : <?php echo esc_html($godet); ?></li>
                                    <?php endif; ?>
                                    <?php if (!empty($moteur)) : ?>
                                    <li><i class="ri-flashlight-line"></i> Moteur : <?php echo esc_html($moteur); ?></li>
                                    <?php endif; ?>
                                    <?php if (!empty($lame)) : ?>
                                    <li><i class="ri-tools-line"></i> Lame : <?php echo esc_html($lame); ?></li>
                                    <?php endif; ?>
                                    <?php if (!empty($volume)) : ?>
                                    <li><i class="ri-dashboard-line"></i> Volume : <?php echo esc_html($volume); ?></li>
                                    <?php endif; ?>
                                    <?php if (!empty($largeur)) : ?>
                                    <li><i class="ri-dashboard-line"></i> Largeur : <?php echo esc_html($largeur); ?></li>
                                    <?php endif; ?>
                                    <?php if (!empty($charge_utile)) : ?>
                                    <li><i class="ri-dashboard-line"></i> Charge utile : <?php echo esc_html($charge_utile); ?></li>
                                    <?php endif; ?>
                                </ul>

                                <!-- Deux boutons : Voir le détail et Demander un devis -->
                                <div class="engin-actions">
                                    <div class="engin-btn engin-btn-primary">
                                        <a href="<?php the_permalink(); ?>">
                                            Voir le détail
                                            <i class="ri-arrow-right-line"></i>
                                        </a>
                                    </div>
                                    <div class="engin-btn">
                                        <a href="<?php echo esc_url(home_url('/contact')); ?>">
                                            Demander un devis
                                            <i class="ri-customer-service-line"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <div class="engin-empty">
                        <i class="ri-inbox-line"></i>
                        <p>Aucun engin pour le moment.<br>Veuillez créer des articles dans le type <strong>Engins</strong>.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>