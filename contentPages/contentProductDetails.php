<style>
/* Modern Product Details - Baker Theme */
.product-details-section {
  max-width: 1400px;
  margin: 60px auto;
  padding: 0 30px;
}

.product-details-container {
  background: white;
  border-radius: 20px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.08);
  overflow: hidden;
}

.product-image-side {
  background: #f8f4f0;
  padding: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.product-main-image {
  width: 100%;
  max-width: 550px;
  height: auto;
  border-radius: 15px;
  box-shadow: 0 15px 50px rgba(0,0,0,0.15);
  object-fit: cover;
}

.product-info-side {
  padding: 60px;
}

.product-category {
  display: inline-block;
  background: #D4A574;
  color: white;
  padding: 8px 20px;
  border-radius: 30px;
  font-size: 0.85rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 20px;
}

.product-details-title {
  font-size: 3rem;
  font-weight: 800;
  color: #3E2723;
  margin-bottom: 20px;
  line-height: 1.2;
}

.product-details-price {
  font-size: 2.8rem;
  color: #D4A574;
  font-weight: 700;
  margin-bottom: 30px;
}

.product-order-form {
  background: #F9F6F3;
  border-radius: 15px;
  padding: 35px;
  margin-top: 30px;
}

.form-field {
  margin-bottom: 25px;
}

.form-field label {
  display: block;
  font-weight: 700;
  color: #3E2723;
  margin-bottom: 10px;
  font-size: 1.05rem;
}

.form-field input {
  width: 100%;
  padding: 15px 20px;
  border: 2px solid #E0D5C7;
  border-radius: 12px;
  font-size: 1.05rem;
  transition: all 0.3s ease;
  background: white;
}

.form-field input:focus {
  outline: none;
  border-color: #D4A574;
  box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
}

.add-to-cart-btn {
  width: 100%;
  background: linear-gradient(135deg, #3E2723 0%, #5D4037 100%);
  color: white;
  padding: 20px;
  border: none;
  border-radius: 50px;
  font-size: 1.3rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  text-transform: uppercase;
  letter-spacing: 2px;
  margin-top: 20px;
  box-shadow: 0 8px 25px rgba(62, 39, 35, 0.3);
}

.add-to-cart-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 35px rgba(62, 39, 35, 0.4);
}

.add-to-cart-btn:active {
  transform: translateY(-1px);
}

.product-description-section {
  margin-top: 60px;
  padding: 50px;
  background: white;
  border-radius: 20px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.06);
}

.description-title {
  font-size: 2rem;
  font-weight: 700;
  color: #3E2723;
  margin-bottom: 25px;
  border-bottom: 3px solid #D4A574;
  padding-bottom: 15px;
}

.description-text {
  font-size: 1.15rem;
  line-height: 1.8;
  color: #6D4C41;
}

.product-features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-top: 40px;
}

.feature-badge {
  background: #F9F6F3;
  padding: 20px;
  border-radius: 12px;
  text-align: center;
  border: 2px solid #E0D5C7;
}

.feature-badge i {
  font-size: 2rem;
  color: #D4A574;
  margin-bottom: 10px;
}

.feature-badge p {
  margin: 0;
  font-weight: 600;
  color: #3E2723;
  font-size: 0.95rem;
}

@media (max-width: 768px) {
  .product-details-title {
    font-size: 2rem;
  }
  
  .product-details-price {
    font-size: 2rem;
  }
  
  .product-info-side {
    padding: 30px;
  }
  
  .product-image-side {
    padding: 30px;
  }
}
</style>

<div class="product-details-section">
  <div class="product-details-container">
    <div class="row g-0">
      
      <!-- LEFT: PRODUCT IMAGE -->
      <div class="col-lg-6">
        <div class="product-image-side">
          <img 
            class="product-main-image"
            src="images/productImages/<?php echo $_SESSION['PRODUCT_IMAGE']; ?>" 
            alt="<?php echo $_SESSION['PRODUCT_NAME']; ?>">
        </div>
      </div>

      <!-- RIGHT: PRODUCT DETAILS -->
      <div class="col-lg-6">
        <div class="product-info-side">
          
          <span class="product-category">
            <i class="fas fa-bread-slice"></i> Artisan Sourdough
          </span>
          
          <h1 class="product-details-title">
            <?php echo $_SESSION['PRODUCT_NAME']; ?>
          </h1>

          <div class="product-details-price">
            $<?php echo number_format((float)$_SESSION['UNIT_PRICE'], 2); ?>
          </div>

          <!-- ORDER FORM -->
          <form action="Processes/processShoppingCart.php" method="post" class="product-order-form">
            
            <input type="hidden" name="unitPrice" value="<?php echo $_SESSION['UNIT_PRICE']; ?>">
            <input type="hidden" name="productNumber" value="<?php echo $_SESSION['PRODUCT_NUMBER']; ?>">

            <div class="form-field">
              <label for="tbQuantity">
                <i class="fas fa-shopping-basket"></i> Quantity
              </label>
              <input type="number" id="tbQuantity" name="tbQuantity" min="1" value="1">
            </div>

            <div class="form-field">
              <label for="tbPickUpDate">
                <i class="fas fa-calendar-alt"></i> Pick-up Date
              </label>
              <input type="date" id="tbPickUpDate" name="tbPickUpDate" required>
            </div>

            <div class="form-field">
              <label for="tbPickUpTime">
                <i class="fas fa-clock"></i> Pick-up Time
              </label>
              <input type="time" id="tbPickUpTime" name="tbPickUpTime" min="07:00" max="16:00" value="07:00" required>
            </div>

            <button type="submit" name="SHOPPINGCART" class="add-to-cart-btn">
              <i class="fas fa-cart-plus"></i> Add to Cart
            </button>
          </form>

          <!-- PRODUCT FEATURES -->
          <div class="product-features">
            <div class="feature-badge">
              <i class="fas fa-leaf"></i>
              <p>100% Organic</p>
            </div>
            <div class="feature-badge">
              <i class="fas fa-heart"></i>
              <p>Handcrafted</p>
            </div>
            <div class="feature-badge">
              <i class="fas fa-clock"></i>
              <p>Slow Fermented</p>
            </div>
            <div class="feature-badge">
              <i class="fas fa-sun"></i>
              <p>Solar Powered</p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- DESCRIPTION SECTION -->
  <div class="product-description-section">
    <h2 class="description-title">
      <i class="fas fa-info-circle"></i> About This Bread
    </h2>
    <p class="description-text">
      <?php echo $_SESSION['PRODUCT_DESCRIPTION']; ?>
    </p>
  </div>

</div>

<script>
// Set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
  const dateInput = document.getElementById('tbPickUpDate');
  const today = new Date().toISOString().split('T')[0];
  dateInput.setAttribute('min', today);
  dateInput.value = today;
});
</script>