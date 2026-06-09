<section class="conseil-mois section-space py-5" style="background-color: #f9f9f9;">
    <div class="container">
        <!-- Titre de la section -->
        <div class="sec-title text-center mb-5">
            <h2 class="sec-title__title" style="color:#004a99;">Conseils du Mois</h2>
            <p class="text-muted">Découvrez des conseils pratiques pour mieux vivre, apprendre et s’épanouir.</p>
        </div>

        <div class="row">
            <?php
            // Requête pour récupérer les 4 derniers articles de la catégorie "Conseil du mois"
            $args = array(
                    'post_type' => 'conseils',

                    'orderby' => 'date',
                    'order' => 'DESC'
            );
            $conseils_query = new WP_Query($args);

            if ($conseils_query->have_posts()) :
                while ($conseils_query->have_posts()) : $conseils_query->the_post();
                    $image = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'large') : get_template_directory_uri() . '/assets/images/conseil/default.jpg';
                    ?>
                    <div class="col-md-6 col-lg-6 mb-4">
                        <div class="conseil-card shadow-lg rounded-4 overflow-hidden h-100">
                            <!-- Image -->
                            <div class="conseil-card__image">
                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo esc_url($image); ?>" alt="<?php the_title_attribute(); ?>" class="img-fluid w-100">
                                </a>
                            </div>

                            <!-- Contenu -->
                            <div class="conseil-card__content p-4" style="background-color: white;">
                                <h3 class="fw-bold mb-3" style="color:#004a99;">
                                    <a href="<?php the_permalink(); ?>" style="color:#004a99; text-decoration:none;">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>
                                <p class="text-muted mb-3"><?php echo wp_trim_words(get_the_content(), 25, '...'); ?></p>
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary rounded-pill px-4 py-2" style="background-color:#004a99; border:none;">
                                    Lire le conseil complet
                                </a>
                            </div>
                        </div>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <div class="col-12 text-center text-muted">
                    <p>Aucun conseil du mois n’est disponible pour le moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
