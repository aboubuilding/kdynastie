<?php
/**
 * Template Name: Infos utiles
 * Description: Affiche la liste des articles d'infos utiles (custom post type)
 *
 * Placement : page-infos-utiles.php ou archive-infos_utiles.php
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
    /* Restauration des icônes RemixIcon */
    [class^="ri-"], [class*=" ri-"] {
        font-family: 'remixicon' !important;
    }

    *, *::before, *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .infos-page {
        background: #ffffff;
        color: #1e293b;
        line-height: 1.6;
    }

    .infos-page .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* =====================
       BREADCRUMB — compact (identique aux projets)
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
        gap: 6px;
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

    .info-bc-desc {
        font-size: 12.5px;
        font-weight: 400;
        color: #94a3b8;
        max-width: 400px;
        text-align: right;
        line-height: 1.5;
    }

    /* =====================
       SECTION INFOS
    ===================== */
    .info-section {
        padding: 60px 0 72px;
        background: #ffffff;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 30px;
    }

    /* Cartes (design de la maquette statique) */
    .info-card {
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: 0.3s;
        border: 1px solid #e8edf3;
        display: flex;
        flex-direction: column;
    }

    .info-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 35px rgba(13, 59, 110, 0.12);
        border-color: #cbd5e1;
    }

    .info-thumb {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: #f1f5f9;
    }

    .info-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.5s;
    }

    .info-card:hover .info-thumb img {
        transform: scale(1.05);
    }

    .info-meta {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(4px);
        border-radius: 30px;
        padding: 5px 15px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .info-meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
        color: white;
        font-size: 0.75rem;
    }

    .info-meta-item i {
        color: #c87a0a;
    }

    .info-meta-item a {
        color: white;
        text-decoration: none;
    }

    .info-content {
        padding: 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .info-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .info-title a {
        color: #0d3b6e;
        text-decoration: none;
        transition: 0.2s;
    }

    .info-title a:hover {
        color: #c87a0a;
    }

    .info-line {
        width: 50px;
        height: 3px;
        background: #c87a0a;
        display: block;
        margin: 15px 0;
    }

    .info-desc {
        color: #5b6e8c;
        margin-bottom: 20px;
        font-size: 0.95rem;
        line-height: 1.65;
    }

    .info-btn a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        color: #0d3b6e;
        font-weight: 600;
        text-decoration: none;
        padding: 8px 0;
        transition: 0.2s;
    }

    .info-btn a:hover {
        color: #c87a0a;
        gap: 12px;
    }

    /* Pagination */
    .info-pagination {
        margin-top: 50px;
        text-align: center;
    }

    .info-pagination ul {
        display: flex;
        justify-content: center;
        gap: 8px;
        list-style: none;
    }

    .info-pagination a, .info-pagination span {
        display: inline-block;
        padding: 8px 16px;
        background: #f1f5f9;
        color: #0d3b6e;
        text-decoration: none;
        border-radius: 40px;
        font-weight: 600;
        transition: 0.2s;
        font-size: 14px;
    }

    .info-pagination a:hover,
    .info-pagination .current {
        background: #0d3b6e;
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .info-bc-inner {
            flex-direction: column;
            align-items: flex-start;
        }

        .info-bc-right {
            align-items: flex-start;
        }

        .info-bc-desc {
            text-align: left;
            max-width: 100%;
        }

        .info-bc-title {
            font-size: 1.35rem;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .info-meta {
            position: relative;
            bottom: auto;
            left: auto;
            background: #f1f5f9;
            margin: 0 15px 15px;
            padding: 8px 15px;
            justify-content: space-between;
        }

        .info-meta-item {
            color: #5b6e8c;
        }
    }
</style>

<div class="infos-page">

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
                                <span class="info-bc-current">Infos utiles</span>
                            </li>
                        </ul>
                    </nav>
                    <div class="info-bc-heading">
                        <div class="info-bc-accent-v"></div>
                        <h1 class="info-bc-title">Infos utiles</h1>
                    </div>
                </div>
                <div class="info-bc-right">
                    <span class="info-bc-badge">
                        <i class="ri-building-4-line"></i>
                        K-Dynastie BTP
                    </span>
                    <p class="info-bc-desc">Retrouvez nos conseils, guides et actualités pour réussir vos projets de construction et de génie civil.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Grille des infos utiles -->
    <section class="info-section">
        <div class="container">
            <div class="info-grid">
                <?php
                // Query pour les articles du CPT 'infos_utiles'
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $infos_query = new WP_Query([
                    'post_type'      => 'infos_utiles',
                    'posts_per_page' => 6,      // Nombre d'articles par page
                    'paged'          => $paged,
                    'orderby'        => 'date',
                    'order'          => 'DESC'
                ]);

                if ($infos_query->have_posts()) :
                    while ($infos_query->have_posts()) : $infos_query->the_post();
                        // Récupération des métas
                        $author_name = get_the_author();
                        $categories = get_the_terms(get_the_ID(), 'infos_categorie'); // taxonomie facultative
                        $cat_name = (!empty($categories) && !is_wp_error($categories)) ? $categories[0]->name : 'Conseil';
                        $post_date = get_the_date('d F Y');
                ?>
                        <div class="info-card">
                            <div class="info-thumb">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php the_post_thumbnail_url('medium_large'); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-blog.jpg" alt="Image par défaut">
                                <?php endif; ?>
                                <div class="info-meta">
                                    <div class="info-meta-item"><i class="ri-user-line"></i> <?php echo esc_html($author_name); ?></div>
                                    <div class="info-meta-item"><i class="ri-price-tag-3-line"></i> <?php echo esc_html($cat_name); ?></div>
                                    <div class="info-meta-item"><i class="ri-calendar-line"></i> <?php echo esc_html($post_date); ?></div>
                                </div>
                            </div>
                            <div class="info-content">
                                <h3 class="info-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="info-line"></div>
                                <p class="info-desc"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20, '…')); ?></p>
                                <div class="info-btn">
                                    <a href="<?php the_permalink(); ?>">Lire la suite <i class="ri-arrow-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="info-card" style="grid-column:1/-1; text-align:center; padding:40px;">
                        <p>Aucune information utile disponible pour le moment. Veuillez créer des articles dans le type <strong>Infos utiles</strong>.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($infos_query->max_num_pages > 1) : ?>
            <div class="info-pagination">
                <?php
                echo paginate_links([
                    'total'     => $infos_query->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => '<i class="ri-arrow-left-line"></i>',
                    'next_text' => '<i class="ri-arrow-right-line"></i>',
                    'type'      => 'list',
                ]);
                ?>
            </div>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>

</div>

<?php get_footer(); ?>