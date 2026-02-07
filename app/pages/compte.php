<?php
/**
 * Template Name: Mon Compte
 */
$page_title = 'Mon Compte';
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

    <!-- ACCOUNT AREA START -->
    <div class="ltn__login-area pb-110">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area text-center">
                        <h1 class="section-title">Bienvenue à votre espace client</h1>
                        <p>Gérez vos informations, consultez vos commandes et suivez vos livraisons.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- Carte 1: Mon profil -->
                <div class="col-lg-6 mb-30">
                    <div class="account-card">
                        <div class="account-card-header">
                            <h3 class="account-card-title">Mon profil</h3>
                        </div>
                        <div class="account-card-body">
                            <p class="account-card-text">Modifier mon profil et mes coordonnées</p>
                            <div class="account-card-footer">
                                <a href="<?php echo esc_url( home_url( '/mon-compte/profil' ) ); ?>" class="theme-btn-1 btn btn-effect-1">
                                    Accéder <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carte 2: Mes commandes -->
                <div class="col-lg-6 mb-30">
                    <div class="account-card">
                        <div class="account-card-header">
                            <h3 class="account-card-title">Mes commandes</h3>
                        </div>
                        <div class="account-card-body">
                            <p class="account-card-text">Consulter l'historique et suivre mes livraisons</p>
                            <div class="account-card-badge">
                                <span class="badge">3 commandes effectuées</span>
                            </div>
                            <div class="account-card-footer">
                                <a href="<?php echo esc_url( home_url( '/mon-compte/commandes' ) ); ?>" class="theme-btn-1 btn btn-effect-1">
                                    Accéder <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Logout CTA -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="account-logout-wrapper text-center mt-50">
                        <a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="theme-btn-1 btn btn-effect-1 logout-btn">
                            Se déconnecter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ACCOUNT AREA END -->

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
.account-card {
    background-color: var(--white);
    border: 2px solid var(--border-color-9);
    border-radius: 0;
    padding: 40px;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.account-card:hover {
    border-color: var(--ltn__secondary-color);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transform: translateY(-5px);
}

.account-card-header {
    margin-bottom: 20px;
}

.account-card-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin: 0;
    font-family: var(--primary-font);
}

.account-card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.account-card-text {
    font-size: 16px;
    color: var(--ltn__paragraph-color);
    margin-bottom: 20px;
    line-height: 1.6;
}

.account-card-badge {
    margin-bottom: 20px;
}

.account-card-badge .badge {
    display: inline-block;
    padding: 8px 16px;
    background-color: var(--ltn__secondary-color);
    color: var(--white);
    font-size: 14px;
    font-weight: 600;
    border-radius: 0;
    text-transform: uppercase;
}

.account-card-footer {
    margin-top: auto;
}

.account-card-footer .btn {
    width: 100%;
    text-align: center;
    justify-content: center;
}

.account-logout-wrapper {
    padding-top: 30px;
}

.logout-btn {
    background-color: #dc3545;
    color: var(--white);
    border-color: #dc3545;
    padding: 15px 40px;
    font-size: 16px;
    font-weight: 600;
    text-transform: uppercase;
}

.logout-btn:hover {
    background-color: #c82333;
    border-color: #bd2130;
    color: var(--white);
}

@media (max-width: 991px) {
    .account-card {
        margin-bottom: 30px;
    }
}
</style>

<?php get_footer(); ?>
