<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <section class="page-combined section-space">
        <div class="container">
            <div class="row gutter-y-40 justify-content-center">
                <!-- Contenu de la page -->
                <div class="col-lg-10 wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="page-combined__content p-4 rounded shadow bg-white text-center">
                        <h2 class="mb-4"><?php the_title(); ?></h2>
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>

            <!-- Section Contact -->
            <div class="row gutter-y-30 mt-5">
                <div class="col-lg-5 wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="contact-info p-4 rounded shadow bg-white">
                        <h3 class="mb-4 text-primary text-center">Contactez l'ATMS</h3>
                        <div class="contact-card d-flex align-items-start mb-3 p-3 rounded hover-shadow" style="background-color:#e0f7fa;">
                            <span class="icon-location fs-3 text-primary me-3"></span>
                            <div>
                                <h5 class="mb-1">Adresse</h5>
                                <p>01 Rue de l’Indépendance, Lomé, Togo</p>
                            </div>
                        </div>
                        <div class="contact-card d-flex align-items-start mb-3 p-3 rounded hover-shadow" style="background-color:#fff3e0;">
                            <span class="icon-phone fs-3 text-primary me-3"></span>
                            <div>
                                <h5 class="mb-1">Téléphone</h5>
                                <p><a href="tel:+22890000000">+228 90 00 00 00</a></p>
                            </div>
                        </div>
                        <div class="contact-card d-flex align-items-start p-3 rounded hover-shadow" style="background-color:#f3e5f5;">
                            <span class="icon-envelope fs-3 text-primary me-3"></span>
                            <div>
                                <h5 class="mb-1">Email</h5>
                                <p><a href="mailto:contact@atms.tg">contact@atms.tg</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire -->
                <div class="col-lg-7 wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="contact-form p-4 bg-white rounded shadow">
                        <h3 class="mb-4 text-primary text-center">Laissez-nous un message</h3>
                        <form action="#" method="POST" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="name" placeholder="Votre nom" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" placeholder="Votre email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <input type="tel" name="phone" placeholder="Téléphone" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <select name="subject" class="form-select">
                                    <option selected>Sujet</option>
                                    <option value="1">Bénévolat</option>
                                    <option value="2">Dons</option>
                                    <option value="3">Support alimentaire</option>
                                    <option value="4">Éducation</option>
                                    <option value="5">Santé</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <textarea name="message" rows="5" placeholder="Votre message" class="form-control" required></textarea>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary px-4">Envoyer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .page-combined__image img {
            max-width: 100%;
            height: auto;
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        }
    </style>
<?php endwhile; endif; ?>
