<?php
/**
 * Template Name: Confirmation
 */
$page_title = 'Confirmation';
$hero_bg = esc_url( get_template_directory_uri() ) . '/img/bg/14.jpg';
$cta_bg = esc_url( get_template_directory_uri() ) . '/img/bg/1.jpg';
$cta_link = esc_url( home_url( '/boutique' ) );

// Generate order number (in a real implementation, this would come from the order processing)
$order_number = isset($_GET['order']) ? sanitize_text_field($_GET['order']) : 'CMD-' . date('Ymd') . '-' . rand(1000, 9999);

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

    <!-- CONFIRMATION AREA START -->
    <div class="ltn__checkout-area mb-105">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Stepper Navigation -->
                    <div class="checkout-stepper mb-50">
                        <div class="stepper-wrapper">
                            <div class="stepper-item completed">
                                <div class="stepper-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="stepper-label">Panier</div>
                            </div>
                            <div class="stepper-line completed"></div>
                            <div class="stepper-item completed">
                                <div class="stepper-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="stepper-label">Livraison</div>
                            </div>
                            <div class="stepper-line completed"></div>
                            <div class="stepper-item completed">
                                <div class="stepper-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="stepper-label">Paiement</div>
                            </div>
                            <div class="stepper-line completed"></div>
                            <div class="stepper-item active completed">
                                <div class="stepper-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="stepper-label">Confirmation</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-8 offset-lg-2">
                            <div class="confirmation-content text-center">
                                <!-- Success Icon -->
                                <div class="confirmation-icon mb-40">
                                    <div class="success-icon-circle">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>

                                <!-- Main Heading -->
                                <h1 class="confirmation-title">Votre commande a été effectuée avec succès</h1>

                                <!-- Confirmation Message -->
                                <div class="confirmation-message mt-40">
                                    <p class="confirmation-text">
                                        Merci pour votre commande. Votre commande <strong class="order-number"><?php echo esc_html( $order_number ); ?></strong> a été enregistrée avec succès.
                                    </p>
                                    <p class="confirmation-subtext mt-30">
                                        Vous recevrez un email de confirmation avec les détails de votre commande dans quelques instants. 
                                        Vous pouvez suivre l'état de votre commande depuis votre espace client.
                                    </p>
                                </div>

                                <!-- CTA Button -->
                                <div class="confirmation-cta mt-50">
                                    <a href="<?php echo esc_url( home_url( '/compte' ) ); ?>" class="theme-btn-1 btn btn-effect-1 confirmation-btn">
                                        <i class="fas fa-tachometer-alt"></i> Revenir au tableau de bord
                                    </a>
                                </div>

                                <!-- Additional Actions -->
                                <div class="confirmation-actions mt-40">
                                    <div class="row">
                                        <div class="col-md-6 mb-20">
                                            <a href="<?php echo esc_url( home_url( '/commandes' ) ); ?>" class="confirmation-link">
                                                <i class="fas fa-list"></i> Voir mes commandes
                                            </a>
                                        </div>
                                        <div class="col-md-6 mb-20">
                                            <a href="<?php echo esc_url( home_url( '/boutique' ) ); ?>" class="confirmation-link">
                                                <i class="fas fa-shopping-bag"></i> Continuer mes achats
                                            </a>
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
    <!-- CONFIRMATION AREA END -->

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
/* Stepper Navigation */
.checkout-stepper {
    margin-bottom: 50px;
}

.stepper-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 800px;
    margin: 0 auto;
}

.stepper-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    position: relative;
}

.stepper-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background-color: var(--border-color-9);
    color: var(--ltn__paragraph-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
    margin-bottom: 10px;
    transition: all 0.3s ease;
}

.stepper-item.completed .stepper-icon {
    background-color: #28a745;
    color: var(--white);
}

.stepper-item.active .stepper-icon {
    background-color: #28a745;
    color: var(--white);
    animation: pulse 2s infinite;
}

.stepper-label {
    font-size: 14px;
    font-weight: 600;
    color: var(--ltn__paragraph-color);
    text-align: center;
}

.stepper-item.completed .stepper-label,
.stepper-item.active .stepper-label {
    color: var(--ltn__heading-color);
}

.stepper-line {
    flex: 1;
    height: 2px;
    background-color: var(--border-color-9);
    margin: 0 10px 25px;
}

.stepper-line.completed {
    background-color: #28a745;
}

/* Confirmation Content */
.confirmation-content {
    padding: 60px 40px;
    background-color: var(--white);
    border: 2px solid var(--border-color-9);
}

.confirmation-icon {
    margin-bottom: 30px;
}

.success-icon-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background-color: #28a745;
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 60px;
    animation: scaleIn 0.5s ease-out;
    box-shadow: 0 5px 20px rgba(40, 167, 69, 0.3);
}

@keyframes scaleIn {
    from {
        transform: scale(0);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

.confirmation-title {
    font-size: 32px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin-bottom: 30px;
    font-family: var(--primary-font);
    line-height: 1.3;
}

.confirmation-message {
    max-width: 700px;
    margin: 0 auto;
}

.confirmation-text {
    font-size: 18px;
    color: var(--ltn__paragraph-color);
    line-height: 1.8;
    margin-bottom: 0;
}

.order-number {
    color: var(--ltn__secondary-color);
    font-weight: 700;
    font-size: 20px;
    font-family: var(--primary-font);
    padding: 2px 8px;
    background-color: rgba(var(--ltn__secondary-color-rgb), 0.1);
}

.confirmation-subtext {
    font-size: 16px;
    color: var(--ltn__paragraph-color);
    line-height: 1.8;
    margin-top: 20px;
}

/* CTA Button */
.confirmation-cta {
    text-align: center;
}

.confirmation-btn {
    background-color: #28a745;
    color: var(--white);
    border-color: #28a745;
    padding: 18px 50px;
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s ease;
}

.confirmation-btn:hover {
    background-color: #218838;
    border-color: #1e7e34;
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

.confirmation-btn i {
    font-size: 20px;
}

/* Additional Actions */
.confirmation-actions {
    padding-top: 30px;
    border-top: 1px solid var(--border-color-9);
}

.confirmation-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--ltn__secondary-color);
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    padding: 10px 20px;
    border: 2px solid transparent;
}

.confirmation-link:hover {
    color: var(--ltn__primary-color);
    border-color: var(--ltn__secondary-color);
    text-decoration: none;
}

.confirmation-link i {
    font-size: 18px;
}

@media (max-width: 991px) {
    .stepper-wrapper {
        flex-wrap: wrap;
    }
    
    .stepper-line {
        display: none;
    }
    
    .stepper-item {
        margin-bottom: 20px;
    }
    
    .confirmation-content {
        padding: 40px 20px;
    }
    
    .confirmation-title {
        font-size: 24px;
    }
    
    .confirmation-text {
        font-size: 16px;
    }
    
    .success-icon-circle {
        width: 100px;
        height: 100px;
        font-size: 50px;
    }
    
    .confirmation-btn {
        width: 100%;
        justify-content: center;
    }
    
    .confirmation-actions .row {
        flex-direction: column;
    }
    
    .confirmation-link {
        width: 100%;
        justify-content: center;
    }
}
</style>

<?php get_footer(); ?>
