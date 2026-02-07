<?php
/**
 * Template Name: Inscription
 */
$page_title = 'Inscription';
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

    <!-- LOGIN AREA START (Register) -->
    <div class="ltn__login-area pb-110">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area text-center">
                        <h1 class="section-title">Inscription <br>Votre Compte</h1>
                        <p>Créez votre compte pour accéder à nos services et produits médicaux. <br>
                             Rejoignez notre communauté de professionnels de santé.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="account-login-inner">
                        <form id="inscription-form" action="#" class="ltn__form-box contact-form-box" method="post">
                            <!-- Civilité (Salutation) - Radio buttons horizontal -->
                            <div class="form-group civilité-group">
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

                            <!-- Nom (Last Name) -->
                            <div class="form-group">
                                <input type="text" name="nom" id="nom" placeholder="Votre nom" required autocomplete="family-name" style="text-transform: capitalize;">
                                <span class="field-error" id="nom-error"></span>
                            </div>

                            <!-- Prénom (First Name) -->
                            <div class="form-group">
                                <input type="text" name="prenom" id="prenom" placeholder="Votre prénom" required autocomplete="given-name">
                                <span class="field-error" id="prenom-error"></span>
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <input type="email" name="email" id="email" placeholder="exemple@email.com" required autocomplete="email">
                                <span class="field-error" id="email-error"></span>
                                <small class="field-help">Sert d'identifiant de connexion</small>
                            </div>

                            <!-- Téléphone -->
                            <div class="form-group">
                                <input type="tel" name="telephone" id="telephone" placeholder="+212 6XX XX XX XX" required autocomplete="tel">
                                <span class="field-error" id="telephone-error"></span>
                            </div>

                            <!-- Mot de passe -->
                            <div class="form-group">
                                <input type="password" name="password" id="password" placeholder="••••••" required autocomplete="new-password" minlength="8">
                                <div class="password-strength" id="password-strength">
                                    <div class="strength-bar">
                                        <div class="strength-fill" id="strength-fill"></div>
                                    </div>
                                    <span class="strength-text" id="strength-text"></span>
                                </div>
                                <span class="field-error" id="password-error"></span>
                                <small class="field-help">Min. 8 caractères, majuscule, minuscule, chiffre</small>
                            </div>

                            <!-- Confirmation mot de passe -->
                            <div class="form-group">
                                <input type="password" name="confirmpassword" id="confirmpassword" placeholder="••••••" required autocomplete="new-password">
                                <span class="field-error" id="confirmpassword-error"></span>
                            </div>

                            <label class="checkbox-inline">
                                <input type="checkbox" name="consent_marketing" value="1" required>
                                J'accepte que Cosmo Churgie traite mes données personnelles afin d'envoyer du matériel marketing personnalisé conformément au formulaire de consentement et à la politique de confidentialité.
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" name="consent_policy" value="1" required>
                                En cliquant sur "créer mon compte", j'accepte la politique de confidentialité.
                            </label>
                            <div class="btn-wrapper">
                                <button class="theme-btn-1 btn reverse-color btn-block" type="submit">Créer mon compte</button>
                            </div>
                        </form>
                        <div class="by-agree text-center">
                            <p>En créant un compte, vous acceptez nos :</p>
                            <p><a href="#">CONDITIONS GÉNÉRALES  &nbsp; &nbsp; | &nbsp; &nbsp;  POLITIQUE DE CONFIDENTIALITÉ</a></p>
                            <div class="go-to-btn mt-50">
                                <a href="<?php echo esc_url( home_url( '/connexion' ) ); ?>">Déjà inscrit ? Se connecter</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- LOGIN AREA END -->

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

    // Password strength indicator
    const passwordInput = document.getElementById('password');
    const strengthFill = document.getElementById('strength-fill');
    const strengthText = document.getElementById('strength-text');
    
    function checkPasswordStrength(password) {
        let strength = 0;
        let feedback = [];
        
        if (password.length >= 8) strength++;
        else feedback.push('8 caractères minimum');
        
        if (/[a-z]/.test(password)) strength++;
        else feedback.push('une minuscule');
        
        if (/[A-Z]/.test(password)) strength++;
        else feedback.push('une majuscule');
        
        if (/[0-9]/.test(password)) strength++;
        else feedback.push('un chiffre');
        
        return { strength: strength, feedback: feedback };
    }
    
    if (passwordInput && strengthFill && strengthText) {
        passwordInput.addEventListener('input', function(e) {
            const result = checkPasswordStrength(e.target.value);
            const percentage = (result.strength / 4) * 100;
            
            strengthFill.style.width = percentage + '%';
            
            if (result.strength === 0) {
                strengthFill.style.backgroundColor = '#dc3545';
                strengthText.textContent = 'Très faible';
            } else if (result.strength === 1) {
                strengthFill.style.backgroundColor = '#dc3545';
                strengthText.textContent = 'Faible';
            } else if (result.strength === 2) {
                strengthFill.style.backgroundColor = '#ffc107';
                strengthText.textContent = 'Moyen';
            } else if (result.strength === 3) {
                strengthFill.style.backgroundColor = '#28a745';
                strengthText.textContent = 'Fort';
            } else if (result.strength === 4) {
                strengthFill.style.backgroundColor = '#28a745';
                strengthText.textContent = 'Très fort';
            }
            
            // Show error if password doesn't meet requirements
            const passwordError = document.getElementById('password-error');
            if (result.strength < 4 && e.target.value.length > 0) {
                if (passwordError) {
                    passwordError.textContent = 'Le mot de passe doit contenir : ' + result.feedback.join(', ');
                    passwordError.style.display = 'block';
                }
            } else {
                if (passwordError) passwordError.style.display = 'none';
            }
        });
    }

    // Real-time password confirmation validation
    const confirmPasswordInput = document.getElementById('confirmpassword');
    
    if (confirmPasswordInput && passwordInput) {
        confirmPasswordInput.addEventListener('input', function(e) {
            const confirmError = document.getElementById('confirmpassword-error');
            if (e.target.value !== passwordInput.value && e.target.value.length > 0) {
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
        
        passwordInput.addEventListener('input', function() {
            if (confirmPasswordInput.value.length > 0) {
                confirmPasswordInput.dispatchEvent(new Event('input'));
            }
        });
    }

    // Email uniqueness check (client-side validation)
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function(e) {
            // This would typically check with server via AJAX
            // For now, just basic email format validation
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
    const form = document.getElementById('inscription-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Check password strength
            if (passwordInput) {
                const result = checkPasswordStrength(passwordInput.value);
                if (result.strength < 4) {
                    e.preventDefault();
                    alert('Le mot de passe doit contenir au moins 8 caractères avec une majuscule, une minuscule et un chiffre.');
                    return false;
                }
            }
            
            // Check password confirmation
            if (confirmPasswordInput && passwordInput) {
                if (confirmPasswordInput.value !== passwordInput.value) {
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

.form-group {
    margin-bottom: 30px;
    position: relative;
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

/* Password strength indicator */
.password-strength {
    margin-top: 10px;
}

.strength-bar {
    width: 100%;
    height: 4px;
    background-color: #e9ecef;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 5px;
}

.strength-fill {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.strength-text {
    font-size: 12px;
    color: #6c757d;
}

/* Ensure tel input matches text and email inputs exactly */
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
</style>

<?php get_footer(); ?>
