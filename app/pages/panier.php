<?php
/**
 * Template Name: Panier
 */
$page_title = 'Panier';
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

    <!-- SHOPING CART AREA START -->
    <div class="liton__shoping-cart-area mb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-area text-center mb-50">
                        <h1 class="section-title">Finalisez votre commande</h1>
                    </div>
                    
                    <div class="shoping-cart-inner">
                        <div class="shoping-cart-table table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="cart-product-remove">Supprimer</th>
                                        <th class="cart-product-image">Image</th>
                                        <th class="cart-product-info">Produit</th>
                                        <th class="cart-product-price">Prix</th>
                                        <th class="cart-product-quantity">Quantité</th>
                                        <th class="cart-product-subtotal">Sous-total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="cart-product-remove">
                                            <button type="button" class="remove-item-btn" title="Supprimer">&times;</button>
                                        </td>
                                        <td class="cart-product-image">
                                            <a href="#"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/product/1.png" alt="Produit"></a>
                                        </td>
                                        <td class="cart-product-info">
                                            <h4><a href="#">Stéthoscope Digital</a></h4>
                                        </td>
                                        <td class="cart-product-price">1 490,00 MAD</td>
                                        <td class="cart-product-quantity">
                                            <div class="cart-plus-minus">
                                                <input type="text" value="02" name="qtybutton" class="cart-plus-minus-box">
                                            </div>
                                        </td>
                                        <td class="cart-product-subtotal">2 980,00 MAD</td>
                                    </tr>
                                    <tr>
                                        <td class="cart-product-remove">
                                            <button type="button" class="remove-item-btn" title="Supprimer">&times;</button>
                                        </td>
                                        <td class="cart-product-image">
                                            <a href="#"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/product/2.png" alt="Produit"></a>
                                        </td>
                                        <td class="cart-product-info">
                                            <h4><a href="#">Conteneurs Cosmétiques</a></h4>
                                        </td>
                                        <td class="cart-product-price">850,00 MAD</td>
                                        <td class="cart-product-quantity">
                                            <div class="cart-plus-minus">
                                                <input type="text" value="02" name="qtybutton" class="cart-plus-minus-box">
                                            </div>
                                        </td>
                                        <td class="cart-product-subtotal">1 700,00 MAD</td>
                                    </tr>
                                    <tr>
                                        <td class="cart-product-remove">
                                            <button type="button" class="remove-item-btn" title="Supprimer">&times;</button>
                                        </td>
                                        <td class="cart-product-image">
                                            <a href="#"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/product/3.png" alt="Produit"></a>
                                        </td>
                                        <td class="cart-product-info">
                                            <h4><a href="#">Spray Antiseptique</a></h4>
                                        </td>
                                        <td class="cart-product-price">750,00 MAD</td>
                                        <td class="cart-product-quantity">
                                            <div class="cart-plus-minus">
                                                <input type="text" value="02" name="qtybutton" class="cart-plus-minus-box">
                                            </div>
                                        </td>
                                        <td class="cart-product-subtotal">1 500,00 MAD</td>
                                    </tr>
                                    <tr class="cart-coupon-row">
                                        <td colspan="6">
                                            <div class="cart-coupon">
                                                <input type="text" name="cart-coupon" placeholder="Code promo">
                                                <button type="submit" class="btn theme-btn-2 btn-effect-2">Appliquer le code</button>
                                            </div>
                                        </td>
                                        <td>
                                            <button type="submit" class="btn theme-btn-2 btn-effect-2 update-cart-btn">Mettre à jour le panier</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="shoping-cart-total mt-50">
                            <h4>Total du panier</h4>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Sous-total</td>
                                        <td>6 180,00 MAD</td>
                                    </tr>
                                    <tr>
                                        <td>Livraison et manutention</td>
                                        <td>150,00 MAD</td>
                                    </tr>
                                    <tr>
                                        <td>TVA</td>
                                        <td>1 236,00 MAD</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total de la commande</strong></td>
                                        <td><strong>7 566,00 MAD</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="btn-wrapper text-right">
                                <a href="<?php echo esc_url( home_url( '/commande' ) ); ?>" class="theme-btn-1 btn btn-effect-1">Procéder au paiement</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SHOPING CART AREA END -->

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
    
    // Quantity increment/decrement functionality
    const quantityInputs = document.querySelectorAll('.cart-plus-minus-box');
    
    quantityInputs.forEach(input => {
        const wrapper = input.closest('.cart-plus-minus');
        if (!wrapper) return;
        
        // Create increment/decrement buttons if they don't exist
        if (!wrapper.querySelector('.dec')) {
            const decBtn = document.createElement('button');
            decBtn.className = 'dec qtybutton';
            decBtn.textContent = '-';
            decBtn.type = 'button';
            
            const incBtn = document.createElement('button');
            incBtn.className = 'inc qtybutton';
            incBtn.textContent = '+';
            incBtn.type = 'button';
            
            wrapper.insertBefore(decBtn, input);
            wrapper.appendChild(incBtn);
            
            // Add event listeners
            decBtn.addEventListener('click', function() {
                let value = parseInt(input.value) || 1;
                if (value > 1) {
                    input.value = value - 1;
                    updateSubtotal(input);
                }
            });
            
            incBtn.addEventListener('click', function() {
                let value = parseInt(input.value) || 1;
                input.value = value + 1;
                updateSubtotal(input);
            });
            
            input.addEventListener('change', function() {
                updateSubtotal(input);
            });
        }
    });
    
    // Update subtotal when quantity changes
    function updateSubtotal(input) {
        const row = input.closest('tr');
        if (!row) return;
        
        const priceCell = row.querySelector('.cart-product-price');
        const subtotalCell = row.querySelector('.cart-product-subtotal');
        
        if (priceCell && subtotalCell) {
            const priceText = priceCell.textContent.replace(/[^\d,]/g, '').replace(',', '.');
            const price = parseFloat(priceText) || 0;
            const quantity = parseInt(input.value) || 1;
            const subtotal = price * quantity;
            
            subtotalCell.textContent = subtotal.toLocaleString('fr-FR', { 
                minimumFractionDigits: 2, 
                maximumFractionDigits: 2 
            }) + ' MAD';
            
            updateCartTotal();
        }
    }
    
    // Update cart total
    function updateCartTotal() {
        const subtotals = document.querySelectorAll('.cart-product-subtotal');
        let total = 0;
        
        subtotals.forEach(cell => {
            const valueText = cell.textContent.replace(/[^\d,]/g, '').replace(',', '.');
            total += parseFloat(valueText) || 0;
        });
        
        const subtotalCell = document.querySelector('.shoping-cart-total tbody tr:first-child td:last-child');
        if (subtotalCell) {
            subtotalCell.textContent = total.toLocaleString('fr-FR', { 
                minimumFractionDigits: 2, 
                maximumFractionDigits: 2 
            }) + ' MAD';
        }
        
        // Update order total (subtotal + shipping + VAT)
        const shipping = 150.00;
        const vat = total * 0.20; // 20% VAT
        const orderTotal = total + shipping + vat;
        
        const shippingCell = document.querySelector('.shoping-cart-total tbody tr:nth-child(2) td:last-child');
        const vatCell = document.querySelector('.shoping-cart-total tbody tr:nth-child(3) td:last-child');
        const orderTotalCell = document.querySelector('.shoping-cart-total tbody tr:last-child td:last-child strong');
        
        if (shippingCell) {
            shippingCell.textContent = shipping.toLocaleString('fr-FR', { 
                minimumFractionDigits: 2, 
                maximumFractionDigits: 2 
            }) + ' MAD';
        }
        
        if (vatCell) {
            vatCell.textContent = vat.toLocaleString('fr-FR', { 
                minimumFractionDigits: 2, 
                maximumFractionDigits: 2 
            }) + ' MAD';
        }
        
        if (orderTotalCell) {
            orderTotalCell.textContent = orderTotal.toLocaleString('fr-FR', { 
                minimumFractionDigits: 2, 
                maximumFractionDigits: 2 
            }) + ' MAD';
        }
    }
    
    // Remove item functionality
    const removeButtons = document.querySelectorAll('.remove-item-btn');
    removeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet article du panier ?')) {
                const row = this.closest('tr');
                if (row) {
                    row.remove();
                    updateCartTotal();
                }
            }
        });
    });
    
    // Update cart button
    const updateCartBtn = document.querySelector('.update-cart-btn');
    if (updateCartBtn) {
        updateCartBtn.addEventListener('click', function(e) {
            e.preventDefault();
            updateCartTotal();
            alert('Panier mis à jour avec succès !');
        });
    }
})();
</script>

<style>
.cart-product-remove button.remove-item-btn {
    background: none;
    border: none;
    font-size: 24px;
    color: #dc3545;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.cart-product-remove button.remove-item-btn:hover {
    background-color: #dc3545;
    color: var(--white);
    border-radius: 50%;
}

.cart-plus-minus {
    position: relative;
    display: inline-block;
    width: 120px;
}

.cart-plus-minus input.cart-plus-minus-box {
    width: 100%;
    height: 50px;
    text-align: center;
    border: 2px solid var(--border-color-9);
    padding: 0 40px;
    font-size: 16px;
    font-weight: 600;
}

.cart-plus-minus .qtybutton {
    position: absolute;
    top: 0;
    width: 40px;
    height: 50px;
    background-color: var(--ltn__secondary-color);
    color: var(--white);
    border: none;
    cursor: pointer;
    font-size: 18px;
    font-weight: 700;
    transition: background-color 0.3s ease;
}

.cart-plus-minus .qtybutton:hover {
    background-color: var(--ltn__primary-color);
}

.cart-plus-minus .dec {
    left: 0;
    border-right: 1px solid rgba(255, 255, 255, 0.2);
}

.cart-plus-minus .inc {
    right: 0;
    border-left: 1px solid rgba(255, 255, 255, 0.2);
}

.cart-coupon {
    display: flex;
    gap: 15px;
    align-items: center;
}

.cart-coupon input {
    flex: 1;
    max-width: 300px;
    height: 50px;
    padding: 0 20px;
    border: 2px solid var(--border-color-9);
}

.cart-coupon button,
.update-cart-btn {
    height: 50px;
    padding: 0 30px;
    white-space: nowrap;
}

.shoping-cart-table table {
    width: 100%;
    border-collapse: collapse;
}

.shoping-cart-table thead th {
    padding: 20px;
    text-align: left;
    border-bottom: 2px solid var(--border-color-9);
    font-weight: 700;
    color: var(--ltn__heading-color);
    font-family: var(--primary-font);
}

.shoping-cart-table tbody td {
    padding: 20px;
    border-bottom: 1px solid var(--border-color-9);
    vertical-align: middle;
}

.cart-product-image img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border: 1px solid var(--border-color-9);
}

.cart-product-info h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

.cart-product-info h4 a {
    color: var(--ltn__heading-color);
    text-decoration: none;
    transition: color 0.3s ease;
}

.cart-product-info h4 a:hover {
    color: var(--ltn__secondary-color);
}

.cart-product-price,
.cart-product-subtotal {
    font-weight: 700;
    color: var(--ltn__heading-color);
    font-family: var(--primary-font);
}

.shoping-cart-total {
    background-color: #f8f9fa;
    padding: 30px;
    border: 2px solid var(--border-color-9);
}

.shoping-cart-total h4 {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 20px;
    color: var(--ltn__heading-color);
    font-family: var(--primary-font);
}

.shoping-cart-total table {
    width: 100%;
    margin-bottom: 20px;
}

.shoping-cart-total table td {
    padding: 15px 0;
    border-bottom: 1px solid var(--border-color-9);
}

.shoping-cart-total table tr:last-child td {
    border-bottom: none;
    font-size: 18px;
}

@media (max-width: 991px) {
    .shoping-cart-table {
        overflow-x: auto;
    }
    
    .cart-coupon {
        flex-direction: column;
        align-items: stretch;
    }
    
    .cart-coupon input {
        max-width: 100%;
    }
}
</style>

<?php get_footer(); ?>
