<?php
/**
 * Template Name: Qui sommes-nous
 */
$page_title = 'Qui sommes-nous';
$hero_bg = esc_url( get_template_directory_uri() ) . '/img/bg/14.jpg';
$about_image = esc_url( get_template_directory_uri() ) . '/img/others/about.jpg';
$cta_bg = esc_url( get_template_directory_uri() ) . '/img/bg/25.jpg';
$feature_icon_1 = esc_url( get_template_directory_uri() ) . '/img/icons/icon-img/24.png';
$feature_icon_2 = esc_url( get_template_directory_uri() ) . '/img/icons/icon-img/25.png';
$feature_icon_3 = esc_url( get_template_directory_uri() ) . '/img/icons/icon-img/26.png';
$cta_link = esc_url( home_url( '/contact' ) );

get_header();
get_template_part('partials/navbar');
?>

<div class="body-wrapper">
    <?php include get_template_directory() . '/pages/_shared-header.php'; ?>

    <!-- BREADCRUMB AREA START -->
    <div class="ltn__breadcrumb-area text-left bg-overlay-white-30 bg-image" data-bs-bg="<?php echo $hero_bg; ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="ltn__breadcrumb-inner">
                        <h1 class="page-title"><?php echo esc_html( $page_title ); ?></h1>
                        <div class="ltn__breadcrumb-list">
                            <ul>
                                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="ltn__secondary-color">
                                    <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; display: inline-block; vertical-align: middle; margin-right: 4px;" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                    </svg>
                                </span> Accueil</a></li>
                                <li><?php echo esc_html( $page_title ); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- BREADCRUMB AREA END -->

    <!-- ABOUT US AREA START -->
    <div class="ltn__about-us-area pt-25--- pb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center">
                    <div class="about-us-img-wrap about-img-left">
                        <img src="<?php echo $about_image; ?>" alt="Equipe Cosmo Churgie">
                    </div>
                </div>
                <div class="col-lg-6 align-self-center">
                    <div class="about-us-info-wrap">
                        <div class="section-title-area ltn__section-title-2--- mb-30">
                            <h1 class="section-title">Votre expert en matériel médical professionnel au Maroc</h1>
                            <p>Cosmo Churgie est un distributeur spécialisé dans la vente de matériel médical au Maroc pour professionnels de santé. Nous proposons une large gamme de matériel médical et paramédical destiné aux cabinets médicaux, cliniques, hôpitaux et établissements de santé. Notre expertise couvre les équipements médicaux, les consommables médicaux, le matériel médico chirurgical et les dispositifs médicaux réglementés. Basés à Casablanca, nous assurons un service de livraison rapide sur l'ensemble du territoire marocain avec un stock local permanent.</p>
                        </div>
                        <div class="btn-wrapper animated">
                            <a href="<?php echo $cta_link; ?>" class="theme-btn-1 btn btn-effect-1 text-uppercase">Contacter notre entreprise</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ABOUT US AREA END -->

    <!-- EXPERIENCE AREA START -->
    <div class="ltn__call-to-action-area section-bg-1 bg-image bg-overlay-black-70 pt-90 pb-90" data-bs-bg="<?php echo $cta_bg; ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-10">
                    <div class="call-to-action-inner text-color-white---">
                        <div class="section-title-area ltn__section-title-2---">
                            <h2 class="section-title text-white">Plus de 15 ans d'expertise en fournitures médicales</h2>
                            <p style="color: #ffffff80;">Notre entreprise s'est imposée comme un acteur majeur dans la distribution de matériel médical. Notre parcours témoigne d'une connaissance approfondie des besoins des professionnels de santé. Nous avons développé une expertise reconnue dans les dispositifs médicaux, le matériel de diagnostic, l'instrumentation chirurgicale et les fournitures médicales pour diverses spécialités.</p>
                            <p style="color: #ffffff80;">Spécialisée dans la vente des instruments médicaux et de matériels médicaux, nous avons élargi notre gamme de produits pour répondre aux évolutions des pratiques médicales. Notre catalogue inclut aujourd'hui du matériel professionnel pour la cardiologie, la gynécologie, la dermatologie, l'orthopédie, le dentaire, la réanimation et bien d'autres domaines.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- EXPERIENCE AREA END -->

    <!-- COMMITMENTS AREA START -->
    <div class="ltn__about-us-area pt-60 pb-60">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area ltn__section-title-2---">
                        <h2 class="section-title">Nos engagements pour les professionnels de santé</h2>
                    </div>
                    <p>Nos valeurs reposent sur la fiabilité, la réactivité, l’expertise technique et la qualité du service client. Nous garantissons la disponibilité du matériel médical essentiel grâce à un stock local, avec des équipements conformes aux normes. Un technicien de santé assure un accompagnement personnalisé, du choix de produits jusqu’à la livraison en toute sécurité. Grâce à une équipe expérimentée maîtrisant les spécificités du matériel paramédical, des consommables stériles, du matériel orthopédique et des dispositifs médicaux réglementés, nous accompagnons et conseillons nos clients dans leurs choix.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- COMMITMENTS AREA END -->

    <!-- SERVICES AREA START -->
    <div class="ltn__feature-area pt-90 pb-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area ltn__section-title-2--- text-center">
                        <h2 class="section-title">Des services dédiés aux cabinets médicaux et établissements de santé</h2>
                    </div>
                </div>
            </div>
            <div class="row ltn__custom-gutter">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="ltn__feature-item ltn__feature-item-6 text-center">
                        <div class="ltn__feature-icon">
                            <img src="<?php echo $feature_icon_1; ?>" alt="">
                        </div>
                        <div class="ltn__feature-info">
                            <h3>Conseil technique</h3>
                            <p>Notre équipe accompagne les professionnels de santé dans le choix du matériel médical adapté à leur spécialité. Nous recommandons des équipements fiables (diagnostic, médico-chirurgical, aides techniques, orthopédie, maintien à domicile).</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="ltn__feature-item ltn__feature-item-6 text-center active">
                        <div class="ltn__feature-icon">
                            <img src="<?php echo $feature_icon_2; ?>" alt="">
                        </div>
                        <div class="ltn__feature-info">
                            <h3>SAV réactif</h3>
                            <p>Notre service après-vente assure le suivi, l’entretien et le dépannage du matériel médical. En cas de besoin, nous intervenons rapidement et proposons des solutions de remplacement afin de garantir la continuité des soins, avec un contact direct du lundi au vendredi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="ltn__feature-item ltn__feature-item-6 text-center">
                        <div class="ltn__feature-icon">
                            <img src="<?php echo $feature_icon_3; ?>" alt="">
                        </div>
                        <div class="ltn__feature-info">
                            <h3>Livraison rapide</h3>
                            <p>Nous livrons partout sous 24 à 72h. Matériel médical, consommables et équipements lourds sont acheminés vers cabinets, cliniques, hôpitaux et domiciles, avec une prise en charge adaptée aux urgences et aux commandes volumineuses.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SERVICES AREA END -->

    <!-- RANGE AREA START -->
    <div class="ltn__about-us-area pt-60 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area ltn__section-title-2---">
                        <h2 class="section-title">Large gamme de matériel médical et paramédical</h2>
                    </div>
                    <p>Vous êtes un professionnel de santé ? Vous souhaitez entamer l’achat de matériel nécessaire à votre expertise ? Vous cherchez un matériel adapté pour le diagnostic médical ou un dispositif médical de protection ? Quel que soit votre besoin, notre magasin de matériel médical vous propose un large choix de produits et d’appareils médicaux couvrant toutes les spécialités médicales.</p>
                    <p>Pour les professionnels et particuliers, notre équipement médical est conforme aux normes en vigueur, certifié et proposé à des tarifs compétitifs adaptés aux budgets des professionnels. Rejoignez les nombreux médecins généralistes, infirmières, kinésithérapeutes, pharmaciens et établissements qui nous font confiance pour leur approvisionnement en matériel médical et <a href="<?php echo esc_url( home_url( '/medecine-generale' ) ); ?>">consommable médical</a>.</p>
                    <div class="btn-wrapper animated mt-20">
                        <a href="<?php echo esc_url( home_url( '/boutique' ) ); ?>" class="theme-btn-1 btn btn-effect-1 text-uppercase">Visiter notre boutique</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- RANGE AREA END -->
</div>

<?php get_template_part('partials/foot'); ?>

<?php get_footer(); ?>
