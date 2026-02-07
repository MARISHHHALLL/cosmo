<?php
/**
 * Template Name: Mes Commandes
 */
$page_title = 'Mes Commandes';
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

    <!-- ORDERS AREA START -->
    <div class="liton__wishlist-area mb-105">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area text-center mb-50">
                        <h1 class="section-title">Suivez vos commandes</h1>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="orders-filter-bar mb-40">
                        <div class="filter-buttons-wrapper">
                            <button class="filter-btn active" data-filter="all">
                                Toutes <span class="filter-badge">24</span>
                            </button>
                            <button class="filter-btn" data-filter="validated">
                                Validées <span class="filter-badge">3</span>
                            </button>
                            <button class="filter-btn" data-filter="cancelled">
                                Annulées <span class="filter-badge">1</span>
                            </button>
                        </div>
                    </div>

                    <!-- Orders List (Cards) -->
                    <div class="orders-list" id="orders-list">
                        <div class="row">
                            <!-- Order Card 1 -->
                            <div class="col-lg-6 mb-30 order-card" data-status="validated">
                                <div class="order-card-inner" data-order-id="1">
                                    <div class="order-card-header">
                                        <h4 class="order-number">Commande #12345</h4>
                                    </div>
                                    <div class="order-card-body">
                                        <div class="order-info-item">
                                            <span class="order-label">Montant total:</span>
                                            <span class="order-value">2 450,00 MAD HT</span>
                                        </div>
                                        <div class="order-info-item">
                                            <span class="order-label">Date de la commande:</span>
                                            <span class="order-value">18 décembre 2024</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Card 2 -->
                            <div class="col-lg-6 mb-30 order-card" data-status="validated">
                                <div class="order-card-inner" data-order-id="2">
                                    <div class="order-card-header">
                                        <h4 class="order-number">Commande #12344</h4>
                                    </div>
                                    <div class="order-card-body">
                                        <div class="order-info-item">
                                            <span class="order-label">Montant total:</span>
                                            <span class="order-value">1 850,00 MAD HT</span>
                                        </div>
                                        <div class="order-info-item">
                                            <span class="order-label">Date de la commande:</span>
                                            <span class="order-value">15 décembre 2024</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Card 3 -->
                            <div class="col-lg-6 mb-30 order-card" data-status="validated">
                                <div class="order-card-inner" data-order-id="3">
                                    <div class="order-card-header">
                                        <h4 class="order-number">Commande #12343</h4>
                                    </div>
                                    <div class="order-card-body">
                                        <div class="order-info-item">
                                            <span class="order-label">Montant total:</span>
                                            <span class="order-value">3 200,00 MAD HT</span>
                                        </div>
                                        <div class="order-info-item">
                                            <span class="order-label">Date de la commande:</span>
                                            <span class="order-value">10 décembre 2024</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Card 4 (Cancelled) -->
                            <div class="col-lg-6 mb-30 order-card" data-status="cancelled">
                                <div class="order-card-inner" data-order-id="4">
                                    <div class="order-card-header">
                                        <h4 class="order-number">Commande #12342</h4>
                                        <span class="order-status-badge cancelled">Annulée</span>
                                    </div>
                                    <div class="order-card-body">
                                        <div class="order-info-item">
                                            <span class="order-label">Montant total:</span>
                                            <span class="order-value">950,00 MAD HT</span>
                                        </div>
                                        <div class="order-info-item">
                                            <span class="order-label">Date de la commande:</span>
                                            <span class="order-value">5 décembre 2024</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Details Section (Hidden by default, shown when order is selected) -->
                    <div class="order-details-section" id="order-details" style="display: none;">
                        <div class="order-details-card">
                            <div class="order-details-header">
                                <h3 class="order-details-title">Détails de la commande</h3>
                                <button class="close-details-btn" id="close-details">&times;</button>
                            </div>
                            <div class="order-details-body">
                                <div class="order-items-count">
                                    <strong>5 articles</strong>
                                </div>
                                
                                <!-- Order Items -->
                                <div class="order-items-list">
                                    <div class="order-item">
                                        <div class="order-item-thumbnail">
                                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/product/1.png" alt="Product">
                                        </div>
                                        <div class="order-item-info">
                                            <h5 class="order-item-name">Masque médical FFP2</h5>
                                            <div class="order-item-details">
                                                <span class="order-item-quantity">Quantité: 2</span>
                                                <span class="order-item-price">Prix d'achat: 150,00 MAD</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="order-item">
                                        <div class="order-item-thumbnail">
                                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/product/2.png" alt="Product">
                                        </div>
                                        <div class="order-item-info">
                                            <h5 class="order-item-name">Gants médicaux stériles</h5>
                                            <div class="order-item-details">
                                                <span class="order-item-quantity">Quantité: 1</span>
                                                <span class="order-item-price">Prix d'achat: 450,00 MAD</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="order-item">
                                        <div class="order-item-thumbnail">
                                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/product/3.png" alt="Product">
                                        </div>
                                        <div class="order-item-info">
                                            <h5 class="order-item-name">Blouse médicale</h5>
                                            <div class="order-item-details">
                                                <span class="order-item-quantity">Quantité: 1</span>
                                                <span class="order-item-price">Prix d'achat: 800,00 MAD</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="order-item">
                                        <div class="order-item-thumbnail">
                                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/product/4.png" alt="Product">
                                        </div>
                                        <div class="order-item-info">
                                            <h5 class="order-item-name">Thermomètre digital</h5>
                                            <div class="order-item-details">
                                                <span class="order-item-quantity">Quantité: 1</span>
                                                <span class="order-item-price">Prix d'achat: 650,00 MAD</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="order-item">
                                        <div class="order-item-thumbnail">
                                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/product/1.png" alt="Product">
                                        </div>
                                        <div class="order-item-info">
                                            <h5 class="order-item-name">Seringues stériles</h5>
                                            <div class="order-item-details">
                                                <span class="order-item-quantity">Quantité: 1</span>
                                                <span class="order-item-price">Prix d'achat: 400,00 MAD</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Summary -->
                                <div class="order-summary">
                                    <div class="order-summary-item">
                                        <span class="summary-label">Montant total:</span>
                                        <span class="summary-value">2 450,00 MAD HT</span>
                                    </div>
                                    <div class="order-summary-item">
                                        <span class="summary-label">Adresse de livraison:</span>
                                        <span class="summary-value">123 Rue Mohammed V, Casablanca 20000, Maroc</span>
                                    </div>
                                    <div class="order-summary-item">
                                        <span class="summary-label">Date de la commande:</span>
                                        <span class="summary-value">18 décembre 2024</span>
                                    </div>
                                </div>

                                <!-- Download Invoice CTA -->
                                <div class="order-details-footer">
                                    <a href="#" class="theme-btn-1 btn btn-effect-1 download-invoice-btn" download>
                                        <i class="fas fa-download"></i> Télécharger la facture (PDF)
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ORDERS AREA END -->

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
    
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const orderCards = document.querySelectorAll('.order-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter orders
            orderCards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'block';
                } else {
                    const status = card.getAttribute('data-status');
                    if (status === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
            
            // Hide order details when filtering
            document.getElementById('order-details').style.display = 'none';
        });
    });
    
    // Order card click to show details
    const orderCardInners = document.querySelectorAll('.order-card-inner');
    const orderDetails = document.getElementById('order-details');
    const closeDetailsBtn = document.getElementById('close-details');
    
    orderCardInners.forEach(card => {
        card.addEventListener('click', function() {
            const orderId = this.getAttribute('data-order-id');
            // In a real implementation, you would fetch order details via AJAX
            // For now, we'll just show the details section
            orderDetails.style.display = 'block';
            
            // Scroll to details
            orderDetails.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
    
    // Close details
    if (closeDetailsBtn) {
        closeDetailsBtn.addEventListener('click', function() {
            orderDetails.style.display = 'none';
        });
    }
})();
</script>

<style>
/* Filter Bar */
.orders-filter-bar {
    border-bottom: 2px solid var(--border-color-9);
    padding-bottom: 20px;
    margin-bottom: 40px;
}

.filter-buttons-wrapper {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.filter-btn {
    background-color: transparent;
    border: 2px solid var(--border-color-9);
    padding: 12px 24px;
    font-size: 16px;
    font-weight: 600;
    color: var(--ltn__paragraph-color);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-btn:hover,
.filter-btn.active {
    background-color: var(--ltn__secondary-color);
    border-color: var(--ltn__secondary-color);
    color: var(--white);
}

.filter-badge {
    background-color: var(--ltn__primary-color);
    color: var(--white);
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 700;
}

.filter-btn.active .filter-badge {
    background-color: var(--white);
    color: var(--ltn__secondary-color);
}

/* Order Cards */
.order-card {
    cursor: pointer;
}

.order-card-inner {
    background-color: var(--white);
    border: 2px solid var(--border-color-9);
    padding: 30px;
    transition: all 0.3s ease;
    height: 100%;
}

.order-card-inner:hover {
    border-color: var(--ltn__secondary-color);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transform: translateY(-5px);
}

.order-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border-color-9);
}

.order-number {
    font-size: 20px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin: 0;
    font-family: var(--primary-font);
}

.order-status-badge {
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    border-radius: 0;
}

.order-status-badge.cancelled {
    background-color: #dc3545;
    color: var(--white);
}

.order-card-body {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.order-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.order-label {
    font-weight: 600;
    color: var(--ltn__paragraph-color);
}

.order-value {
    font-weight: 700;
    color: var(--ltn__heading-color);
    font-family: var(--primary-font);
}

/* Order Details Section */
.order-details-section {
    margin-top: 50px;
    padding-top: 40px;
    border-top: 3px solid var(--ltn__secondary-color);
}

.order-details-card {
    background-color: var(--white);
    border: 2px solid var(--border-color-9);
    padding: 40px;
}

.order-details-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid var(--border-color-9);
}

.order-details-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin: 0;
    font-family: var(--primary-font);
}

.close-details-btn {
    background: none;
    border: none;
    font-size: 32px;
    color: var(--ltn__paragraph-color);
    cursor: pointer;
    line-height: 1;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.3s ease;
}

.close-details-btn:hover {
    color: var(--ltn__secondary-color);
}

.order-items-count {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 25px;
    color: var(--ltn__heading-color);
}

.order-items-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 30px;
}

.order-item {
    display: flex;
    gap: 20px;
    padding: 20px;
    background-color: #f8f9fa;
    border: 1px solid var(--border-color-9);
}

.order-item-thumbnail {
    width: 80px;
    height: 80px;
    flex-shrink: 0;
}

.order-item-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border: 1px solid var(--border-color-9);
}

.order-item-info {
    flex: 1;
}

.order-item-name {
    font-size: 16px;
    font-weight: 700;
    color: var(--ltn__heading-color);
    margin-bottom: 10px;
    font-family: var(--primary-font);
}

.order-item-details {
    display: flex;
    gap: 20px;
    font-size: 14px;
    color: var(--ltn__paragraph-color);
}

.order-item-quantity,
.order-item-price {
    font-weight: 600;
}

.order-summary {
    background-color: #f8f9fa;
    padding: 25px;
    margin-bottom: 30px;
    border: 1px solid var(--border-color-9);
}

.order-summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border-color-9);
}

.order-summary-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.summary-label {
    font-weight: 600;
    color: var(--ltn__paragraph-color);
}

.summary-value {
    font-weight: 700;
    color: var(--ltn__heading-color);
    font-family: var(--primary-font);
    text-align: right;
}

.order-details-footer {
    text-align: center;
    padding-top: 20px;
    border-top: 2px solid var(--border-color-9);
}

.download-invoice-btn {
    background-color: #28a745;
    color: var(--white);
    border-color: #28a745;
    padding: 15px 40px;
    font-size: 16px;
    font-weight: 600;
    text-transform: uppercase;
}

.download-invoice-btn:hover {
    background-color: #218838;
    border-color: #1e7e34;
    color: var(--white);
}

.download-invoice-btn i {
    margin-right: 10px;
}

@media (max-width: 991px) {
    .order-card {
        margin-bottom: 20px;
    }
    
    .order-item {
        flex-direction: column;
    }
    
    .order-item-thumbnail {
        width: 100%;
        height: 200px;
    }
    
    .order-item-details {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<?php get_footer(); ?>
