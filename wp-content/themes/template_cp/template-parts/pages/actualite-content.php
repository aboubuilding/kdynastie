<section id="actualites" class="blog-page section-space" style="background-color:#f9f9f9; padding:80px 0;">
    <div class="container">

        <!-- ====== TITRE ====== -->
        <div class="sec-title text-center mb-5">
            <h2 class="sec-title__title" style="color:#004a99; font-weight:700; font-size:34px; margin-bottom:8px;">
                Nos Actualités
            </h2>
            <p class="text-muted" style="color:#6b7280; font-size:15px;">
                Découvrez les dernières nouvelles, projets et événements récents.
            </p>

            <br>
            <br>

        </div>

        <!-- ====== GRILLE ====== -->
        <div class="row gutter-y-30">
            <?php
            $actus = new WP_Query([
                    'post_type' => 'actualites',

                    'orderby' => 'date',
                    'order' => 'DESC'
            ]);

            if ($actus->have_posts()) :
                while ($actus->have_posts()) : $actus->the_post();
                    $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    if (!$image) {
                        $image = get_template_directory_uri() . '/assets/images/blog/default.jpg';
                    }
                    ?>
                    <div class="col-md-6 col-lg-4 mb-5">
                        <article class="blog-card text-center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms"
                                 style="position:relative; background:#fff; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,0.08); transition:all .3s; padding-top:100px;">

                            <!-- Image détachée -->
                            <div class="blog-card__image" style="position:absolute; top:-60px; left:50%; transform:translateX(-50%); width:85%; border-radius:12px; overflow:hidden; box-shadow:0 10px 25px rgba(0,0,0,0.12);">
                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo esc_url($image); ?>" alt="<?php the_title_attribute(); ?>"
                                         style="width:100%; height:220px; object-fit:cover; display:block;">
                                </a>
                                <!-- Date -->
                                <div class="blog-card__date"
                                     style="position:absolute; bottom:10px; right:10px; background-color:#004a99; color:#fff; border-radius:6px; padding:6px 10px; font-size:13px; font-weight:600;">
                                    <?php echo get_the_date('d M Y'); ?>
                                </div>
                            </div>

                            <!-- Contenu -->
                            <div class="blog-card__content" style="padding:90px 25px 30px;">
                                <h3 class="blog-card__title" style="font-size:18px; font-weight:700; margin-bottom:15px;">
                                    <a href="<?php the_permalink(); ?>" style="color:#004a99; text-decoration:none;">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <p style="color:#6b7280; font-size:14px; margin-bottom:20px;">
                                    <?php echo wp_trim_words(get_the_excerpt(), 18, '...'); ?>
                                </p>

                                <a href="<?php the_permalink(); ?>" class="btn-read"
                                   style="display:inline-block; color:#fff; background-color:#004a99; padding:8px 18px; border-radius:8px; font-size:14px; font-weight:600; text-decoration:none; transition:all .3s;">
                                    Lire la suite
                                </a>
                            </div>
                        </article>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p class="text-center" style="color:#6b7280;">Aucune actualité disponible pour le moment.</p>';
            endif;
            ?>
        </div><!-- /.row -->
    </div><!-- /.container -->
</section>
