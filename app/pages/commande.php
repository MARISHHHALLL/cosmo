<?php
/**
 * Template Name: Commande
 */
$page_title = 'Commande';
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

    <!-- CHECKOUT AREA START -->
    <div class="ltn__checkout-area mb-105">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area text-center mb-50">
                        <h1 class="section-title">Validez votre commande</h1>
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
                            <div class="stepper-line"></div>
                            <div class="stepper-item active">
                                <div class="stepper-icon">
                                    <span>2</span>
                                </div>
                                <div class="stepper-label">Livraison</div>
                            </div>
                            <div class="stepper-line"></div>
                            <div class="stepper-item">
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
                        <div class="col-lg-8">
                            <div class="ltn__checkout-inner">
                                <!-- Order Summary -->
                                <div class="ltn__checkout-single-content mb-50">
                                    <h2 class="checkout-section-title">Récapitulatif de la commande</h2>
                                    <div class="order-summary-preview">
                                        <div class="order-summary-item">
                                            <span>3 articles</span>
                                            <span class="order-total-preview">7 566,00 MAD</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Resume Cart Data Link -->
                                <div class="resume-cart-data mb-30">
                                    <a href="<?php echo esc_url( home_url( '/panier' ) ); ?>" class="resume-link">
                                        <i class="fas fa-arrow-left"></i> Reprendre les données du panier
                                    </a>
                                </div>

                                <!-- Information Section -->
                                <div class="ltn__checkout-single-content">
                                    <h2 class="checkout-section-title">Informations</h2>
                                    <div class="ltn__checkout-single-content-info">
                                        <form id="checkout-form" action="#" method="post">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Nom <span class="required">*</span></label>
                                                        <input type="text" name="nom" id="nom" placeholder="Nom" required autocomplete="family-name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Nom établissement</label>
                                                        <input type="text" name="nom_etablissement" id="nom_etablissement" placeholder="Nom établissement" autocomplete="organization">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Téléphone <span class="required">*</span></label>
                                                        <input type="tel" name="telephone" id="telephone" placeholder="+212 6XX XX XX XX" required autocomplete="tel">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">E-mail <span class="required">*</span></label>
                                                        <input type="email" name="email" id="email" placeholder="E-mail" required autocomplete="email">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Delivery Address Section -->
                                <div class="ltn__checkout-single-content mt-50">
                                    <h2 class="checkout-section-title">Adresse de livraison</h2>
                                    <div class="ltn__checkout-single-content-info">
                                        <p class="saved-addresses-label">Adresses enregistrées (cartes radio):</p>
                                        
                                        <!-- Saved Addresses (Radio Cards) -->
                                        <div class="saved-addresses">
                                            <div class="address-radio-card">
                                                <label class="address-radio-label">
                                                    <input type="radio" name="delivery_address" value="address1" checked>
                                                    <div class="address-card-content">
                                                        <div class="address-radio-title">Adresse 1</div>
                                                        <div class="address-details">
                                                            <div class="address-line">123 Rue Mohammed V, Casablanca 20000</div>
                                                            <div class="address-city">Casablanca, 20000</div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                            
                                            <div class="address-radio-card">
                                                <label class="address-radio-label">
                                                    <input type="radio" name="delivery_address" value="address2">
                                                    <div class="address-card-content">
                                                        <div class="address-radio-title">Adresse 2</div>
                                                        <div class="address-details">
                                                            <div class="address-line">45 Avenue Hassan II, Rabat 10000</div>
                                                            <div class="address-city">Rabat, 10000</div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Add New Address Button -->
                                        <div class="add-address-wrapper mt-30">
                                            <button type="button" class="theme-btn-1 btn btn-effect-1 add-new-address-btn" id="add-new-address">
                                                <i class="fas fa-plus"></i> Ajouter une nouvelle adresse
                                            </button>
                                        </div>

                                        <!-- New Address Form (Hidden by default) -->
                                        <div class="new-address-form" id="new-address-form" style="display: none;">
                                            <div class="row mt-30">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="form-label">Adresse complète <span class="required">*</span></label>
                                                        <input type="text" name="new_address_line" id="new_address_line" placeholder="Adresse complète" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Ville <span class="required">*</span></label>
                                                        <input type="text" name="new_city" id="new_city" placeholder="Ville" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Code postal <span class="required">*</span></label>
                                                        <input type="text" name="new_postal_code" id="new_postal_code" placeholder="Code postal" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Billing Address Section -->
                                <div class="ltn__checkout-single-content mt-50">
                                    <h2 class="checkout-section-title">Adresse de facturation</h2>
                                    <div class="ltn__checkout-single-content-info">
                                        <div class="form-group">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="same_as_delivery" id="same_as_delivery" checked>
                                                <span>Identique à l'adresse de livraison</span>
                                            </label>
                                        </div>

                                        <!-- Billing Address Form (Hidden when checkbox is checked) -->
                                        <div class="billing-address-form" id="billing-address-form" style="display: none;">
                                            <div class="row mt-30">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="form-label">Adresse complète <span class="required">*</span></label>
                                                        <input type="text" name="billing_address_line" id="billing_address_line" placeholder="Adresse complète">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Ville <span class="required">*</span></label>
                                                        <input type="text" name="billing_city" id="billing_city" placeholder="Ville">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Code postal <span class="required">*</span></label>
                                                        <input type="text" name="billing_postal_code" id="billing_postal_code" placeholder="Code postal">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Navigation Buttons -->
                                <div class="checkout-navigation mt-50">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <a href="<?php echo esc_url( home_url( '/panier' ) ); ?>" class="theme-btn-1 btn btn-effect-1 btn-block">
                                                <i class="fas fa-arrow-left"></i> Retour au panier
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="<?php echo esc_url( home_url( '/paiement' ) ); ?>" class="theme-btn-1 btn btn-effect-1 btn-block checkout-continue-btn">
                                                Continuer vers le paiement <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary Sidebar -->
                        <div class="col-lg-4">
                            <div class="shoping-cart-total mt-50">
                                <h4 class="title-2">Récapitulatif</h4>
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td>Stéthoscope Digital <strong>× 2</strong></td>
                                            <td>2 980,00 MAD</td>
                                        </tr>
                                        <tr>
                                            <td>Conteneurs Cosmétiques <strong>× 2</strong></td>
                                            <td>1 700,00 MAD</td>
                                        </tr>
                                        <tr>
                                            <td>Spray Antiseptique <strong>× 2</strong></td>
                                            <td>1 500,00 MAD</td>
                                        </tr>
                                        <tr>
                                            <td>Sous-total</td>
                                            <td>6 180,00 MAD</td>
                                        </tr>
                                        <tr>
                                            <td>Livraison</td>
                                            <td>150,00 MAD</td>
                                        </tr>
                                        <tr>
                                            <td>TVA</td>
                                            <td>1 236,00 MAD</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total</strong></td>
                                            <td><strong>7 566,00 MAD</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CHECKOUT AREA END -->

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
    
    // Phone input mask for Moroccan format
    const phoneInput = document.getElementById('telephone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('212')) {
                value = '+' + value;
            } else if (value.startsWith('0')) {
                value = '+212' + value.substring(1);
            } else if (value.length > 0 && !value.startsWith('212')) {
                value = '+212' + value;
            }
            
            if (value.length > 4) {
                value = value.substring(0, 4) + ' ' + value.substring(4);
            }
            if (value.length > 8) {
                value = value.substring(0, 8) + ' ' + value.substring(8);
            }
            if (value.length > 11) {
                value = value.substring(0, 11) + ' ' + value.substring(11);
            }
            if (value.length > 14) {
                value = value.substring(0, 14) + ' ' + value.substring(14);
            }
            if (value.length > 17) {
                value = value.substring(0, 17);
            }
            
            e.target.value = value;
        });
    }

    // Add new address toggle
    const addNewAddressBtn = document.getElementById('add-new-address');
    const newAddressForm = document.getElementById('new-address-form');
    
    if (addNewAddressBtn && newAddressForm) {
        addNewAddressBtn.addEventListener('click', function() {
            if (newAddressForm.style.display === 'none') {
                newAddressForm.style.display = 'block';
                // Uncheck saved addresses when adding new
                document.querySelectorAll('input[name="delivery_address"]').forEach(radio => {
                    radio.checked = false;
                });
            } else {
                newAddressForm.style.display = 'none';
            }
        });
    }

    // Same as delivery address checkbox
    const sameAsDeliveryCheckbox = document.getElementById('same_as_delivery');
    const billingAddressForm = document.getElementById('billing-address-form');
    
    if (sameAsDeliveryCheckbox && billingAddressForm) {
        sameAsDeliveryCheckbox.addEventListener('change', function() {
            if (this.checked) {
                billingAddressForm.style.display = 'none';
                // Clear billing address fields
                document.getElementById('billing_address_line').value = '';
                document.getElementById('billing_city').value = '';
                document.getElementById('billing_postal_code').value = '';
            } else {
                billingAddressForm.style.display = 'block';
            }
        });
    }

    // Form validation before continuing to payment
    const checkoutContinueBtn = document.querySelector('.checkout-continue-btn');
    if (checkoutContinueBtn) {
        checkoutContinueBtn.addEventListener('click', function(e) {
            const form = document.getElementById('checkout-form');
            const nom = document.getElementById('nom').value;
            const telephone = document.getElementById('telephone').value;
            const email = document.getElementById('email').value;
            const deliveryAddress = document.querySelector('input[name="delivery_address"]:checked');
            const newAddressLine = document.getElementById('new_address_line');
            const sameAsDelivery = document.getElementById('same_as_delivery').checked;
            
            // Validate required fields
            if (!nom || !telephone || !email) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires.');
                return false;
            }
            
            // Validate delivery address
            if (!deliveryAddress && (!newAddressLine || !newAddressLine.value)) {
                e.preventDefault();
                alert('Veuillez sélectionner ou ajouter une adresse de livraison.');
                return false;
            }
            
            // Validate billing address if different
            if (!sameAsDelivery) {
                const billingAddressLine = document.getElementById('billing_address_line').value;
                const billingCity = document.getElementById('billing_city').value;
                const billingPostalCode = document.getElementById('billing_postal_code').value;
                
                if (!billingAddressLine || !billingCity || !billingPostalCode) {
                    e.preventDefault();
                    alert('Veuillez remplir l\'adresse de facturation.');
                    return false;
                }
            }
        });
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

.stepper-item.completed ~ .stepper-line {
    background-color: #28a745;
}

/* Resume Cart Data Link */
.resume-cart-data {
    padding: 15px 0;
}

.resume-link {
    color: var(--ltn__secondary-color);
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: color 0.3s ease;
}

.resume-link:hover {
    color: var(--ltn__primary-color);
    text-decoration: underline;
}

/* Section Titles */
.checkout-section-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin-bottom: 25px;
    font-family: var(--primary-font);
    border-bottom: 2px solid var(--border-color-9);
    padding-bottom: 15px;
}

.saved-addresses-label {
    font-weight: 600;
    color: var(--ltn__secondary-color);
    margin-bottom: 20px;
    font-size: 16px;
}

/* Saved Addresses Radio Cards */
.saved-addresses {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.address-radio-card {
    border: 2px solid var(--border-color-9);
    border-radius: 0;
    transition: all 0.3s ease;
}

.address-radio-card:hover {
    border-color: var(--ltn__secondary-color);
}

.address-radio-label {
    display: block;
    padding: 20px;
    cursor: pointer;
    margin: 0;
}

.address-radio-label input[type="radio"] {
    display: none;
}

.address-card-content {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.address-radio-title {
    font-weight: 700;
    font-size: 16px;
    color: var(--ltn__heading-color);
    font-family: var(--primary-font);
}

.address-details {
    display: flex;
    flex-direction: column;
    gap: 5px;
    color: var(--ltn__paragraph-color);
    font-size: 14px;
}

.address-radio-label input[type="radio"]:checked + .address-card-content {
    color: var(--ltn__secondary-color);
}

.address-radio-label input[type="radio"]:checked ~ .address-card-content,
.address-radio-card:has(input[type="radio"]:checked) {
    border-color: var(--ltn__secondary-color);
    background-color: rgba(var(--ltn__secondary-color-rgb), 0.05);
}

/* Add New Address Button */
.add-new-address-btn {
    background-color: #28a745;
    color: var(--white);
    border-color: #28a745;
}

.add-new-address-btn:hover {
    background-color: #218838;
    border-color: #1e7e34;
    color: var(--white);
}

/* New Address Form */
.new-address-form {
    background-color: #f8f9fa;
    padding: 25px;
    border: 2px solid var(--border-color-9);
    margin-top: 20px;
}

/* Billing Address Form */
.billing-address-form {
    background-color: #f8f9fa;
    padding: 25px;
    border: 2px solid var(--border-color-9);
    margin-top: 20px;
}

.checkbox-inline {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-size: 16px;
}

.checkbox-inline input[type="checkbox"] {
    width: auto;
    height: auto;
    cursor: pointer;
}

/* Form Groups */
.form-group {
    margin-bottom: 25px;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--ltn__heading-color);
}

.form-label .required {
    color: #dc3545;
}

/* Order Summary Preview */
.order-summary-preview {
    background-color: #f8f9fa;
    padding: 20px;
    border: 2px solid var(--border-color-9);
}

.order-summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 16px;
}

.order-total-preview {
    font-weight: 700;
    font-size: 20px;
    color: var(--ltn__secondary-color);
    font-family: var(--primary-font);
}

/* Checkout Navigation */
.checkout-navigation {
    padding-top: 30px;
    border-top: 2px solid var(--border-color-9);
}

.checkout-continue-btn {
    background-color: #28a745;
    color: var(--white);
    border-color: #28a745;
}

.checkout-continue-btn:hover {
    background-color: #218838;
    border-color: #1e7e34;
    color: var(--white);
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
    
    .checkout-navigation .row {
        flex-direction: column-reverse;
    }
    
    .checkout-navigation .col-md-6 {
        margin-bottom: 15px;
    }
}
</style>

<?php get_footer(); ?>
