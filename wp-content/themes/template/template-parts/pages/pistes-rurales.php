<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K DYSNATIE - Pistes rurales</title>
    <!-- Google Fonts - Kumbh Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- RemixIcon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* APPLICATION FORCÉE DE KUMBH SANS SUR TOUS LES ÉLÉMENTS */
        * {
            font-family: 'Kumbh Sans', sans-serif !important;
        }
        /* Taille de base */
        body, p, li, .step-desc, .benefit-desc, .section-desc, .rs-breadcrumb-desc,
        .step-title, .benefit-title, .btn-primary, .rs-breadcrumb-menu a,
        .rs-breadcrumb-menu li, .section-subtitle {
            font-size: 15px;
        }
        /* Titres plus grands */
        .rs-breadcrumb-title {
            font-size: 3rem;
            font-weight: 800;
            color: #004078;
            margin: 10px 0;
        }
        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: #004078;
            margin-bottom: 20px;
        }
        .benefit-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .step-title {
            font-size: 1rem;
            font-weight: 700;
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }
        /* Breadcrumb */
        .rs-breadcrumb-area {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 60px 0;
            text-align: center;
        }
        .rs-breadcrumb-menu ul {
            display: flex;
            justify-content: center;
            gap: 10px;
            list-style: none;
            margin-bottom: 15px;
        }
        .rs-breadcrumb-menu a {
            color: #004078;
            text-decoration: none;
        }
        .rs-breadcrumb-menu li:last-child {
            color: #f5a623;
        }
        .rs-breadcrumb-line {
            width: 60px;
            height: 4px;
            background: #f5a623;
            display: inline-block;
            margin: 15px auto;
        }
        .rs-breadcrumb-desc {
            max-width: 600px;
            margin: 0 auto;
        }
        /* General section */
        .section-space {
            padding: 80px 0;
        }
        .section-subtitle {
            color: #f5a623;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 15px;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            align-items: center;
        }
        .col-text {
            flex: 1;
            min-width: 280px;
        }
        .col-image {
            flex: 1;
            min-width: 280px;
        }
        .col-image img {
            width: 100%;
            border-radius: 30px;
            box-shadow: 0 20px 35px rgba(0,64,120,0.1);
            transition: 0.3s;
        }
        .col-image img:hover {
            transform: scale(1.02);
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #004078;
            color: white;
            padding: 12px 32px;
            border-radius: 40px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            margin-top: 20px;
        }
        .btn-primary:hover {
            background: #f5a623;
            transform: translateY(-3px);
        }
        /* Benefits grid */
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .benefit-card {
            background: #f8fafc;
            padding: 30px 20px;
            border-radius: 24px;
            text-align: center;
            transition: 0.3s;
        }
        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .benefit-icon {
            background: #00407810;
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
        }
        .benefit-icon i {
            font-size: 2rem;
            color: #004078;
        }
        /* Steps */
        .steps-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
            margin-top: 40px;
        }
        .step-item {
            flex: 1;
            min-width: 200px;
            text-align: center;
            position: relative;
        }
        .step-number {
            background: #004078;
            color: white;
            width: 50px;
            height: 50px;
            line-height: 50px;
            border-radius: 50%;
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 auto 15px;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .rs-breadcrumb-title {
                font-size: 2rem;
            }
            .section-title {
                font-size: 1.6rem;
            }
            .row {
                flex-direction: column;
            }
            .steps-wrapper {
                flex-direction: column;
            }
            body, p, li, .step-desc, .benefit-desc {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<!-- Breadcrumb -->
<section class="rs-breadcrumb-area">
    <div class="container">
        <div class="rs-breadcrumb-menu">
            <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Nos activités</a></li>
                <li>Pistes rurales</li>
            </ul>
        </div>
        <div class="rs-breadcrumb-title-wrapper">
            <h1 class="rs-breadcrumb-title">Pistes rurales</h1>
            <div class="rs-breadcrumb-line"></div>
        </div>
        <p class="rs-breadcrumb-desc">Désenclaver les zones rurales grâce à des voies de circulation adaptées et durables.</p>
    </div>
</section>

<!-- Présentation -->
<section class="section-space" style="padding-top: 0;">
    <div class="container">
        <div class="row">
            <div class="col-text">
                <span class="section-subtitle">Notre savoir-faire</span>
                <h2 class="section-title">Des pistes rurales pour connecter les communautés</h2>
                <p style="margin-bottom: 15px;">Chez K DYSNATIE, nous concevons et réalisons des pistes rurales adaptées aux terrains africains. Nos solutions allient durabilité, coût maîtrisé et respect de l’environnement pour faciliter l’accès aux services essentiels (santé, éducation, marchés).</p>
                <p>Nous utilisons des techniques de terrassement et de drainage spécifiques pour garantir la praticabilité en toute saison, même en période de pluies.</p>
                <a href="#" class="btn-primary">Demander un devis <i class="ri-arrow-right-line"></i></a>
            </div>
            <div class="col-image">
                <img src="https://images.pexels.com/photos/279324/pexels-photo-279324.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Piste rurale K DYSNATIE">
            </div>
        </div>
    </div>
</section>

<!-- Avantages des pistes rurales -->
<section style="background: #f8fafc; padding: 80px 0;">
    <div class="container">
        <div class="text-center" style="text-align: center; margin-bottom: 50px;">
            <span class="section-subtitle">Pourquoi investir ?</span>
            <h2 class="section-title">Les bénéfices des pistes rurales</h2>
            <div class="rs-breadcrumb-line" style="margin: 15px auto;"></div>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon"><i class="ri-road-map-line"></i></div>
                <h3 class="benefit-title">Désenclavement</h3>
                <p class="benefit-desc">Facilite l’accès aux villages isolés et dynamise les échanges économiques.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon"><i class="ri-store-line"></i></div>
                <h3 class="benefit-title">Accès aux marchés</h3>
                <p class="benefit-desc">Permet aux agriculteurs d’écouler leurs productions plus facilement.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon"><i class="ri-hospital-line"></i></div>
                <h3 class="benefit-title">Services essentiels</h3>
                <p class="benefit-desc">Réduit les délais pour atteindre les centres de santé et les écoles.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon"><i class="ri-plant-line"></i></div>
                <h3 class="benefit-title">Durabilité</h3>
                <p class="benefit-desc">Techniques de construction adaptées au climat tropical et à faible entretien.</p>
            </div>
        </div>
    </div>
</section>

<!-- Nos réalisations en chiffres -->
<section style="padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-image">
                <img src="https://images.pexels.com/photos/159306/construction-site-build-construction-159306.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Chantier piste rurale">
            </div>
            <div class="col-text">
                <span class="section-subtitle">Chiffres clés</span>
                <h2 class="section-title">K DYSNATIE en action</h2>
                <ul style="list-style: none; margin-top: 20px;">
                    <li style="margin-bottom: 15px;"><i class="ri-checkbox-circle-line" style="color: #f5a623; margin-right: 10px;"></i> <strong>+ de 250 km</strong> de pistes rurales aménagées</li>
                    <li style="margin-bottom: 15px;"><i class="ri-checkbox-circle-line" style="color: #f5a623; margin-right: 10px;"></i> <strong>12 ponts busés</strong> construits pour franchir les cours d’eau</li>
                    <li style="margin-bottom: 15px;"><i class="ri-checkbox-circle-line" style="color: #f5a623; margin-right: 10px;"></i> <strong>45 villages</strong> désenclavés</li>
                    <li style="margin-bottom: 15px;"><i class="ri-checkbox-circle-line" style="color: #f5a623; margin-right: 10px;"></i> <strong>98%</strong> de praticabilité en toute saison</li>
                </ul>
                <a href="#" class="btn-primary">Voir nos réalisations <i class="ri-arrow-right-line"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Processus / Étapes -->
<section style="background: #f8fafc; padding: 80px 0;">
    <div class="container">
        <div class="text-center" style="text-align: center; margin-bottom: 50px;">
            <span class="section-subtitle">Notre méthode</span>
            <h2 class="section-title">Comment nous construisons une piste rurale</h2>
            <div class="rs-breadcrumb-line" style="margin: 15px auto;"></div>
        </div>
        <div class="steps-wrapper">
            <div class="step-item">
                <div class="step-number">1</div>
                <h4 class="step-title">Étude & tracé</h4>
                <p class="step-desc">Analyse du terrain, des contraintes hydrauliques et des besoins locaux.</p>
            </div>
            <div class="step-item">
                <div class="step-number">2</div>
                <h4 class="step-title">Terrassement</h4>
                <p class="step-desc">Nivellement, déblais/remblais, création de la plateforme.</p>
            </div>
            <div class="step-item">
                <div class="step-number">3</div>
                <h4 class="step-title">Couche de fondation</h4>
                <p class="step-desc">Mise en place de matériaux sélectionnés pour la stabilité.</p>
            </div>
            <div class="step-item">
                <div class="step-number">4</div>
                <h4 class="step-title">Drainage & finition</h4>
                <p class="step-desc">Caniveaux, buses, compactage et marquage final.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA final -->
<section style="background: linear-gradient(135deg, #0a2540 0%, #01437d 100%); padding: 70px 0; text-align: center;">
    <div class="container">
        <h2 style="color: white; font-size: 1.8rem; font-weight: 800;">Vous avez un projet de piste rurale ?</h2>
        <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 20px auto;">Contactez-nous pour une étude personnalisée et un devis gratuit.</p>
        <a href="#" class="btn-primary" style="background: #f5a623; color: #0a2540;">Demander un devis <i class="ri-arrow-right-line"></i></a>
    </div>
</section>

</body>
</html>