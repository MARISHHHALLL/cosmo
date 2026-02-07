<?php
/**
 * Template Name: Connexion
 */
$page_title = 'Connexion';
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

    <!-- LOGIN AREA START -->
    <div class="ltn__login-area pb-65">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area text-center">
                        <h1 class="section-title">Connexion <br>À Votre Compte</h1>
                        <p>Connectez-vous à votre compte pour accéder à nos services et produits médicaux. <br>
                             Gérez vos commandes et profitez de nos offres exclusives.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="account-login-inner">
                        <form id="connexion-form" action="#" class="ltn__form-box contact-form-box" method="post">
                            <!-- Email -->
                            <div class="form-group">
                                <input type="email" name="email" id="email" placeholder="votre@email.com" required autocomplete="email">
                                <span class="field-error" id="email-error"></span>
                            </div>

                            <!-- Mot de passe -->
                            <div class="form-group">
                                <input type="password" name="password" id="password" placeholder="........." required autocomplete="current-password">
                                <span class="field-error" id="password-error"></span>
                            </div>

                            <div class="btn-wrapper mt-0">
                                <button class="theme-btn-1 btn btn-block" type="submit">Se connecter</button>
                            </div>
                            
                            <div class="go-to-btn mt-20">
                                <a href="<?php echo esc_url( home_url( '/mot-de-passe-oublie' ) ); ?>"><small>Mot de passe oublié ?</small></a>
                            </div>
                        </form>
                        <div class="by-agree text-center mt-30">
                            <div class="go-to-btn">
                                <a href="<?php echo esc_url( home_url( '/inscription' ) ); ?>">Pas encore de compte ? S'inscrire</a>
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
    const form = document.getElementById('connexion-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Basic validation
            const email = emailInput ? emailInput.value : '';
            const password = document.getElementById('password') ? document.getElementById('password').value : '';
            
            if (!email || !password) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs.');
                return false;
            }
            
            // Email format validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Veuillez entrer une adresse email valide.');
                return false;
            }
        });
    }
})();
</script>

<style>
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

.go-to-btn {
    text-align: center;
}

.go-to-btn a {
    color: var(--ltn__secondary-color);
    text-decoration: none;
    transition: color 0.3s ease;
}

.go-to-btn a:hover {
    color: var(--ltn__primary-color);
    text-decoration: underline;
}

.go-to-btn small {
    font-size: 14px;
}

.by-agree {
    margin-top: 30px;
}
</style>

<?php get_footer(); ?>
