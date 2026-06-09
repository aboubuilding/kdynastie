<!-- breadcrumb area start -->
<section class="rs-breadcrumb-area rs-breadcrumb-one p-relative section-space" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); position: relative; overflow: hidden;">
    <div class="rs-breadcrumb-bg-thumb include-bg" data-background="<?php bloginfo('template_directory'); ?>/assets/images/bg/breadcrumb-bg-thumb-04.webp" style="opacity: 0.2;"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxl-6 col-xl-7 col-lg-8">
                <div class="rs-breadcrumb-wrapper text-center">
                    <div class="rs-breadcrumb-menu">
                        <nav>
                            <ul style="display: flex; justify-content: center; gap: 10px; list-style: none; padding: 0;">
                                <li class="rs-breadcumb-item">
                                    <a href="<?php echo esc_url(home_url('/')); ?>" style="color: #004078; text-decoration: none; font-family: 'Kumbh Sans', sans-serif;">Accueil</a>
                                </li>
                                <li class="rs-breadcumb-item" style="color: #f5a623; font-family: 'Kumbh Sans', sans-serif;">Contact</li>
                            </ul>
                        </nav>
                    </div>
                    <div class="rs-breadcrumb-title-wrapper">
                        <h1 class="rs-breadcrumb-title" style="font-family: 'Kumbh Sans', sans-serif; font-weight: 800; color: #004078;">Contactez-nous</h1>
                        <span class="rs-breadcrumb-line" style="width: 60px; height: 4px; background: #f5a623; display: inline-block; margin: 15px auto;"></span>
                    </div>
                    <p class="rs-breadcrumb-desc" style="font-family: 'Kumbh Sans', sans-serif; color: #5b6e8c;">Nous sommes à votre écoute pour concrétiser vos projets de construction. Remplissez le formulaire ou contactez-nous directement.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb area end -->

<!-- contact area start -->
<section class="rs-contact-area rs-contact-four section-space" style="padding: 80px 0; background: #ffffff;">
    <div class="container">
        <div class="row g-5">
            <div class="col-xl-12">
                <div class="rs-contact-wrapper" style="display: flex; flex-wrap: wrap; gap: 50px;">
                    <!-- Formulaire de contact -->
                    <div class="rs-contact-form" style="flex: 2; min-width: 280px;">
                        <div class="section-title-wrapper mb-30">
                            <span class="section-subtitle" style="font-family: 'Kumbh Sans', sans-serif; color: #f5a623; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">Envoyez-nous un message</span>
                            <h2 class="section-title rs-split-text-enable split-in-left mb-10" style="font-family: 'Kumbh Sans', sans-serif; font-weight: 800; color: #004078;">Discutons de votre projet</h2>
                        </div>
                        <form id="contact-form" action="#" method="POST">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="rs-contact-input-box">
                                        <div class="rs-contact-input">
                                            <input id="name" name="name" type="text" placeholder="Nom complet *" style="width: 100%; padding: 14px 20px; border: 1px solid #e2e8f0; border-radius: 30px; font-family: 'Kumbh Sans', sans-serif; transition: 0.2s;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="rs-contact-input-box">
                                        <div class="rs-contact-input">
                                            <input id="email" name="email" type="email" placeholder="Adresse email *" style="width: 100%; padding: 14px 20px; border: 1px solid #e2e8f0; border-radius: 30px; font-family: 'Kumbh Sans', sans-serif;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="rs-contact-input-box">
                                        <div class="rs-contact-input">
                                            <input id="phone" name="phone" type="text" placeholder="Téléphone *" style="width: 100%; padding: 14px 20px; border: 1px solid #e2e8f0; border-radius: 30px; font-family: 'Kumbh Sans', sans-serif;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="rs-contact-input-box">
                                        <div class="rs-contact-input">
                                            <select id="subject" name="subject" style="width: 100%; padding: 14px 20px; border: 1px solid #e2e8f0; border-radius: 30px; font-family: 'Kumbh Sans', sans-serif; background: white;">
                                                <option value="">Objet de la demande</option>
                                                <option value="construction">Construction / Bâtiment</option>
                                                <option value="genie-civil">Génie civil / Routes</option>
                                                <option value="assainissement">Assainissement</option>
                                                <option value="devis">Demande de devis</option>
                                                <option value="autre">Autre</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="rs-contact-input-box">
                                        <div class="rs-contact-input">
                                            <textarea id="message" name="message" placeholder="Votre message *" rows="5" style="width: 100%; padding: 14px 20px; border: 1px solid #e2e8f0; border-radius: 20px; font-family: 'Kumbh Sans', sans-serif;"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="rs-contact-btn">
                                        <button type="submit" class="rs-btn" style="background: #004078; color: white; padding: 14px 30px; border-radius: 50px; font-weight: 600; border: none; cursor: pointer; transition: 0.3s; font-family: 'Kumbh Sans', sans-serif; width: 100%;">
                                            Envoyer le message <i class="ri-send-plane-line" style="margin-left: 8px;"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div id="form-messages"></div>
                    </div>

                    <!-- Coordonnées / Contact list -->
                    <ul class="rs-contact-list" style="flex: 1; min-width: 260px; list-style: none; padding: 0; margin: 0;">
                        <li class="rs-contact-list-item" style="background: #f8fafc; border-radius: 24px; padding: 25px; margin-bottom: 20px; transition: 0.3s;">
                            <div class="rs-contact-icon" style="margin-bottom: 15px;">
                                <span style="background: #00407810; width: 50px; height: 50px; display: inline-flex; align-items: center; justify-content: center; border-radius: 16px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#004078" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                </span>
                            </div>
                            <div class="rs-contact-list-content">
                                <span class="label" style="font-weight: 700; color: #004078; font-family: 'Kumbh Sans', sans-serif;">Email</span>
                                <a href="mailto:contact@kdysnatie.com" style="color: #5b6e8c; text-decoration: none; display: block; margin-top: 5px; font-family: 'Kumbh Sans', sans-serif;">contact@kdysnatie.com</a>
                            </div>
                        </li>
                        <li class="rs-contact-list-item" style="background: #f8fafc; border-radius: 24px; padding: 25px; margin-bottom: 20px;">
                            <div class="rs-contact-icon" style="margin-bottom: 15px;">
                                <span style="background: #00407810; width: 50px; height: 50px; display: inline-flex; align-items: center; justify-content: center; border-radius: 16px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#004078" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                </span>
                            </div>
                            <div class="rs-contact-list-content">
                                <span class="label" style="font-weight: 700; color: #004078; font-family: 'Kumbh Sans', sans-serif;">Téléphone</span>
                                <a href="tel:+22890000000" style="color: #5b6e8c; text-decoration: none; display: block; margin-top: 5px; font-family: 'Kumbh Sans', sans-serif;">+228 90 00 00 00</a>
                            </div>
                        </li>
                        <li class="rs-contact-list-item" style="background: #f8fafc; border-radius: 24px; padding: 25px; margin-bottom: 20px;">
                            <div class="rs-contact-icon" style="margin-bottom: 15px;">
                                <span style="background: #00407810; width: 50px; height: 50px; display: inline-flex; align-items: center; justify-content: center; border-radius: 16px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#004078" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                </span>
                            </div>
                            <div class="rs-contact-list-content">
                                <span class="label" style="font-weight: 700; color: #004078; font-family: 'Kumbh Sans', sans-serif;">Adresse</span>
                                <p style="color: #5b6e8c; margin: 5px 0 0; font-family: 'Kumbh Sans', sans-serif;">Lomé, Togo</p>
                            </div>
                        </li>
                        <li class="rs-contact-list-item" style="background: #f8fafc; border-radius: 24px; padding: 25px;">
                            <div class="rs-contact-icon" style="margin-bottom: 15px;">
                                <span style="background: #00407810; width: 50px; height: 50px; display: inline-flex; align-items: center; justify-content: center; border-radius: 16px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#004078" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="2.18"/><path d="M7 2v20M17 2v20M2 12h20M2 7h5M2 17h5M17 17h5M17 7h5"/></svg>
                                </span>
                            </div>
                            <div class="rs-contact-list-content">
                                <span class="label" style="font-weight: 700; color: #004078; font-family: 'Kumbh Sans', sans-serif;">Horaires</span>
                                <p style="color: #5b6e8c; margin: 5px 0 0; font-family: 'Kumbh Sans', sans-serif;">Lun - Sam : 8h00 - 18h00</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- contact area end -->

<!-- Google map area start -->
<div class="rs-map-area rs-map-one section-space-bottom" style="padding-bottom: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="rs-google-map" style="border-radius: 30px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63427.60837836367!2d1.1666317841615205!3d6.132608612298331!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1023e0b5b2a6b0c9%3A0x2a8e6d5f0e1b8a5!2sLom%C3%A9%2C%20Togo!5e0!3m2!1sfr!2sfr!4v1710000000000!5m2!1sfr!2sfr" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Google map area end -->

<!-- cta area start -->
<section class="rs-cta-area rs-cta-five" style="background: linear-gradient(135deg, #0a2540 0%, #01437d 100%); padding: 60px 0; text-align: center;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="rs-cta-wrapper">
                    <h2 class="section-title rs-split-text-enable split-in-left" style="font-family: 'Kumbh Sans', sans-serif; font-weight: 800; color: #ffffff; font-size: 2.2rem;">Construisons ensemble votre projet</h2>
                    <div class="rs-cta-btn" style="margin-top: 25px;">
                        <a class="rs-btn has-icon" href="<?php echo esc_url(home_url('/contact')); ?>" style="background: #f5a623; color: #0a2540; padding: 12px 32px; border-radius: 50px; font-weight: 700; display: inline-flex; align-items: center; gap: 10px; text-decoration: none; transition: 0.3s;">
                            Demander un devis gratuit
                            <span class="icon-box">
                                <svg class="icon-first" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.0743 8.70831L0.916528 8.70831L0.916528 6.87526L12.0737 6.87461L7.15722 1.95816L8.45358 0.661793L15.5836 7.79179L8.45358 14.9218L7.15722 13.6254L12.0743 8.70831Z" fill="#0a2540"></path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- cta area end -->

<!-- Styles complémentaires pour les interactions -->
<style>
    .rs-contact-input input:focus, .rs-contact-input select:focus, .rs-contact-input textarea:focus {
        border-color: #f5a623 !important;
        outline: none;
        box-shadow: 0 0 0 2px rgba(245,166,35,0.2);
    }
    .rs-contact-list-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,64,120,0.1);
    }
    .rs-btn:hover {
        background: #004078 !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,64,120,0.3);
    }
    .rs-cta-btn a:hover {
        background: #ffffff !important;
        color: #004078 !important;
    }
    .rs-cta-btn a:hover svg path {
        fill: #004078 !important;
    }
</style>