<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K DYSNATIE - Infos utiles</title>
    <!-- Google Fonts - Kumbh Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- RemixIcon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Kumbh Sans', sans-serif;
            background: #ffffff;
            color: #1e293b;
            line-height: 1.5;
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
        .rs-breadcrumb-title {
            font-size: 3rem;
            font-weight: 800;
            color: #004078;
            margin: 10px 0;
        }
        .rs-breadcrumb-line {
            width: 60px;
            height: 4px;
            background: #f5a623;
            display: inline-block;
            margin: 15px auto;
        }
        .rs-breadcrumb-desc {
            color: #5b6e8c;
            max-width: 600px;
            margin: 0 auto;
        }
        /* Blog grid */
        .section-space {
            padding: 80px 0;
        }
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        .blog-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .blog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0,64,120,0.12);
        }
        .blog-thumb {
            position: relative;
            overflow: hidden;
            height: 220px;
        }
        .blog-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }
        .blog-card:hover .blog-thumb img {
            transform: scale(1.05);
        }
        .blog-meta {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            border-radius: 30px;
            padding: 5px 15px;
            display: flex;
            gap: 15px;
        }
        .blog-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: white;
            font-size: 0.75rem;
        }
        .blog-meta-item i {
            color: #f5a623;
        }
        .blog-meta-item a {
            color: white;
            text-decoration: none;
        }
        .blog-content {
            padding: 25px;
        }
        .blog-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .blog-title a {
            color: #004078;
            text-decoration: none;
            transition: 0.2s;
        }
        .blog-title a:hover {
            color: #f5a623;
        }
        .blog-line {
            width: 50px;
            height: 3px;
            background: #f5a623;
            display: block;
            margin: 15px 0;
        }
        .blog-desc {
            color: #5b6e8c;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        .blog-btn a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            color: #004078;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 0;
            transition: 0.2s;
        }
        .blog-btn a:hover {
            color: #f5a623;
            gap: 12px;
        }
        /* Pagination */
        .pagination-wrapper {
            margin-top: 60px;
            text-align: center;
        }
        .pagination-wrapper ul {
            display: flex;
            justify-content: center;
            gap: 10px;
            list-style: none;
        }
        .pagination-wrapper a {
            display: inline-block;
            padding: 8px 16px;
            background: #f1f5f9;
            color: #004078;
            text-decoration: none;
            border-radius: 40px;
            font-weight: 600;
            transition: 0.2s;
        }
        .pagination-wrapper a.current,
        .pagination-wrapper a:hover {
            background: #004078;
            color: white;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .blog-grid {
                grid-template-columns: 1fr;
            }
            .rs-breadcrumb-title {
                font-size: 2rem;
            }
            .blog-meta {
                position: relative;
                bottom: auto;
                left: auto;
                background: #f1f5f9;
                margin: 0 15px 15px;
                padding: 8px 15px;
                justify-content: space-between;
            }
            .blog-meta-item {
                color: #5b6e8c;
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
                <li>Infos utiles</li>
            </ul>
        </div>
        <div class="rs-breadcrumb-title-wrapper">
            <h1 class="rs-breadcrumb-title">Infos utiles</h1>
            <div class="rs-breadcrumb-line"></div>
        </div>
        <p class="rs-breadcrumb-desc">Retrouvez nos conseils, guides et actualités pour réussir vos projets de construction et de génie civil.</p>
    </div>
</section>

<!-- Blog grid (Infos utiles) -->
<section class="section-space">
    <div class="container">
        <div class="blog-grid">
            <!-- Article 1 -->
            <div class="blog-card">
                <div class="blog-thumb">
                    <img src="https://images.pexels.com/photos/209250/pexels-photo-209250.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Choix des matériaux">
                    <div class="blog-meta">
                        <div class="blog-meta-item"><i class="ri-user-line"></i> K DYSNATIE</div>
                        <div class="blog-meta-item"><i class="ri-price-tag-3-line"></i> Conseil technique</div>
                        <div class="blog-meta-item"><i class="ri-calendar-line"></i> 15 mai 2025</div>
                    </div>
                </div>
                <div class="blog-content">
                    <h3 class="blog-title"><a href="#">Bien choisir ses matériaux de construction</a></h3>
                    <span class="blog-line"></span>
                    <p class="blog-desc">Les critères essentiels pour sélectionner des matériaux durables, économiques et adaptés au climat togolais.</p>
                    <div class="blog-btn"><a href="#">Lire la suite <i class="ri-arrow-right-line"></i></a></div>
                </div>
            </div>
            <!-- Article 2 -->
            <div class="blog-card">
                <div class="blog-thumb">
                    <img src="https://images.pexels.com/photos/2989286/pexels-photo-2989286.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Normes pistes rurales">
                    <div class="blog-meta">
                        <div class="blog-meta-item"><i class="ri-user-line"></i> K DYSNATIE</div>
                        <div class="blog-meta-item"><i class="ri-price-tag-3-line"></i> Infrastructure</div>
                        <div class="blog-meta-item"><i class="ri-calendar-line"></i> 3 avril 2025</div>
                    </div>
                </div>
                <div class="blog-content">
                    <h3 class="blog-title"><a href="#">Normes de construction des pistes rurales</a></h3>
                    <span class="blog-line"></span>
                    <p class="blog-desc">Les standards internationaux et locaux pour assurer la durabilité des routes en terre et des ouvrages de drainage.</p>
                    <div class="blog-btn"><a href="#">Lire la suite <i class="ri-arrow-right-line"></i></a></div>
                </div>
            </div>
            <!-- Article 3 -->
            <div class="blog-card">
                <div class="blog-thumb">
                    <img src="https://images.pexels.com/photos/158058/germany-railway-track-water-158058.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Assainissement">
                    <div class="blog-meta">
                        <div class="blog-meta-item"><i class="ri-user-line"></i> K DYSNATIE</div>
                        <div class="blog-meta-item"><i class="ri-price-tag-3-line"></i> Assainissement</div>
                        <div class="blog-meta-item"><i class="ri-calendar-line"></i> 20 juin 2025</div>
                    </div>
                </div>
                <div class="blog-content">
                    <h3 class="blog-title"><a href="#">Systèmes d'assainissement écologiques</a></h3>
                    <span class="blog-line"></span>
                    <p class="blog-desc">Optimisez la gestion des eaux usées et pluviales avec des solutions durables et économiques.</p>
                    <div class="blog-btn"><a href="#">Lire la suite <i class="ri-arrow-right-line"></i></a></div>
                </div>
            </div>
            <!-- Article 4 -->
            <div class="blog-card">
                <div class="blog-thumb">
                    <img src="https://images.pexels.com/photos/238615/pexels-photo-238615.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Sécurité chantier">
                    <div class="blog-meta">
                        <div class="blog-meta-item"><i class="ri-user-line"></i> K DYSNATIE</div>
                        <div class="blog-meta-item"><i class="ri-price-tag-3-line"></i> Sécurité</div>
                        <div class="blog-meta-item"><i class="ri-calendar-line"></i> 10 juillet 2025</div>
                    </div>
                </div>
                <div class="blog-content">
                    <h3 class="blog-title"><a href="#">Les 5 règles d'or de la sécurité sur chantier</a></h3>
                    <span class="blog-line"></span>
                    <p class="blog-desc">Protégez vos équipes et respectez les normes en vigueur grâce à ces bonnes pratiques incontournables.</p>
                    <div class="blog-btn"><a href="#">Lire la suite <i class="ri-arrow-right-line"></i></a></div>
                </div>
            </div>
            <!-- Article 5 -->
            <div class="blog-card">
                <div class="blog-thumb">
                    <img src="https://images.pexels.com/photos/2246476/pexels-photo-2246476.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Gestion de chantier">
                    <div class="blog-meta">
                        <div class="blog-meta-item"><i class="ri-user-line"></i> K DYSNATIE</div>
                        <div class="blog-meta-item"><i class="ri-price-tag-3-line"></i> Management</div>
                        <div class="blog-meta-item"><i class="ri-calendar-line"></i> 22 février 2025</div>
                    </div>
                </div>
                <div class="blog-content">
                    <h3 class="blog-title"><a href="#">Planification et suivi de chantier : les bonnes pratiques</a></h3>
                    <span class="blog-line"></span>
                    <p class="blog-desc">Comment organiser efficacement vos travaux pour respecter les délais et le budget.</p>
                    <div class="blog-btn"><a href="#">Lire la suite <i class="ri-arrow-right-line"></i></a></div>
                </div>
            </div>
            <!-- Article 6 -->
            <div class="blog-card">
                <div class="blog-thumb">
                    <img src="https://images.pexels.com/photos/531321/pexels-photo-531321.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Durabilité">
                    <div class="blog-meta">
                        <div class="blog-meta-item"><i class="ri-user-line"></i> K DYSNATIE</div>
                        <div class="blog-meta-item"><i class="ri-price-tag-3-line"></i> Innovation</div>
                        <div class="blog-meta-item"><i class="ri-calendar-line"></i> 5 janvier 2025</div>
                    </div>
                </div>
                <div class="blog-content">
                    <h3 class="blog-title"><a href="#">Construire durable : matériaux écologiques et économies d'énergie</a></h3>
                    <span class="blog-line"></span>
                    <p class="blog-desc">Les solutions pour allier performance énergétique et respect de l’environnement dans vos bâtiments.</p>
                    <div class="blog-btn"><a href="#">Lire la suite <i class="ri-arrow-right-line"></i></a></div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            <ul>
                <li><a href="#" class="current">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#" class="is-next"><i class="ri-arrow-right-s-line"></i></a></li>
            </ul>
        </div>
    </div>
</section>

</body>
</html>