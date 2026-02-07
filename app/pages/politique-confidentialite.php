<?php
/**
 * Template Name: Politique de Confidentialité
 */
$page_title = 'Politique de Confidentialité';
$hero_bg = esc_url( get_template_directory_uri() ) . '/img/bg/14.jpg';
$cta_bg = esc_url( get_template_directory_uri() ) . '/img/bg/1.jpg';
$cta_link = esc_url( home_url( '/boutique' ) );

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
                                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="ltn__secondary-color"><i class="fas fa-home"></i></span> Accueil</a></li>
                                <li><?php echo esc_html( $page_title ); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- BREADCRUMB AREA END -->

    <!-- PRIVACY POLICY AREA START -->
    <div class="ltn__checkout-area mb-105">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="legal-mentions-content">
                        <!-- Main Title -->
                        <h1 class="legal-mentions-title">cosmo-chirurgie.ma - Politique de confidentialité</h1>
                        <p class="word-count-placeholder">(NBR mots)</p>

                        <!-- Introduction Section -->
                        <div class="legal-section mt-50">
                            <p class="legal-intro-text">
                                La présente politique de confidentialité décrit la manière dont Cosmo Churgie collecte, utilise et protège les informations personnelles que vous nous fournissez lors de l'utilisation de notre site web cosmo-chirurgie.ma. Nous nous engageons à respecter votre vie privée et à protéger vos données personnelles conformément à la législation marocaine en vigueur, notamment la loi 09-08 relative à la protection des personnes physiques à l'égard du traitement des données à caractère personnel.
                            </p>
                        </div>

                        <!-- Data Collection Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">1. Collecte des données personnelles</h2>
                            <div class="legal-content-text">
                                <p>Nous collectons les informations suivantes lorsque vous utilisez notre site :</p>
                                <ul class="legal-list">
                                    <li><strong>Informations d'identification :</strong> nom, prénom, adresse email, numéro de téléphone, adresse postale</li>
                                    <li><strong>Informations de commande :</strong> historique des commandes, produits achetés, montants des transactions</li>
                                    <li><strong>Informations techniques :</strong> adresse IP, type de navigateur, pages visitées, durée de visite</li>
                                    <li><strong>Informations de paiement :</strong> les données de paiement sont traitées de manière sécurisée par nos prestataires de paiement certifiés (Payzone, CMI)</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Data Usage Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">2. Utilisation des données personnelles</h2>
                            <div class="legal-content-text">
                                <p>Vos données personnelles sont utilisées pour :</p>
                                <ul class="legal-list">
                                    <li>Traiter et gérer vos commandes</li>
                                    <li>Vous contacter concernant votre commande ou votre compte</li>
                                    <li>Vous envoyer des communications marketing (avec votre consentement)</li>
                                    <li>Améliorer nos services et votre expérience utilisateur</li>
                                    <li>Respecter nos obligations légales et réglementaires</li>
                                    <li>Prévenir la fraude et assurer la sécurité de notre site</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Data Protection Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">3. Protection des données</h2>
                            <div class="legal-content-text">
                                <p>
                                    Nous mettons en œuvre des mesures techniques et organisationnelles appropriées pour protéger vos données personnelles contre tout accès non autorisé, perte, destruction ou altération. Toutes les transactions financières sont cryptées à l'aide de la technologie SSL (Secure Socket Layer). Vos données sont stockées sur des serveurs sécurisés et ne sont accessibles qu'au personnel autorisé.
                                </p>
                            </div>
                        </div>

                        <!-- Data Sharing Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">4. Partage des données</h2>
                            <div class="legal-content-text">
                                <p>Nous ne vendons, ne louons ni ne partageons vos données personnelles avec des tiers, sauf dans les cas suivants :</p>
                                <ul class="legal-list">
                                    <li>Avec votre consentement explicite</li>
                                    <li>Avec nos prestataires de services (transporteurs, prestataires de paiement) dans le cadre de l'exécution de votre commande</li>
                                    <li>Pour respecter une obligation légale ou une décision judiciaire</li>
                                    <li>Pour protéger nos droits, notre propriété ou notre sécurité</li>
                                </ul>
                            </div>
                        </div>

                        <!-- User Rights Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">5. Vos droits</h2>
                            <div class="legal-content-text">
                                <p>Conformément à la législation marocaine, vous disposez des droits suivants :</p>
                                <ul class="legal-list">
                                    <li><strong>Droit d'accès :</strong> vous pouvez demander l'accès à vos données personnelles</li>
                                    <li><strong>Droit de rectification :</strong> vous pouvez demander la correction de vos données inexactes</li>
                                    <li><strong>Droit à l'effacement :</strong> vous pouvez demander la suppression de vos données</li>
                                    <li><strong>Droit d'opposition :</strong> vous pouvez vous opposer au traitement de vos données</li>
                                    <li><strong>Droit à la portabilité :</strong> vous pouvez demander la récupération de vos données dans un format structuré</li>
                                    <li><strong>Droit de retirer votre consentement :</strong> vous pouvez retirer votre consentement à tout moment</li>
                                </ul>
                                <p class="mt-20">
                                    Pour exercer ces droits, vous pouvez nous contacter à l'adresse email : <a href="mailto:contact@cosmo-chirurgie.ma" class="legal-link">contact@cosmo-chirurgie.ma</a> ou par courrier à l'adresse : LOT EL MASSARA, RUE 160, N 30, HAY INARA, CASABLANCA.
                                </p>
                            </div>
                        </div>

                        <!-- Cookies Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">6. Cookies</h2>
                            <div class="legal-content-text">
                                <p>
                                    Notre site utilise des cookies pour améliorer votre expérience de navigation. Les cookies sont de petits fichiers texte stockés sur votre appareil. Vous pouvez configurer votre navigateur pour refuser les cookies, mais cela peut affecter certaines fonctionnalités du site.
                                </p>
                            </div>
                        </div>

                        <!-- Data Retention Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">7. Conservation des données</h2>
                            <div class="legal-content-text">
                                <p>
                                    Nous conservons vos données personnelles aussi longtemps que nécessaire pour les finalités pour lesquelles elles ont été collectées, ou conformément aux obligations légales. Les données de commande sont conservées pendant une durée de 10 ans conformément aux obligations comptables et fiscales marocaines.
                                </p>
                            </div>
                        </div>

                        <!-- Policy Updates Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">8. Modifications de la politique</h2>
                            <div class="legal-content-text">
                                <p>
                                    Nous nous réservons le droit de modifier la présente politique de confidentialité à tout moment. Toute modification sera publiée sur cette page avec une date de mise à jour. Nous vous encourageons à consulter régulièrement cette page pour rester informé de nos pratiques en matière de protection des données.
                                </p>
                                <p class="mt-20">
                                    <strong>Dernière mise à jour :</strong> <?php echo date('d F Y'); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Contact Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">9. Contact</h2>
                            <div class="legal-content-text">
                                <p>
                                    Pour toute question concernant cette politique de confidentialité ou le traitement de vos données personnelles, vous pouvez nous contacter :
                                </p>
                                <div class="legal-contact-info mt-20">
                                    <p><strong>Cosmo Churgie</strong></p>
                                    <p>LOT EL MASSARA, RUE 160, N 30, HAY INARA, CASABLANCA</p>
                                    <p>Email : <a href="mailto:contact@cosmo-chirurgie.ma" class="legal-link">contact@cosmo-chirurgie.ma</a></p>
                                    <p>Téléphone : +212 XXX XXX XXX</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- PRIVACY POLICY AREA END -->

    <!-- CALL TO ACTION START (call-to-action-6) -->
    <div class="ltn__call-to-action-area call-to-action-6 before-bg-bottom" data-bs-bg="<?php echo $cta_bg; ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="call-to-action-inner call-to-action-inner-6 ltn__secondary-bg position-relative text-center---">
                        <div class="coll-to-info text-color-white">
                            <h1>Achetez des masques médicaux jetables <br> pour protéger vos proches</h1>
                        </div>
                        <div class="btn-wrapper">
                            <a class="btn btn-effect-3 btn-white" href="<?php echo $cta_link; ?>">Explorer les Produits <i class="icon-next"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CALL TO ACTION END -->
</div>

<?php get_template_part('partials/foot'); ?>

<style>
.legal-mentions-content {
    background-color: var(--white);
    padding: 60px 50px;
    border: 2px solid var(--border-color-9);
}

.legal-mentions-title {
    font-size: 36px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin-bottom: 10px;
    font-family: var(--primary-font);
    border-bottom: 3px solid var(--ltn__secondary-color);
    padding-bottom: 20px;
}

.word-count-placeholder {
    font-size: 14px;
    color: var(--ltn__secondary-color);
    font-style: italic;
    margin-bottom: 30px;
    padding-left: 5px;
}

.legal-section {
    margin-bottom: 40px;
}

.legal-section-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin-bottom: 20px;
    font-family: var(--primary-font);
    padding-bottom: 10px;
    border-bottom: 2px solid var(--border-color-9);
}

.legal-intro-text,
.legal-content-text {
    font-size: 16px;
    color: var(--ltn__paragraph-color);
    line-height: 1.8;
    margin-bottom: 15px;
}

.legal-content-text p {
    margin-bottom: 15px;
}

.legal-list {
    list-style: none;
    padding-left: 0;
    margin: 20px 0;
}

.legal-list li {
    padding: 10px 0 10px 25px;
    position: relative;
    font-size: 16px;
    color: var(--ltn__paragraph-color);
    line-height: 1.8;
    border-bottom: 1px solid #f0f0f0;
}

.legal-list li:last-child {
    border-bottom: none;
}

.legal-list li::before {
    content: "•";
    position: absolute;
    left: 0;
    color: var(--ltn__secondary-color);
    font-weight: 700;
    font-size: 20px;
}

.legal-list li strong {
    color: var(--ltn__heading-color);
    font-weight: 700;
}

.legal-link {
    color: var(--ltn__secondary-color);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.legal-link:hover {
    color: var(--ltn__primary-color);
    text-decoration: underline;
}

.legal-contact-info {
    background-color: #f8f9fa;
    padding: 25px;
    border-left: 4px solid var(--ltn__secondary-color);
    margin-top: 20px;
}

.legal-contact-info p {
    margin-bottom: 10px;
    font-size: 16px;
    color: var(--ltn__paragraph-color);
}

.legal-contact-info p:last-child {
    margin-bottom: 0;
}

.legal-contact-info strong {
    color: var(--ltn__heading-color);
    font-weight: 700;
}

.mt-20 {
    margin-top: 20px;
}

.mt-50 {
    margin-top: 50px;
}

@media (max-width: 991px) {
    .legal-mentions-content {
        padding: 40px 30px;
    }
    
    .legal-mentions-title {
        font-size: 28px;
    }
    
    .legal-section-title {
        font-size: 20px;
    }
    
    .legal-intro-text,
    .legal-content-text,
    .legal-list li {
        font-size: 14px;
    }
}

@media (max-width: 767px) {
    .legal-mentions-content {
        padding: 30px 20px;
    }
    
    .legal-mentions-title {
        font-size: 24px;
    }
    
    .legal-contact-info {
        padding: 20px;
    }
}
</style>

<?php get_footer(); ?>
