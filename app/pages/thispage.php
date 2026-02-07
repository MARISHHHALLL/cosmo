<?php
/**
 * Template Name: Index
 */
?>
<?php get_header(); ?>

<?php get_template_part('partials/navbar'); ?>

<div class="body-wrapper">    
    
    <!-- HEADER AREA START (header-5) -->
    <header class="ltn__header-area ltn__header-5 ltn__header-logo-and-mobile-menu-in-mobile--- ltn__header-logo-and-mobile-menu--- ltn__header-transparent gradient-color-4---">
        <!-- ltn__header-top-area start -->
        <div class="ltn__header-top-area border-bottom top-area-color-white---">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="ltn__top-bar-menu">
                            <ul>
                                <li><a href="mailto:info@webmail.com"><i class="icon-mail"></i> info@webmail.com</a></li>
                                <li><a href="#"><i class="icon-placeholder"></i> 15/A, Nest Tower, NYC</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="top-bar-right text-end">
                            <div class="ltn__top-bar-menu cosmo-account-cart">
                                <ul>
                                    <li><a href="<?php echo esc_url( home_url( '/mon-compte' ) ); ?>" class="cosmo-top-link">Mon compte</a></li>
                                    <li><a href="<?php echo esc_url( home_url( '/panier' ) ); ?>" class="cosmo-top-link">Panier</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ltn__header-top-area end -->
        <!-- ltn__header-middle-area start -->
        <div class="ltn__header-middle-area ltn__logo-right-menu-option ltn__header-row-bg-white ltn__header-padding ltn__header-sticky ltn__sticky-bg-white">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="site-logo-wrap">
                            <div class="site-logo" style="width: 100px; height: 100px;">
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/logo.png" alt="Logo"></a>
                            </div>
                            <div class="get-support clearfix d-none">
                                <div class="get-support-icon">
                                    <i class="icon-call"></i>
                                </div>
                                <div class="get-support-info">
                                    <h6>Get Support</h6>
                                    <h4><a href="tel:+123456789">123-456-789-10</a></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col header-menu-column menu-color-white---">
                        
                    </div>
                    <div class="col--- ltn__header-options ltn__header-options-2 mb-sm-20">
                        <!-- header-search-1 -->
                        <div class="header-menu d-none d-xl-block">
                            <nav>
                                <div class="ltn__main-menu cosmo-main-menu">
                                    <ul style="display: flex; justify-content: center; align-items: center;flex-direction: row;width: 100%; gap:0px !important;">
                                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/qui-sommes-nous' ) ); ?>">Qui sommes-nous ?</a></li>
                                        <li class="menu-icon cosmo-menu-highlight"><a href="<?php echo esc_url( home_url( '/specialites-medicales' ) ); ?>">Spécialités médicales</a>
                                            <ul class="sub-menu">
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/medecine-generale' ) ); ?>">Médecine générale</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/chirurgie' ) ); ?>">Chirurgie</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/gynecologie' ) ); ?>">Gynécologie</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/dentaire' ) ); ?>">Dentaire</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/urologie' ) ); ?>">Urologie</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/pediatrie' ) ); ?>">Pédiatrie</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/pneumologie' ) ); ?>">Pneumologie</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/endocrinologie' ) ); ?>">Endocrinologie</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/specialites/cardiologie' ) ); ?>">Cardiologie</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-icon cosmo-menu-highlight"><a href="<?php echo esc_url( home_url( '/dispositifs-medicaux' ) ); ?>">Dispositifs médicaux</a>
                                            <ul class="sub-menu">
                                                <li><a href="<?php echo esc_url( home_url( '/dispositifs/soins' ) ); ?>">Soins</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/dispositifs/hygiene-medicale' ) ); ?>">Hygiène médicale</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/dispositifs/drainage' ) ); ?>">Dispositifs de drainage</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/dispositifs/chirurgie-sutures' ) ); ?>">Chirurgie et sutures</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/dispositifs/seringues' ) ); ?>">Seringues</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/dispositifs/surveillance-medicale' ) ); ?>">Surveillance médicale</a></li>
                                                <li><a href="<?php echo esc_url( home_url( '/dispositifs/posture' ) ); ?>">Posture</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                        <div class="header-search-wrap">
                            <div class="header-search-1">
                                <div class="search-icon">
                                    <span class="cosmo-header-icon for-search-show" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" class="cosmo-icon cosmo-icon--search" focusable="false" aria-hidden="true">
                                            <circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"></circle>
                                            <line x1="16.65" y1="16.65" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                        </svg>
                                    </span>
                                    <span class="cosmo-header-icon for-search-close" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" class="cosmo-icon cosmo-icon--close" focusable="false" aria-hidden="true">
                                            <line x1="5" y1="5" x2="19" y2="19" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                            <line x1="19" y1="5" x2="5" y2="19" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            <div class="header-search-1-form">
                                <form id="#" method="get"  action="#">
                                    <input type="text" name="search" value="" placeholder="Search here..."/>
                                    <button type="submit">
                                        <span><i class="icon-search"></i></span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <!-- user-menu (Mon compte dropdown) -->
                        <div class="ltn__drop-menu user-menu">
                            <ul>
                                <li>
                                    <a style="display: flex; align-items: center; justify-content: center;" href="<?php echo esc_url( home_url( '/mon-compte' ) ); ?>">
                                        <span class="cosmo-header-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" class="cosmo-icon cosmo-icon--menu" focusable="false" aria-hidden="true">
                                                <line x1="4" y1="7" x2="20" y2="7" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                                <line x1="4" y1="12" x2="20" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                                <line x1="4" y1="17" x2="20" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                            </svg>
                                        </span>
                                    </a>
                                    <ul class="cosmo-account-submenu">
                                        <li><a href="<?php echo esc_url( home_url( '/inscription' ) ); ?>">Inscription</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/connexion' ) ); ?>">Connexion</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/mot-de-passe-oublie' ) ); ?>">Mot de passe oublié</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/mon-compte' ) ); ?>">Compte</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/mon-compte/profil' ) ); ?>">Profil</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/mon-compte/commandes' ) ); ?>">Commandes</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/panier' ) ); ?>">Panier</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/commande' ) ); ?>">Commande</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/paiement' ) ); ?>">Paiement</a></li>
                                        <li><a href="<?php echo esc_url( home_url( '/confirmation' ) ); ?>">Confirmation</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <!-- mini-cart (Panier) -->
                        <div class="mini-cart-icon">
                            <a href="<?php echo esc_url( home_url( '/panier' ) ); ?>">
                                <span class="cosmo-header-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" class="cosmo-icon cosmo-icon--cart" focusable="false" aria-hidden="true">
                                        <circle cx="9" cy="20" r="1.5" fill="currentColor"></circle>
                                        <circle cx="17" cy="20" r="1.5" fill="currentColor"></circle>
                                        <path d="M3 4h2l2.2 9.5a2 2 0 0 0 2 1.5h7.6a2 2 0 0 0 1.9-1.4l1.7-6.1H7.1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                                <sup>2</sup>
                            </a>
                        </div>
                        <!-- mini-cart -->
                        <!-- Mobile Menu Button -->
                        <div class="mobile-menu-toggle d-xl-none">
                            <a href="#ltn__utilize-mobile-menu" class="ltn__utilize-toggle">
                                <svg viewBox="0 0 800 600">
                                    <path d="M300,220 C300,220 520,220 540,220 C740,220 640,540 520,420 C440,340 300,200 300,200" id="top"></path>
                                    <path d="M300,320 L540,320" id="middle"></path>
                                    <path d="M300,210 C300,210 520,210 540,210 C740,210 640,530 520,410 C440,330 300,190 300,190" id="bottom" transform="translate(480, 320) scale(1, -1) translate(-480, -318) "></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ltn__header-middle-area end -->
    </header>
    <!-- HEADER AREA END -->
    <div class="ltn__slider-area ltn__slider-3 section-bg-1">
        <div class="ltn__slide-one-active slick-slide-arrow-1 slick-slide-dots-1">
            <?php $hero_bg = esc_url( get_template_directory_uri() ) . '/img/banner/hero.jpg'; ?>
            <div class="ltn__slide-item ltn__slide-item-2 ltn__slide-item-3-normal--- ltn__slide-item-3 bg-image bg-image-bottom bg-overlay-black-60" data-bs-bg="<?php echo $hero_bg; ?>" style="background-image: url('<?php echo $hero_bg; ?>');">
                <div class="ltn__slide-item-inner text-center">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 align-self-center">
                                <div class="slide-item-info">
                                    <div class="slide-item-info-inner ltn__slide-animation flex flex-row justify-center">
                                        <h6 class="slide-sub-title white-color--- animated">
                                            <span aria-hidden="true">
                                                <svg viewBox="0 0 24 24" class="cosmo-inline-icon" focusable="false" aria-hidden="true">
                                                    <line x1="3" y1="21" x2="9" y2="15" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                                    <line x1="15" y1="9" x2="21" y2="3" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                                    <rect x="9" y="6" width="4" height="8" rx="1" fill="none" stroke="currentColor" stroke-width="2" transform="rotate(45 11 10)"></rect>
                                                    <line x1="12.5" y1="11.5" x2="16" y2="8" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                                </svg>
                                            </span>
                                            Cosmo Churgie
                                        </h6>
                                        <h1 class="slide-title animated">Votre fournisseur de dispositifs medicaux<br>professionnels au Maroc</h1>
                                        <div class="slide-brief animated">
                                            <p>Cosmo Churgie accompagne les professionnels de sante depuis plus de 15 ans dans l'approvisionnement en dispositifs medicaux au Maroc.</p>
                                        </div>
                                        <div class="btn-wrapper animated">
                                            <a href="/boutique" class="theme-btn-1 btn btn-effect-1">Boutique</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ltn__about-us-area pt-70 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center">
                    <div class="about-us-info-wrap">
                        <div class="section-title-area ltn__section-title-2--- mb-25">
                            <h2 class="section-title">Notre stock local garantit une livraison rapide</h2>
                            <p>Notre stock local garantit une livraison rapide pour les cliniques, hopitaux, cabinets medicaux et laboratoires. Chaque dispositif medical respecte les exigences reglementaires. Nous proposons une large gamme de dispositifs medicaux steriles, dispositifs medicaux implantables et equipements medicaux conformes aux directives de qualite.</p>
                        </div>
                        <div class="btn-wrapper">
                            <a href="/boutique" class="theme-btn-1 btn btn-effect-1">Boutique</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 align-self-center">
                    <div class="about-us-img-wrap about-img-right">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/banner/home-2.jpg" alt="Dispositifs medicaux">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ltn__about-us-area section-bg-1 pt-70 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center order-lg-2">
                    <div class="about-us-info-wrap">
                        <div class="section-title-area ltn__section-title-2--- mb-25">
                            <h2 class="section-title">Notre catalogue de produits</h2>
                            <p>Decouvrez notre gamme de produits medicaux pour toutes les specialites. Notre catalogue inclut egalement les dispositifs medicaux implantables actifs, le materiel de sterilisation, les aides techniques, les fauteuils roulants et le mobilier medical. Chaque produit medical dispose de fiches techniques detaillees avec documentation du fabricant de dispositifs medicaux.</p>
                        </div>
                        <div class="btn-wrapper">
                            <a href="/produits" class="theme-btn-1 btn btn-effect-1">Voir tous les produits</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 align-self-center order-lg-1">
                    <div class="about-us-img-wrap about-img-left">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/banner/home-3.jpg" alt="Catalogue medical">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ltn__about-us-area pt-70 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center">
                    <div class="about-us-info-wrap">
                        <div class="section-title-area ltn__section-title-2--- mb-25">
                            <h2 class="section-title">Un engagement envers la qualite medicale</h2>
                            <p>Chaque dispositif medical fait l'objet d'une evaluation clinique approfondie et d'essais cliniques documentes. Notre systeme de management de la qualite garantit le respect des exigences essentielles et du code de la sante publique.</p>
                            <p>Les professionnels de sante beneficient d'une tracabilite complete depuis la premiere mise sur le marche. Les dispositifs steriles sont conditionnes selon les exigences reglementaires avec un etiquetage conforme et declaration de conformite.</p>
                        </div>
                        <div class="btn-wrapper">
                            <a href="/magasin" class="theme-btn-1 btn btn-effect-1">Notre magasin</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 align-self-center">
                    <div class="about-us-img-wrap about-img-right">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/service/service-1.jpg" alt="Qualite medicale">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ltn__about-us-area section-bg-1 pt-70 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center order-lg-2">
                    <div class="about-us-info-wrap">
                        <div class="section-title-area ltn__section-title-2--- mb-25">
                            <h2 class="section-title">Comment commander chez Cosmo Churgie</h2>
                            <p>Creez facilement votre compte et explorez notre catalogue de dispositifs medicaux, puis selectionnez les produits de sante dont vous avez besoin en indiquant les quantites souhaitees. Finalisez ensuite votre commande grace a un paiement securise ou en sollicitant un devis personnalise.</p>
                            <p>Notre equipe commerciale, disponible du lundi au vendredi, vous accompagne et vous conseille, et apres validation, votre commande est expediee sous 24 a 72 heures directement vers votre cabinet medical ou votre etablissement de sante.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 align-self-center order-lg-1">
                    <div class="about-us-img-wrap about-img-left">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/others/command.jpg" alt="Commande medicale">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ltn__feature-area pt-70 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area ltn__section-title-2--- text-center mb-40">
                        <h2 class="section-title">Pourquoi choisir notre entreprise d'equipements medicaux</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="ltn__feature-item ltn__feature-item-8 text-center">
                        <div class="ltn__feature-info">
                            <h3>Stock local et livraison express</h3>
                            <p>Notre entrepot stocke plusieurs references de dispositifs medicaux. Cette proximite permet une livraison rapide sur tout le Maroc. Les professionnels de sante peuvent compter sur la disponibilite permanente des dispositifs medicaux essentiels.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="ltn__feature-item ltn__feature-item-8 text-center">
                        <div class="ltn__feature-info">
                            <h3>Expertise technique et conseil personnalise</h3>
                            <p>Notre equipe technique maitrise les specifications des dispositifs medicaux steriles, implants medicaux, protheses mammaires et materiel medical specialise. Nous accompagnons les pharmaciens, infirmiers, chirurgiens et medecins dans le choix des dispositifs adaptes.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="ltn__feature-item ltn__feature-item-8 text-center">
                        <div class="ltn__feature-info">
                            <h3>Conformite et tracabilite garanties</h3>
                            <p>La distribution des dispositifs medicaux s'inscrit dans un cadre reglementaire visant a assurer leur conformite et leur tracabilite tout au long de la chaine, du fabricant jusqu'au professionnel de sante.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ltn__about-us-area section-bg-1 pt-70 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center">
                    <div class="about-us-info-wrap">
                        <div class="section-title-area ltn__section-title-2--- mb-25">
                            <h2 class="section-title">Une livraison dans les quatre coins du pays</h2>
                            <p>Cosmo Churgie dessert l'ensemble du territoire marocain depuis Casablanca. Nos clients sont des cabinets medicaux, cliniques privees, hopitaux publics, centres de dialyse, laboratoires de biologie, officines pharmaceutiques et etablissements de sante.</p>
                            <p>Nous livrons des dispositifs medicaux dans les principales villes avec des delais optimises. Les professionnels beneficient d'un service client dedie et d'un suivi personnalise. Notre presence locale facilite les echanges et l'approvisionnement regulier en fournitures medicales.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 align-self-center">
                    <div class="about-us-img-wrap about-img-right">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/service/9.jpg" alt="Livraison medicale">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ltn__about-us-area pt-70 pb-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center order-lg-2">
                    <div class="about-us-info-wrap">
                        <div class="section-title-area ltn__section-title-2--- mb-25">
                            <h2 class="section-title">Contactez-nous pour vos besoins en dispositifs medicaux</h2>
                            <p>Besoin d'un devis ou d'informations techniques sur nos dispositifs medicaux ? Notre equipe vous accompagne dans la selection des dispositifs adaptes a votre specialite. Que vous recherchiez du materiel de chirurgie, des consommables pour soins intensifs, des dispositifs de surveillance medicale ou du materiel medical d'orthopedie, nos experts vous orientent vers les meilleures solutions.</p>
                            <p>Contactez-nous par telephone, e-mail ou via notre formulaire en ligne. Rejoignez les centaines de professionnels de sante qui nous font confiance.</p>
                        </div>
                        <div class="btn-wrapper">
                            <a href="/contact" class="theme-btn-1 btn btn-effect-1">Nous contacter</a>
                        </div>
                        <div class="mt-20">
                            <a href="/materiel-medical/qui-sommes-nous" class="ltn__secondary-color">materiel medical /qui-sommes-nous</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 align-self-center order-lg-1">
                    <div class="about-us-img-wrap about-img-left">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/service/10.jpg" alt="Contact medical">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_template_part('partials/foot'); ?>

<?php get_footer(); ?>

