<section class="blog-page section-space">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-8 col-lg-10">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
          <div class="blog-details wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1500ms">

            <!-- Image principale -->
            <div class="blog-card blog-card-four">
              <div class="blog-card__image" style="position: relative;">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('large', ['class' => 'd-block w-100', 'alt' => get_the_title()]); ?>
                <?php else : ?>
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/blog/placeholder.jpg"
                       alt="Image par défaut" class="d-block w-100">
                <?php endif; ?>

                <!-- Date de publication -->
                <div class="blog-card__date">
                  <span><?php echo get_the_date('d'); ?></span>
                  <?php echo get_the_date('M'); ?>
                </div>
              </div>

              <!-- Contenu principal -->
              <div class="blog-card-four__content">
                <ul class="list-unstyled blog-card-four__meta">
                  <li>
                    <span class="icon-user"></span>
                    <?php the_author(); ?>
                  </li>
                  <li>
                    <span class="icon-comment"></span>
                    <?php echo get_comments_number(); ?> Commentaire(s)
                  </li>
                </ul>

                <h3 class="blog-card__title"><?php the_title(); ?></h3>
                <div class="blog-card-four__text">
                  <?php the_content(); ?>
                </div>
              </div>
            </div>

            <!-- Images additionnelles ACF (optionnel) -->
            <?php
            $images_additionnelles = get_field('images_additionnelles'); // champ de type galerie ACF
            if ($images_additionnelles) :
            ?>
              <div class="blog-details__inner">
                <div class="row gutter-y-30">
                  <?php foreach ($images_additionnelles as $image) : ?>
                    <div class="col-md-6 wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1500ms">
                      <div class="blog-details__inner__image">
                        <img src="<?php echo esc_url($image['url']); ?>"
                             alt="<?php echo esc_attr($image['alt']); ?>"
                             class="img-fluid rounded shadow-sm">
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <!-- Liste à puces ACF (optionnel) -->
            <?php if (have_rows('liste_points')) : ?>
              <div class="blog-details__inner__content">
                <ul class="blog-details__inner__list">
                  <?php while (have_rows('liste_points')) : the_row(); ?>
                    <li>
                      <p><?php the_sub_field('texte_du_point'); ?></p>
                    </li>
                  <?php endwhile; ?>
                </ul>
              </div>
            <?php endif; ?>

            <!-- Tags -->
            <?php
            $tags = get_the_tags();
            if ($tags) :
            ?>
              <div class="blog-details__meta">
                <div class="blog-details__tags">
                  <h4 class="blog-details__meta__title">Tags :</h4>
                  <div class="blog-details__tags__box">
                    <?php foreach ($tags as $tag) : ?>
                      <a href="<?php echo get_tag_link($tag->term_id); ?>">
                        <?php echo esc_html($tag->name); ?>
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <!-- Boutons de partage -->
            <div class="blog-details__social">
              <h4 class="blog-details__meta__title">Partager :</h4>
              <div class="social-link">
                <?php $permalink = urlencode(get_permalink()); ?>
                <?php $title = urlencode(get_the_title()); ?>
                <a href="https://www.facebook.com/sharer.php?u=<?php echo $permalink; ?>" target="_blank" rel="noopener">
                  <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?text=<?php echo $title; ?>&url=<?php echo $permalink; ?>" target="_blank" rel="noopener">
                  <i class="fab fa-twitter"></i>
                </a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $permalink; ?>&title=<?php echo $title; ?>" target="_blank" rel="noopener">
                  <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="https://api.whatsapp.com/send?text=<?php echo $title . '%20' . $permalink; ?>" target="_blank" rel="noopener">
                  <i class="fab fa-whatsapp"></i>
                </a>
              </div>
            </div>

          </div><!-- /.blog-details -->
        <?php endwhile; endif; ?>
      </div>
    </div>
  </div>
</section>
