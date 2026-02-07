<?php
/**
 * Template Name: Mon Profil
 */
$page_title = 'Mon Profil';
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
                                <li><a href="<?php echo esc_url( home_url( '/compte' ) ); ?>">Mon Compte</a></li>
                                <li><?php echo esc_html( $page_title ); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- BREADCRUMB AREA END -->

    <!-- PROFILE AREA START -->
    <div class="ltn__login-area pb-110">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area text-center">
                        <h1 class="section-title">Modifiez vos informations du compte</h1>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="account-login-inner">
                        <form id="profil-form" action="#" class="ltn__form-box contact-form-box" method="post">
                            <div class="row mb-50">
                                <!-- Civilité -->
                                <div class="col-md-12 mb-30">
                                    <label class="form-label">Civilité <span class="required">*</span></label>
                                    <div class="radio-group-horizontal">
                                        <label class="radio-inline">
                                            <input type="radio" name="civilite" value="Monsieur" required>
                                            <span>Monsieur</span>
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="civilite" value="Madame" required>
                                            <span>Madame</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Prénom -->
                                <div class="col-md-6">
                                    <label class="form-label">Prénom <span class="required">*</span></label>
                                    <input type="text" name="prenom" id="prenom" placeholder="Votre prénom" required autocomplete="given-name">
                                    <span class="field-error" id="prenom-error"></span>
                                </div>

                                <!-- Nom -->
                                <div class="col-md-6">
                                    <label class="form-label">Nom <span class="required">*</span></label>
                                    <input type="text" name="nom" id="nom" placeholder="Votre nom" required autocomplete="family-name" style="text-transform: capitalize;">
                                    <span class="field-error" id="nom-error"></span>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label class="form-label">Email <span class="required">*</span></label>
                                    <input type="email" name="email" id="email" placeholder="votre@email.com" required autocomplete="email">
                                    <span class="field-error" id="email-error"></span>
                                </div>

                                <!-- Téléphone -->
                                <div class="col-md-6">
                                    <label class="form-label">Téléphone <span class="required">*</span></label>
                                    <input type="tel" name="telephone" id="telephone" placeholder="+212 6XX XX XX XX" required autocomplete="tel">
                                    <span class="field-error" id="telephone-error"></span>
                                </div>
                            </div>

                            <!-- Password change section -->
                            <fieldset class="mb-50">
                                <legend class="form-legend">Modification du mot de passe</legend>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label">Mot de passe actuel (laisser vide pour ne pas changer):</label>
                                        <input type="password" name="current_password" id="current_password" placeholder="••••••" autocomplete="current-password">
                                        <span class="field-error" id="current-password-error"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer):</label>
                                        <input type="password" name="new_password" id="new_password" placeholder="••••••" autocomplete="new-password" minlength="8">
                                        <span class="field-error" id="new-password-error"></span>
                                        <small class="field-help">Min. 8 caractères, majuscule, minuscule, chiffre</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Confirmer le nouveau mot de passe:</label>
                                        <input type="password" name="confirm_password" id="confirm_password" placeholder="••••••" autocomplete="new-password">
                                        <span class="field-error" id="confirm-password-error"></span>
                                    </div>
                                </div>
                            </fieldset>

                            <!-- CTA Buttons -->
                            <div class="btn-wrapper d-flex gap-20">
                                <button type="submit" class="theme-btn-1 btn btn-effect-1 text-uppercase flex-1">Enregistrer</button>
                                <a href="<?php echo esc_url( home_url( '/compte' ) ); ?>" class="theme-btn-1 btn btn-effect-1 text-uppercase flex-1 cancel-btn">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- PROFILE AREA END -->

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
    
    // Phone input mask for Moroccan format (+212 6XX XX XX XX)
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

    // Auto capitalization for name fields
    const nomInput = document.getElementById('nom');
    const prenomInput = document.getElementById('prenom');
    
    if (nomInput) {
        nomInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.charAt(0).toUpperCase() + e.target.value.slice(1).toLowerCase();
        });
    }
    
    if (prenomInput) {
        prenomInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.charAt(0).toUpperCase() + e.target.value.slice(1).toLowerCase();
        });
    }

    // Password confirmation validation
    const newPasswordInput = document.getElementById('new_password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    
    if (confirmPasswordInput && newPasswordInput) {
        confirmPasswordInput.addEventListener('input', function(e) {
            const confirmError = document.getElementById('confirm-password-error');
            if (e.target.value !== newPasswordInput.value && e.target.value.length > 0) {
                if (confirmError) {
                    confirmError.textContent = 'Les mots de passe ne correspondent pas';
                    confirmError.style.display = 'block';
                }
                e.target.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                if (confirmError) confirmError.style.display = 'none';
                e.target.setCustomValidity('');
            }
        });
        
        newPasswordInput.addEventListener('input', function() {
            if (confirmPasswordInput.value.length > 0) {
                confirmPasswordInput.dispatchEvent(new Event('input'));
            }
        });
    }

    // Email validation
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function(e) {
            const emailError = document.getElementById('email-error');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(e.target.value) && e.target.value.length > 0) {
                if (emailError) {
                    emailError.textContent = 'Format d\'email invalide';
                    emailError.style.display = 'block';
                }
            } else {
                if (emailError) emailError.style.display = 'none';
            }
        });
    }

    // Form submission validation
    const form = document.getElementById('profil-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const newPassword = newPasswordInput ? newPasswordInput.value : '';
            const confirmPassword = confirmPasswordInput ? confirmPasswordInput.value : '';
            
            // If new password is provided, validate it
            if (newPassword.length > 0) {
                if (newPassword.length < 8) {
                    e.preventDefault();
                    alert('Le nouveau mot de passe doit contenir au moins 8 caractères.');
                    return false;
                }
                
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('Les mots de passe ne correspondent pas.');
                    return false;
                }
            }
        });
    }
})();
</script>

<style>
/* Radio buttons horizontal layout */
.radio-group-horizontal {
    display: flex;
    gap: 30px;
    margin-top: 10px;
}

.radio-inline {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 16px;
}

.radio-inline input[type="radio"] {
    width: auto;
    height: auto;
    margin: 0 10px 0 0;
    cursor: pointer;
}

.radio-inline span {
    cursor: pointer;
}

.form-label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: var(--ltn__heading-color);
}

.form-label .required {
    color: #dc3545;
}

.form-legend {
    font-size: 18px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--border-color-9);
}

.field-error {
    display: none;
    color: #dc3545;
    font-size: 14px;
    margin-top: 5px;
}

.field-help {
    display: block;
    color: #6c757d;
    font-size: 13px;
    margin-top: 5px;
}

.btn-wrapper.d-flex {
    display: flex;
    gap: 20px;
}

.btn-wrapper .flex-1 {
    flex: 1;
}

.cancel-btn {
    background-color: #6c757d;
    color: var(--white);
    border-color: #6c757d;
}

.cancel-btn:hover {
    background-color: #5a6268;
    border-color: #545b62;
    color: var(--white);
}

/* Ensure tel input matches text and email inputs */
input[type="tel"] {
    background-color: var(--white);
    border: 2px solid;
    border-color: var(--border-color-9);
    height: 65px;
    -webkit-box-shadow: none;
    box-shadow: none;
    padding-left: 20px;
    font-size: 16px;
    color: var(--ltn__paragraph-color);
    width: 100%;
    margin-bottom: 30px;
    border-radius: 0;
    padding-right: 40px;
    font-family: var(--secondary-font);
}

input[type="tel"]::-webkit-input-placeholder {
    color: var(--ltn__paragraph-color);
    font-size: 14px;
}

input[type="tel"]:focus {
    border-color: var(--ltn__secondary-color);
    outline: none;
    -webkit-box-shadow: none;
    box-shadow: none;
}

fieldset {
    border: 2px solid var(--border-color-9);
    padding: 30px;
    margin-bottom: 30px;
}

@media (max-width: 767px) {
    .btn-wrapper.d-flex {
        flex-direction: column;
    }
}
</style>

<?php get_footer(); ?>
