<?php
/**
 * Template Name: Mentions Légales
 */
$page_title = 'Mentions Légales';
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

    <!-- LEGAL MENTIONS AREA START -->
    <div class="ltn__checkout-area mb-105">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="legal-mentions-content">
                        <!-- Main Title -->
                        <h1 class="legal-mentions-title">Mentions légales</h1>

                        <!-- Publisher Information Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">Éditeur du site</h2>
                            <div class="legal-info-list">
                                <div class="legal-info-item">
                                    <span class="legal-label">Ce site est édité par :</span>
                                    <strong class="legal-value">Cosmo Churgie</strong>
                                </div>
                                <div class="legal-info-item">
                                    <span class="legal-label">Capital :</span>
                                    <strong class="legal-value">100000</strong>
                                </div>
                                <div class="legal-info-item">
                                    <span class="legal-label">Adresse :</span>
                                    <strong class="legal-value">LOT EL MASSARA, RUE 160, N 30, HAY INARA, CASABLANCA</strong>
                                </div>
                                <div class="legal-info-item">
                                    <span class="legal-label">Téléphone :</span>
                                    <span class="legal-value">+212 XXX XXX XXX</span>
                                </div>
                                <div class="legal-info-item">
                                    <span class="legal-label">Forme juridique :</span>
                                    <strong class="legal-value">SARL</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Separator -->
                        <div class="legal-separator my-50"></div>

                        <!-- Registration Details Section -->
                        <div class="legal-section">
                            <div class="legal-info-list">
                                <div class="legal-info-item">
                                    <span class="legal-label">N° Registre du commerce :</span>
                                    <strong class="legal-value">360613</strong>
                                </div>
                                <div class="legal-info-item">
                                    <span class="legal-label">ICE :</span>
                                    <strong class="legal-value">001764986000023</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Specific Legal Mentions Section -->
                        <div class="legal-section mt-50">
                            <h2 class="legal-section-title">Mentions légales spécifiques</h2>
                            <div class="legal-info-list">
                                <div class="legal-info-item">
                                    <span class="legal-label">Directeur de rédaction et de publication :</span>
                                    <span class="legal-value">[Nom du directeur]</span>
                                </div>
                            </div>
                        </div>

                        <!-- Website Credits Section -->
                        <div class="legal-section mt-50">
                            <div class="legal-credits">
                                <p class="legal-credits-text">
                                    Ce site a été conçu et réalisé par <a href="https://dotma.ma" target="_blank" rel="noopener noreferrer" class="dotma-link">DOTMA</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- LEGAL MENTIONS AREA END -->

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
    margin-bottom: 40px;
    font-family: var(--primary-font);
    border-bottom: 3px solid var(--ltn__secondary-color);
    padding-bottom: 20px;
}

.legal-section {
    margin-bottom: 30px;
}

.legal-section-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin-bottom: 25px;
    font-family: var(--primary-font);
}

.legal-info-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.legal-info-item {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 15px 0;
    border-bottom: 1px solid var(--border-color-9);
}

.legal-info-item:last-child {
    border-bottom: none;
}

.legal-label {
    font-size: 16px;
    font-weight: 600;
    color: var(--ltn__paragraph-color);
    margin-bottom: 5px;
}

.legal-value {
    font-size: 16px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    font-family: var(--primary-font);
    word-break: break-word;
}

.legal-separator {
    width: 100%;
    height: 3px;
    background-color: var(--ltn__heading-color);
    margin: 40px 0;
}

.legal-credits {
    padding: 30px;
    background-color: #f8f9fa;
    border-left: 4px solid var(--ltn__secondary-color);
}

.legal-credits-text {
    font-size: 16px;
    color: var(--ltn__paragraph-color);
    margin: 0;
    line-height: 1.8;
}

.dotma-link {
    color: var(--ltn__secondary-color);
    font-weight: 700;
    text-decoration: none;
    transition: color 0.3s ease;
}

.dotma-link:hover {
    color: var(--ltn__primary-color);
    text-decoration: underline;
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
    
    .legal-info-item {
        flex-direction: column;
    }
    
    .legal-label,
    .legal-value {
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
    
    .legal-credits {
        padding: 20px;
    }
}
</style>

<?php get_footer(); ?>
