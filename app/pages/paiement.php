<?php
/**
 * Template Name: Paiement
 */
$page_title = 'Paiement';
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

    <!-- PAYMENT AREA START -->
    <div class="ltn__checkout-area mb-105">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area text-center mb-50">
                        <h1 class="section-title">Paiement sécurisé pour vos achats</h1>
                    </div>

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
                            <div class="stepper-item active">
                                <div class="stepper-icon">
                                    <span>3</span>
                                </div>
                                <div class="stepper-label">Paiement</div>
                            </div>
                            <div class="stepper-line"></div>
                            <div class="stepper-item">
                                <div class="stepper-icon">
                                    <span>4</span>
                                </div>
                                <div class="stepper-label">Confirmation</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-8 offset-lg-2">
                            <div class="ltn__checkout-inner">
                                <!-- Payment Method Selection -->
                                <div class="ltn__checkout-single-content">
                                    <h2 class="checkout-section-title">Sélectionnez votre mode de paiement.</h2>
                                    
                                    <div class="payment-methods">
                                        <!-- Bank Card Payment Option -->
                                        <div class="payment-method-card">
                                            <label class="payment-method-label">
                                                <input type="radio" name="payment_method" value="card" id="payment_card" checked>
                                                <div class="payment-method-content">
                                                    <div class="payment-method-header">
                                                        <div class="payment-method-title">
                                                            <i class="fas fa-credit-card"></i>
                                                            <span>Carte bancaire</span>
                                                        </div>
                                                        <div class="payment-method-badge">
                                                            <span class="ssl-badge">
                                                                <i class="fas fa-lock"></i> Paiement sécurisé SSL
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="payment-method-logos">
                                                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/icons/visa.png" alt="Visa" class="payment-logo" onerror="this.style.display='none'">
                                                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/icons/mastercard.png" alt="Mastercard" class="payment-logo" onerror="this.style.display='none'">
                                                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/icons/cmi.png" alt="CMI" class="payment-logo" onerror="this.style.display='none'">
                                                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/icons/payzone.png" alt="Payzone" class="payment-logo" onerror="this.style.display='none'">
                                                        <div class="payment-logos-text">
                                                            <span>Visa</span>
                                                            <span>Mastercard</span>
                                                            <span>CMI</span>
                                                            <span>Payzone</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>

                                        <!-- Cash on Delivery Payment Option -->
                                        <div class="payment-method-card">
                                            <label class="payment-method-label">
                                                <input type="radio" name="payment_method" value="cash_on_delivery" id="payment_cash">
                                                <div class="payment-method-content">
                                                    <div class="payment-method-header">
                                                        <div class="payment-method-title">
                                                            <i class="fas fa-money-bill-wave"></i>
                                                            <span>Paiement à la livraison</span>
                                                        </div>
                                                    </div>
                                                    <div class="payment-method-description">
                                                        <p>Payez en espèces ou par carte lors de la livraison de votre commande.</p>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Confirm Button -->
                                    <div class="payment-confirm-wrapper mt-50">
                                        <button type="button" class="theme-btn-1 btn btn-effect-1 btn-block payment-confirm-btn" id="confirm-payment">
                                            Confirmer
                                        </button>
                                        <p class="payment-redirect-note" id="payment-redirect-note" style="display: none;">
                                            Redirection vers la page de paiement Payzone...
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- PAYMENT AREA END -->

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

<script>
(function() {
    'use strict';
    
    const confirmBtn = document.getElementById('confirm-payment');
    const paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
    const redirectNote = document.getElementById('payment-redirect-note');
    
    if (confirmBtn) {
        confirmBtn.addEventListener('click', function() {
            const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
            
            if (!selectedPayment) {
                alert('Veuillez sélectionner un mode de paiement.');
                return;
            }
            
            if (selectedPayment.value === 'card') {
                // Show redirect note
                if (redirectNote) {
                    redirectNote.style.display = 'block';
                }
                
                // Disable button
                confirmBtn.disabled = true;
                confirmBtn.textContent = 'Redirection en cours...';
                
                // In a real implementation, you would redirect to Payzone payment gateway
                // For now, we'll redirect to confirmation page after a short delay
                setTimeout(function() {
                    // window.location.href = 'https://payzone.com/payment'; // Actual Payzone redirect
                    window.location.href = '<?php echo esc_url( home_url( '/confirmation' ) ); ?>';
                }, 2000);
            } else if (selectedPayment.value === 'cash_on_delivery') {
                // For cash on delivery, redirect directly to confirmation
                window.location.href = '<?php echo esc_url( home_url( '/confirmation' ) ); ?>';
            }
        });
    }
    
    // Visual feedback when selecting payment method
    paymentMethodRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // Remove active class from all cards
            document.querySelectorAll('.payment-method-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add active class to selected card
            if (this.checked) {
                this.closest('.payment-method-card').classList.add('selected');
            }
        });
    });
    
    // Set initial selected state
    const initialSelected = document.querySelector('input[name="payment_method"]:checked');
    if (initialSelected) {
        initialSelected.closest('.payment-method-card').classList.add('selected');
    }
})();
</script>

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
    background-color: var(--ltn__secondary-color);
    color: var(--white);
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

/* Payment Methods */
.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-top: 30px;
}

.payment-method-card {
    border: 2px solid var(--border-color-9);
    border-radius: 0;
    transition: all 0.3s ease;
    background-color: var(--white);
}

.payment-method-card:hover {
    border-color: var(--ltn__secondary-color);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.payment-method-card.selected {
    border-color: var(--ltn__secondary-color);
    background-color: rgba(var(--ltn__secondary-color-rgb), 0.05);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
}

.payment-method-label {
    display: block;
    padding: 25px;
    cursor: pointer;
    margin: 0;
}

.payment-method-label input[type="radio"] {
    display: none;
}

.payment-method-content {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.payment-method-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.payment-method-title {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 20px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    font-family: var(--primary-font);
}

.payment-method-title i {
    font-size: 24px;
    color: var(--ltn__secondary-color);
}

.payment-method-badge {
    display: flex;
    align-items: center;
}

.ssl-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background-color: #28a745;
    color: var(--white);
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    border-radius: 0;
}

.ssl-badge i {
    font-size: 14px;
}

.payment-method-logos {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    padding-top: 15px;
    border-top: 1px solid var(--border-color-9);
}

.payment-logo {
    height: 30px;
    width: auto;
    object-fit: contain;
}

.payment-logos-text {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    font-size: 14px;
    font-weight: 600;
    color: var(--ltn__paragraph-color);
}

.payment-logos-text span {
    padding: 5px 10px;
    background-color: #f8f9fa;
    border: 1px solid var(--border-color-9);
    border-radius: 0;
}

.payment-method-description {
    padding-top: 15px;
    border-top: 1px solid var(--border-color-9);
    color: var(--ltn__paragraph-color);
    font-size: 14px;
    line-height: 1.6;
}

.payment-method-description p {
    margin: 0;
}

/* Section Title */
.checkout-section-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin-bottom: 25px;
    font-family: var(--primary-font);
    border-bottom: 2px solid var(--border-color-9);
    padding-bottom: 15px;
}

/* Confirm Button */
.payment-confirm-wrapper {
    text-align: center;
    padding-top: 30px;
    border-top: 2px solid var(--border-color-9);
}

.payment-confirm-btn {
    background-color: #28a745;
    color: var(--white);
    border-color: #28a745;
    padding: 18px 50px;
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    max-width: 400px;
    margin: 0 auto;
}

.payment-confirm-btn:hover:not(:disabled) {
    background-color: #218838;
    border-color: #1e7e34;
    color: var(--white);
}

.payment-confirm-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.payment-redirect-note {
    margin-top: 15px;
    color: var(--ltn__secondary-color);
    font-weight: 600;
    font-size: 14px;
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
    
    .payment-method-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .payment-method-logos {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .payment-confirm-btn {
        width: 100%;
        max-width: 100%;
    }
}
</style>

<?php get_footer(); ?>
