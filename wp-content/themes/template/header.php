<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="template-version" content="1.0.0">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="<?php bloginfo('template_directory'); ?>/assets/images/favicon.webp">

    <!-- Google Fonts - Kumbh Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS existants du thème -->
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/vendor/animate.min.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/plugins/swiper.min.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/plugins/nice-select.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/plugins/flatpickr.min.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/plugins/nouislider.min.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/vendor/magnific-popup.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/vendor/odometer.min.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/vendor/spacing.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/vendor/remixicon.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/main.css">

    <style>
        /* --- Base & Reset --- */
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
            overflow-x: hidden;
        }
        a {
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* --- Top Bar --- */
        .top-bar {
            background: #01437d;
            color: #ffffff;
            padding: 10px 0;
            font-size: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .top-bar-left span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .top-bar-left i {
            color: #f5a623;
            font-size: 0.9rem;
        }
        .top-bar-left a {
            color: rgba(255, 255, 255, 0.9);
        }
        .top-bar-left a:hover {
            color: #f5a623;
        }
        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .social-links {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .social-links a {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
        .social-links a:hover {
            color: #f5a623;
            transform: translateY(-2px);
        }
        .top-bar .btn-devis {
            background: #f5a623;
            color: #01437d !important;
            padding: 5px 14px;
            border-radius: 30px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.7rem;
            text-transform: uppercase;
            box-shadow: 0 2px 8px rgba(245, 166, 35, 0.2);
        }
        .top-bar .btn-devis:hover {
            background: #ffffff;
            color: #01437d !important;
            transform: translateY(-1px);
        }

        /* --- Main Header Sticky --- */
        .site-header {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.02);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        .site-header.scrolled {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
            background: #ffffff;
        }
        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            transition: padding 0.3s;
        }
        .site-header.scrolled .header-wrapper {
            padding: 12px 0;
        }
        .logo-area img {
            max-height: 55px;
            width: auto;
            transition: max-height 0.3s;
        }
        .site-header.scrolled .logo-area img {
            max-height: 45px;
        }

        /* --- Menu principal Desktop (taille très réduite) --- */
        .main-menu ul {
            display: flex;
            list-style: none;
            gap: 16px;
            margin: 0;
            padding: 0;
            align-items: center;
        }
        .main-menu li {
            position: relative;
        }
        .main-menu > ul > li > a {
            font-weight: 700;
            color: #1e293b;
            font-size: 11px;   /* Taille réduite à 11px */
            letter-spacing: 0.3px;
            padding: 10px 0;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
            position: relative;
        }

        /* Sous-menu Desktop (taille également réduite) */
        .main-menu .submenu {
            position: absolute;
            top: 100%;
            left: -15px;
            background: #ffffff !important;
            min-width: 200px;
            box-shadow: 0 10px 30px rgba(1, 67, 125, 0.1) !important;
            border-radius: 4px;
            padding: 6px 0 !important;
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 999;
            display: flex !important;
            flex-direction: column;
            border-top: 3px solid #01437d;
            list-style: none;
        }
        .main-menu .submenu li a {
            padding: 6px 16px !important;
            display: block !important;
            font-weight: 600 !important;
            color: #01437d !important;
            font-size: 11px !important;   /* Taille réduite à 11px */
            text-transform: uppercase;
            letter-spacing: 0.3px;
            background: transparent !important;
            text-align: left;
            position: relative;
            border-left: 0 solid #f5a623;
            transition: all 0.2s ease;
        }
        .main-menu .submenu li a:hover {
            color: #f5a623 !important;
            background: #f8fafc !important;
            border-left: 4px solid #f5a623;
            padding-left: 20px !important;
        }
        .main-menu li:hover > .submenu {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(0);
        }

        /* Effet de soulignement au survol (ligne fine) */
        .main-menu > ul > li > a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1.5px;
            background-color: #01437d;
            transition: width 0.3s ease;
        }
        .main-menu > ul > li:hover > a::after {
            width: 100%;
        }
        .main-menu > ul > li.menu-item-has-children > a::after {
            display: none;
        }
        .main-menu > ul > li.menu-item-has-children > a .line-hover {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1.5px;
            background-color: #01437d;
            transition: width 0.3s ease;
        }
        .main-menu > ul > li.menu-item-has-children:hover > a .line-hover {
            width: 100%;
        }

        /* Flèche des sous-menus */
        .main-menu > ul > li.menu-item-has-children > a i {
            font-size: 0.7rem;
            transition: transform 0.3s;
            display: inline-block;
        }
        .main-menu > ul > li.menu-item-has-children:hover > a i {
            transform: rotate(180deg);
            color: #01437d;
        }

        /* Header actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-toggle, .offcanvas-toggle {
            background: #f1f5f9;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            color: #1e293b;
            transition: all 0.2s;
        }
        .search-toggle:hover, .offcanvas-toggle:hover {
            background: #01437d;
            color: #ffffff;
        }
        .offcanvas-toggle {
            display: none;
        }

        /* Search Popup (inchangé) */
        .search-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(1, 22, 41, 0.95);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .search-popup.active {
            opacity: 1;
            visibility: visible;
        }
        .search-popup-inner {
            width: 90%;
            max-width: 600px;
        }
        .search-popup-inner form {
            width: 100%;
            background: #ffffff;
            border-radius: 50px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .search-popup-inner input {
            flex: 1;
            padding: 16px 28px;
            border: none;
            outline: none;
            font-size: 1rem;
            font-family: inherit;
        }
        .search-popup-inner button {
            background: #01437d;
            border: none;
            padding: 0 28px;
            cursor: pointer;
            color: #ffffff;
            font-size: 1.2rem;
        }
        .close-search {
            position: absolute;
            top: 30px;
            right: 30px;
            background: rgba(255,255,255,0.1);
            border: none;
            color: #ffffff;
            font-size: 1.5rem;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Offcanvas Sidebar Mobile (inchangé, tailles réduites) */
        .offcanvas-sidebar {
            position: fixed;
            top: 0;
            right: -100%;
            width: 100%;
            max-width: 340px;
            height: 100%;
            background: #ffffff;
            box-shadow: -10px 0 40px rgba(0,0,0,0.15);
            z-index: 10000;
            transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 30px 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .offcanvas-sidebar.open {
            right: 0;
        }
        .offcanvas-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(1, 22, 41, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }
        .offcanvas-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .close-offcanvas {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #f1f5f9;
            border: none;
            font-size: 1.2rem;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .offcanvas-logo img {
            max-height: 45px;
            margin-bottom: 20px;
        }
        .offcanvas-menu {
            margin: 20px 0;
            flex-grow: 1;
        }
        .offcanvas-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .offcanvas-menu li {
            border-bottom: 1px solid #f1f5f9;
        }
        .offcanvas-menu .menu-link-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }
        .offcanvas-menu a {
            color: #1e293b;
            font-weight: 700;
            font-size: 12px;
            padding: 12px 0;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .offcanvas-menu .submenu-mobile a {
            font-size: 11px;
            padding: 8px 0;
        }
        .dropdown-toggle-btn {
            background: none;
            border: none;
            font-size: 1rem;
            color: #64748b;
            cursor: pointer;
            padding: 8px;
            transition: transform 0.3s;
        }
        .menu-item-has-children.active .dropdown-toggle-btn {
            transform: rotate(180deg);
            color: #01437d;
        }
        .offcanvas-menu .submenu-mobile {
            padding-left: 12px;
            background: #f8fafc;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .offcanvas-contact-info {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }
        .offcanvas-contact-info p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.75rem;
            color: #475569;
        }

        /* Responsive */
        @media (max-width: 1150px) {
            .main-menu ul { gap: 12px; }
            .main-menu > ul > li > a { font-size: 10px; }
        }
        @media (max-width: 992px) {
            .main-menu { display: none; }
            .offcanvas-toggle { display: inline-flex; }
            .top-bar-left span:last-child { display: none; }
        }
        @media (max-width: 600px) {
            .top-bar-left { display: none; }
            .top-bar .container { justify-content: center; }
        }
    </style>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<!-- Preloader -->
<div id="pre-load">
    <div id="loader" class="loader">
        <div class="loader-container">
            <div class="loader-icon">
                <img src="<?php bloginfo('template_directory'); ?>/assets/images/logo_kdynastie.png" alt="K DYSNATIE">
            </div>
        </div>
    </div>
</div>

<!-- Curseur personnalisé -->
<div id="rs-mouse">
    <div id="cursor-ball"></div>
</div>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar-left">
            <span><i class="ri-phone-line"></i> <a href="tel:+22890000000">+228 90 00 00 00</a></span>
            <span><i class="ri-mail-line"></i> <a href="mailto:contact@kdysnatie.com">contact@kdysnatie.com</a></span>
            <span><i class="ri-time-line"></i> Lun - Sam : 8h00 - 18h00</span>
        </div>
        <div class="top-bar-right">
            <div class="social-links">
                <a href="#"><i class="ri-facebook-fill"></i></a>
                <a href="#"><i class="ri-linkedin-fill"></i></a>
                <a href="#"><i class="ri-twitter-x-fill"></i></a>
                <a href="#"><i class="ri-instagram-line"></i></a>
            </div>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn-devis">
                <i class="ri-mail-send-line"></i> Nous contacter
            </a>
        </div>
    </div>
</div>

<!-- Header Principal -->
<header class="site-header" id="mainHeader">
    <div class="container">
        <div class="header-wrapper">
            <div class="logo-area">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/logo_kdynastie.png" alt="K DYSNATIE - BTP">
                </a>
            </div>
            <nav class="main-menu">
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a></li>
                    <li class="menu-item-has-children">
                        <a href="#">Qui sommes-nous <i class="ri-arrow-down-s-line"></i><span class="line-hover"></span></a>
                        <ul class="submenu">
                            <li><a href="<?php echo esc_url(home_url('/gouvernance')); ?>">Gouvernance</a></li>
                            <li><a href="<?php echo esc_url(home_url('/presentation')); ?>">Présentation</a></li>
                             <li><a href="<?php echo esc_url(home_url('/nos-expertises')); ?>">Nos expertises</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="#">Nos activités <i class="ri-arrow-down-s-line"></i><span class="line-hover"></span></a>
                        <ul class="submenu">
                            <li><a href="<?php echo esc_url(home_url('/pistes-rurales')); ?>">Pistes rurales</a></li>
                            <li><a href="<?php echo esc_url(home_url('/assainissement')); ?>">Assainissement</a></li>
                            <li><a href="<?php echo esc_url(home_url('/construction-de-batiments')); ?>">Bâtiments</a></li>
                            <li><a href="<?php echo esc_url(home_url('/construction-de-routes')); ?>">Routes</a></li>
                        </ul>
                    </li>
                    <li><a href="<?php echo esc_url(home_url('/nos-realisations')); ?>">Nos réalisations</a></li>
                    <li><a href="<?php echo esc_url(home_url('/nos-projets-en-cours')); ?>">Projet en cours</a></li>
                    <li><a href="<?php echo esc_url(home_url('/informations-utiles-et-conseils-pratiques')); ?>">Infos utiles</a></li>
                   
                    <li><a href="<?php echo esc_url(home_url('/parc-des-engins')); ?>">Parc des engins</a></li>


                </ul>
            </nav>
            <div class="header-actions">
                <button class="search-toggle" aria-label="Rechercher"><i class="ri-search-line"></i></button>
                <button class="offcanvas-toggle" aria-label="Menu Mobile"><i class="ri-menu-line"></i></button>
            </div>
        </div>
    </div>
</header>

<!-- Search Popup -->
<div class="search-popup">
    <button class="close-search" aria-label="Fermer"><i class="ri-close-line"></i></button>
    <div class="search-popup-inner">
        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <input type="search" placeholder="Que recherchez-vous ?" value="<?php echo get_search_query(); ?>" name="s" autocomplete="off">
            <button type="submit" aria-label="Valider"><i class="ri-search-line"></i></button>
        </form>
    </div>
</div>

<!-- Offcanvas Sidebar Mobile -->
<div class="offcanvas-sidebar">
    <button class="close-offcanvas" aria-label="Fermer le menu"><i class="ri-close-line"></i></button>
    <div class="offcanvas-logo">
        <img src="<?php bloginfo('template_directory'); ?>/assets/images/logo_kdynastie.png" alt="K DYSNATIE">
    </div>
    <nav class="offcanvas-menu">
        <ul>
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a></li>
            <li class="menu-item-has-children">
                <div class="menu-link-wrapper">
                    <a href="#">Qui sommes-nous</a>
                    <button class="dropdown-toggle-btn" aria-label="Déployer"><i class="ri-arrow-down-s-line"></i></button>
                </div>
                <ul class="submenu-mobile">
                    <li><a href="<?php echo esc_url(home_url('/gouvernance')); ?>">Gouvernance</a></li>
                    <li><a href="<?php echo esc_url(home_url('/presentation')); ?>">Présentation</a></li>
                </ul>
            </li>
            <li class="menu-item-has-children">
                <div class="menu-link-wrapper">
                    <a href="#">Nos activités</a>
                    <button class="dropdown-toggle-btn" aria-label="Déployer"><i class="ri-arrow-down-s-line"></i></button>
                </div>
                <ul class="submenu-mobile">
                    <li><a href="<?php echo esc_url(home_url('/pistes-rurales')); ?>">Pistes rurales</a></li>
                    <li><a href="<?php echo esc_url(home_url('/assainissement')); ?>">Assainissement</a></li>
                    <li><a href="<?php echo esc_url(home_url('/construction-de-batiments')); ?>">Bâtiments</a></li>
                    <li><a href="<?php echo esc_url(home_url('/construction-de-routes')); ?>">Routes</a></li>
                </ul>
            </li>
            <li><a href="<?php echo esc_url(home_url('/nos-realisations')); ?>">Nos réalisations</a></li>
            <li><a href="<?php echo esc_url(home_url('/nos-projets-en-cours')); ?>">Projet en cours</a></li>
            <li><a href="<?php echo esc_url(home_url('/informations-utiles-et-conseils-pratiques')); ?>">Infos utiles</a></li>
            <li><a href="<?php echo esc_url(home_url('/nos-expertises')); ?>">Nos expertises</a></li>
            <li><a href="<?php echo esc_url(home_url('/parc-des-engins')); ?>">Parc des engins</a></li>

        </ul>
    </nav>
    <div class="offcanvas-contact-info">
        <p><i class="ri-phone-line"></i> +228 90 00 00 00</p>
        <p><i class="ri-mail-line"></i> contact@kdysnatie.com</p>
        <p><i class="ri-map-pin-line"></i> Lomé, Togo</p>
    </div>
</div>
<div class="offcanvas-overlay"></div>

<!-- Scripts (inchangés) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sticky Header
        const header = document.getElementById('mainHeader');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 30) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Search Popup
        const searchToggle = document.querySelector('.search-toggle');
        const searchPopup = document.querySelector('.search-popup');
        const closeSearch = document.querySelector('.close-search');
        if (searchToggle && searchPopup) {
            searchToggle.addEventListener('click', function() {
                searchPopup.classList.add('active');
            });
            closeSearch.addEventListener('click', function() {
                searchPopup.classList.remove('active');
            });
        }

        // Offcanvas Mobile Menu
        const offcanvasToggle = document.querySelector('.offcanvas-toggle');
        const offcanvasSidebar = document.querySelector('.offcanvas-sidebar');
        const offcanvasOverlay = document.querySelector('.offcanvas-overlay');
        const closeOffcanvas = document.querySelector('.close-offcanvas');

        if (offcanvasToggle && offcanvasSidebar) {
            offcanvasToggle.addEventListener('click', function() {
                offcanvasSidebar.classList.add('open');
                offcanvasOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            const closeOffcanvasFn = function() {
                offcanvasSidebar.classList.remove('open');
                offcanvasOverlay.classList.remove('active');
                document.body.style.overflow = '';
            };
            closeOffcanvas.addEventListener('click', closeOffcanvasFn);
            offcanvasOverlay.addEventListener('click', closeOffcanvasFn);
        }

        // Accordéon Mobile
        const dropdownButtons = document.querySelectorAll('.dropdown-toggle-btn');
        dropdownButtons.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const parentLi = this.closest('.menu-item-has-children');
                const submenu = parentLi.querySelector('.submenu-mobile');

                if (parentLi.classList.contains('active')) {
                    submenu.style.maxHeight = null;
                    parentLi.classList.remove('active');
                } else {
                    document.querySelectorAll('.menu-item-has-children').forEach(function(item) {
                        item.classList.remove('active');
                        const sub = item.querySelector('.submenu-mobile');
                        if(sub) sub.style.maxHeight = null;
                    });
                    parentLi.classList.add('active');
                    submenu.style.maxHeight = submenu.scrollHeight + "px";
                }
            });
        });
    });
</script>