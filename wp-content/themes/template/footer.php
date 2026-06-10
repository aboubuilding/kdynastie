<!-- footer area start -->
<footer style="font-family:'Kumbh Sans',sans-serif;background:#0a2540;color:#cbd5e1;line-height:1.6;">

    <div class="container" style="max-width:1200px;margin:0 auto;padding:0 28px;">

        <!-- Grille principale -->
        <div style="display:grid;grid-template-columns:1.8fr 1fr 1fr 1fr;gap:48px;padding:56px 0 40px;">

            <!-- Colonne 1 : Identité + contacts -->
            <div>
                <span style="display:inline-flex;align-items:center;gap:5px;background:rgba(200,122,10,0.12);border:1px solid rgba(200,122,10,0.25);border-radius:50px;padding:4px 12px;font-size:11px;font-weight:600;color:#c87a0a;margin-bottom:20px;letter-spacing:0.04em;">
                    <i class="ri-building-4-line" style="font-size:12px;"></i>
                    Togo · Afrique de l'Ouest
                </span>

                <!-- Logo ou fallback texte -->
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
                    <div style="width:42px;height:42px;background:#c87a0a;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ri-building-line" style="font-size:22px;color:#fff;"></i>
                    </div>
                    <div>
                        <?php
                        $logo_url = get_theme_mod('custom_logo') ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : null;
                        if ($logo_url) :
                        ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <img src="<?php echo esc_url($logo_url); ?>" alt="K Dynastie" style="max-height:40px;width:auto;display:block;">
                            </a>
                        <?php else : ?>
                            <div style="font-size:1.3rem;font-weight:800;color:#fff;letter-spacing:-0.01em;line-height:1;">K DYNASTIE</div>
                            <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.1em;color:#c87a0a;margin-top:3px;">BTP &amp; Génie Civil</div>
                        <?php endif; ?>
                    </div>
                </div>

                <p style="font-size:13.5px;color:#8eaac4;line-height:1.7;margin:0 0 20px;">
                    Expert en construction, génie civil et infrastructures durables au Togo et en Afrique de l'Ouest. Qualité, innovation et respect des délais depuis notre création.
                </p>

                <!-- Infos de contact -->
                <?php
                $contacts = [
                    ['icon' => 'ri-phone-line',   'type' => 'link',  'href' => 'tel:+22890000000',             'label' => '+228 90 00 00 00'],
                    ['icon' => 'ri-mail-line',     'type' => 'link',  'href' => 'mailto:contact@kdynastie.com', 'label' => 'contact@kdynastie.com'],
                    ['icon' => 'ri-time-line',     'type' => 'text',  'label' => 'Lun – Sam : 8h00 – 18h00'],
                    ['icon' => 'ri-map-pin-line',  'type' => 'text',  'label' => 'Lomé, Togo'],
                ];
                foreach ($contacts as $c) :
                ?>
                <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:11px;font-size:13px;">
                    <i class="<?php echo esc_attr($c['icon']); ?>" style="font-size:16px;color:#c87a0a;flex-shrink:0;margin-top:1px;"></i>
                    <?php if ($c['type'] === 'link') : ?>
                        <a href="<?php echo esc_url($c['href']); ?>" style="color:#cbd5e1;text-decoration:none;"><?php echo esc_html($c['label']); ?></a>
                    <?php else : ?>
                        <span style="color:#8eaac4;"><?php echo esc_html($c['label']); ?></span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>

                <!-- Réseaux sociaux -->
                <div style="display:flex;gap:10px;margin-top:24px;">
                    <?php
                    $socials = [
                        ['icon' => 'ri-facebook-fill',  'url' => '#'],
                        ['icon' => 'ri-linkedin-fill',  'url' => '#'],
                        ['icon' => 'ri-twitter-x-fill', 'url' => '#'],
                        ['icon' => 'ri-instagram-line', 'url' => '#'],
                    ];
                    foreach ($socials as $s) :
                    ?>
                    <a href="<?php echo esc_url($s['url']); ?>"
                       style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;transition:background .2s,border-color .2s;"
                       onmouseover="this.style.background='#c87a0a';this.style.borderColor='#c87a0a';"
                       onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.borderColor='rgba(255,255,255,0.1)';">
                        <i class="<?php echo esc_attr($s['icon']); ?>" style="font-size:16px;color:#fff;"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Colonne 2 : Liens rapides -->
            <div>
                <p style="font-size:13px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid rgba(200,122,10,0.4);display:flex;align-items:center;gap:8px;">
                    <i class="ri-links-line" style="font-size:15px;color:#c87a0a;"></i>
                    Liens rapides
                </p>
                <ul style="list-style:none;padding:0;margin:0;">
                    <?php
                    $links = [
                        ['label' => 'Accueil',      'url' => home_url('/')],
                        ['label' => 'À propos',     'url' => home_url('/a-propos')],
                        ['label' => 'Services',     'url' => home_url('/services')],
                        ['label' => 'Réalisations', 'url' => home_url('/realisations')],
                        ['label' => 'Expertises',   'url' => home_url('/nos-expertises')],
                        ['label' => 'Contact',      'url' => home_url('/contact')],
                    ];
                    foreach ($links as $l) :
                    ?>
                    <li style="border-bottom:1px solid rgba(255,255,255,0.04);">
                        <a href="<?php echo esc_url($l['url']); ?>"
                           style="display:flex;align-items:center;gap:8px;padding:9px 0;font-size:13.5px;color:#8eaac4;text-decoration:none;transition:color .2s;"
                           onmouseover="this.style.color='#ffffff';"
                           onmouseout="this.style.color='#8eaac4';">
                            <i class="ri-arrow-right-s-line" style="font-size:14px;color:#c87a0a;"></i>
                            <?php echo esc_html($l['label']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Colonne 3 : Nos activités -->
            <div>
                <p style="font-size:13px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid rgba(200,122,10,0.4);display:flex;align-items:center;gap:8px;">
                    <i class="ri-hammer-line" style="font-size:15px;color:#c87a0a;"></i>
                    Nos activités
                </p>
                <ul style="list-style:none;padding:0;margin:0;">
                    <?php
                    $activites = [
                        'Pistes rurales',
                        'Assainissement',
                        'Construction de routes',
                        'Bâtiments',
                        'Génie civil & VRD',
                    ];
                    foreach ($activites as $act) :
                    ?>
                    <li style="border-bottom:1px solid rgba(255,255,255,0.04);">
                        <a href="#"
                           style="display:flex;align-items:center;gap:8px;padding:9px 0;font-size:13.5px;color:#8eaac4;text-decoration:none;transition:color .2s;"
                           onmouseover="this.style.color='#ffffff';"
                           onmouseout="this.style.color='#8eaac4';">
                            <i class="ri-arrow-right-s-line" style="font-size:14px;color:#c87a0a;"></i>
                            <?php echo esc_html($act); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Colonne 4 : Informations + CTA -->
            <div>
                <p style="font-size:13px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid rgba(200,122,10,0.4);display:flex;align-items:center;gap:8px;">
                    <i class="ri-file-text-line" style="font-size:15px;color:#c87a0a;"></i>
                    Informations
                </p>
                <ul style="list-style:none;padding:0;margin:0 0 28px;">
                    <?php
                    $infos = [
                        'Mentions légales',
                        'Confidentialité',
                        'Conditions générales',
                        'FAQ',
                    ];
                    foreach ($infos as $info) :
                    ?>
                    <li style="border-bottom:1px solid rgba(255,255,255,0.04);">
                        <a href="#"
                           style="display:flex;align-items:center;gap:8px;padding:9px 0;font-size:13.5px;color:#8eaac4;text-decoration:none;transition:color .2s;"
                           onmouseover="this.style.color='#ffffff';"
                           onmouseout="this.style.color='#8eaac4';">
                            <i class="ri-arrow-right-s-line" style="font-size:14px;color:#c87a0a;"></i>
                            <?php echo esc_html($info); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <!-- Mini CTA -->
                <div style="padding:18px;background:rgba(200,122,10,0.08);border:1px solid rgba(200,122,10,0.2);border-radius:10px;">
                    <p style="font-size:12px;font-weight:700;color:#c87a0a;text-transform:uppercase;letter-spacing:0.08em;margin:0 0 7px;">Un projet ?</p>
                    <p style="font-size:12.5px;color:#8eaac4;margin:0 0 14px;line-height:1.55;">Contactez-nous pour un devis gratuit et personnalisé.</p>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>"
                       style="display:inline-flex;align-items:center;gap:6px;background:#c87a0a;color:#fff;font-size:12px;font-weight:700;padding:9px 18px;border-radius:7px;text-decoration:none;transition:background .2s;"
                       onmouseover="this.style.background='#a86208';"
                       onmouseout="this.style.background='#c87a0a';">
                        <i class="ri-mail-send-line" style="font-size:14px;"></i>
                        Nous écrire
                    </a>
                </div>
            </div>

        </div><!-- /grille -->
    </div>

    <!-- Barre copyright -->
    <div style="border-top:1px solid rgba(255,255,255,0.08);">
        <div class="container" style="max-width:1200px;margin:0 auto;padding:0 28px;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:16px 0;">
                <div style="display:flex;align-items:center;gap:16px;">
                    <a href="#" style="font-size:12px;color:#8eaac4;text-decoration:none;transition:color .2s;"
                       onmouseover="this.style.color='#fff';" onmouseout="this.style.color='#8eaac4';">Mentions légales</a>
                    <span style="color:rgba(255,255,255,0.15);font-size:12px;">·</span>
                    <a href="#" style="font-size:12px;color:#8eaac4;text-decoration:none;transition:color .2s;"
                       onmouseover="this.style.color='#fff';" onmouseout="this.style.color='#8eaac4';">Politique de confidentialité</a>
                </div>
                <p style="font-size:12px;color:#8eaac4;margin:0;">
                    &copy; <?php echo date('Y'); ?> K Dynastie — Tous droits réservés &nbsp;|&nbsp;
                    Réalisation : <a href="#" style="color:#c87a0a;text-decoration:none;">AWOS SOLUTIONS</a>
                </p>
            </div>
        </div>
    </div>

</footer>
<!-- footer area end -->

<!-- Backtotop -->
<div class="backtotop-wrap cursor-pointer">
    <i class="ri-arrow-up-s-line"></i>
</div>

<!-- JS -->
<script src="<?php bloginfo('template_directory'); ?>/assets/js/vendor/jquery-3.7.1.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/vendor/bootstrap.bundle.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/meanmenu.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/swiper.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/wow.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/vendor/magnific-popup.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/vendor/isotope.pkgd.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/vendor/imagesloaded.pkgd.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/vendor/ajax-form.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/lenis.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/gsap.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/rs-anim-int.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/rs-scroll-trigger.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/rs-splitText.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/jquery.appear.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/nice-select.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/flatpickr.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/plugins/nouislider.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/vendor/odometer.min.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/assets/js/main.js"></script>

<?php wp_footer(); ?>

</body>
</html>