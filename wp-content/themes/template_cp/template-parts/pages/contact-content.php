<section class="contact-one section-space py-5" style="background-color:#f8f9fa;">
    <div class="container">
        <!-- Titre de la section -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Contactez l’ATMS</h2>
            <p class="text-muted">Vous pouvez nous envoyer un message ou utiliser nos coordonnées pour nous contacter directement.</p>
        </div>

        <div class="row g-4">
            <!-- Coordonnées ATMS -->
            <div class="col-lg-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                <div class="contact-info p-4 shadow rounded-4 bg-white h-100">
                    <div class="mb-4">
                        <h4 class="fw-bold"><span class="icon-location me-2"></span>Adresse</h4>
                        <p>123 Avenue de l’Indépendance, Lomé, Togo</p>
                    </div>
                    <div class="mb-4">
                        <h4 class="fw-bold"><span class="icon-phone me-2"></span>Téléphone</h4>
                        <p><a href="tel:+22890000000" class="text-decoration-none text-dark">+228 90 00 00 00</a></p>
                    </div>
                    <div>
                        <h4 class="fw-bold"><span class="icon-envelope me-2"></span>Email</h4>
                        <p><a href="mailto:contact@atms.tg" class="text-decoration-none text-dark">contact@atms.tg</a></p>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="col-lg-8 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                <div class="contact-one__form position-relative shadow rounded-4 overflow-hidden">
                    <div class="contact-one__form__bg" style="background-image: url('<?php bloginfo('template_directory'); ?>/assets/images/backgrounds/contact-bg-1-1.png'); opacity: 0.05; position:absolute; top:0; left:0; width:100%; height:100%; z-index:0;"></div>

                    <div class="p-5 position-relative" style="z-index:1; background-color:#fff; border-radius:12px;">
                        <h2 class="mb-4 text-primary fw-bold">Envoyez-nous un message</h2>
                        <form class="contact-one__form__inner contact-form-validated">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="name" placeholder="Votre nom" class="form-control rounded-pill py-2">
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" placeholder="Votre email" class="form-control rounded-pill py-2">
                                </div>
                                <div class="col-md-6">
                                    <input type="tel" name="phone" placeholder="Numéro de téléphone" class="form-control rounded-pill py-2">
                                </div>
                                <div class="col-md-6">
                                    <select class="form-select rounded-pill py-2">
                                        <option selected>Sujet</option>
                                        <option value="1">Bénévolat</option>
                                        <option value="2">Dons</option>
                                        <option value="3">Aide alimentaire</option>
                                        <option value="4">Soutien à l'éducation</option>
                                        <option value="5">Soutien médical</option>
                                        <option value="6">Soutien sportif</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <textarea name="message" rows="5" placeholder="Écrivez votre message..." class="form-control rounded-3"></textarea>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 mt-2">
                                        <span class="me-2"><span class="icon-duble-arrow"></span></span>Envoyer
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
