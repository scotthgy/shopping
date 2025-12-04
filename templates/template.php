<?php
include_once 'Processes/OrderItem.php';
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <link rel="stylesheet" href="templates/template.css">
    <link rel="stylesheet" href="contentPages/content.css">
    
    <style>
    /* Shopping Cart Styles */
    .cart-page {
      background: linear-gradient(180deg, #FBF8F5 0%, #FFFFFF 50%);
      min-height: 100vh;
      padding: 50px 0 80px;
    }
    .cart-wrapper {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 30px;
    }
    .cart-header-section {
      text-align: center;
      margin-bottom: 60px;
      animation: fadeInDown 0.6s ease;
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .cart-main-title {
      font-size: 3.5rem;
      font-weight: 900;
      background: linear-gradient(135deg, #3E2723 0%, #6D4C41 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 15px;
      text-transform: uppercase;
      letter-spacing: 3px;
    }
    .cart-description {
      font-size: 1.2rem;
      color: #8D6E63;
      font-weight: 500;
    }
    .cart-grid {
      display: grid;
      grid-template-columns: 1fr 480px;
      gap: 50px;
      align-items: start;
    }
    .items-container {
      animation: fadeInLeft 0.6s ease;
    }
    @keyframes fadeInLeft {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
    }
    .cart-item-box {
      background: white;
      border-radius: 25px;
      padding: 35px;
      margin-bottom: 25px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.06);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      border: 2px solid transparent;
      position: relative;
      overflow: hidden;
    }
    .cart-item-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #D4A574, #C89A5E);
      transform: scaleX(0);
      transition: transform 0.4s ease;
    }
    .cart-item-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 45px rgba(212, 165, 116, 0.2);
      border-color: #D4A574;
    }
    .cart-item-box:hover::before {
      transform: scaleX(1);
    }
    .item-content {
      display: grid;
      grid-template-columns: 160px 1fr;
      gap: 30px;
      align-items: center;
    }
    .item-product-image {
      width: 160px;
      height: 160px;
      object-fit: cover;
      border-radius: 18px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.12);
      transition: transform 0.3s ease;
    }
    .cart-item-box:hover .item-product-image {
      transform: scale(1.05);
    }
    .item-product-name {
      font-size: 2rem;
      font-weight: 800;
      color: #3E2723;
      margin-bottom: 12px;
      line-height: 1.2;
    }
    .item-unit-price {
      font-size: 1.6rem;
      color: #D4A574;
      font-weight: 700;
      margin-bottom: 18px;
    }
    .item-detail-row {
      display: flex;
      align-items: center;
      font-size: 1.05rem;
      color: #6D4C41;
      margin-bottom: 8px;
      font-weight: 500;
    }
    .item-detail-row i {
      color: #D4A574;
      margin-right: 10px;
      width: 20px;
      font-size: 1.1rem;
    }
    .item-controls {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 25px;
      padding-top: 25px;
      border-top: 2px solid #F5F5F5;
    }
    .quantity-section {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .quantity-label {
      font-weight: 700;
      color: #3E2723;
      font-size: 1.1rem;
    }
    .quantity-input-field {
      width: 90px;
      padding: 12px;
      border: 3px solid #D4A574;
      border-radius: 12px;
      text-align: center;
      font-size: 1.3rem;
      font-weight: 800;
      color: #3E2723;
      transition: all 0.3s ease;
      background: #FBF8F5;
    }
    .quantity-input-field:focus {
      outline: none;
      border-color: #C89A5E;
      box-shadow: 0 0 0 4px rgba(212, 165, 116, 0.15);
      background: white;
    }
    .item-right-section {
      display: flex;
      align-items: center;
      gap: 25px;
    }
    .subtotal-display {
      font-size: 2rem;
      font-weight: 900;
      color: #3E2723;
      letter-spacing: 0.5px;
    }
    .remove-item-btn {
      background: linear-gradient(135deg, #E53935 0%, #C62828 100%);
      color: white;
      border: none;
      padding: 14px 28px;
      border-radius: 30px;
      cursor: pointer;
      font-weight: 700;
      font-size: 1rem;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(229, 57, 53, 0.3);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .remove-item-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(229, 57, 53, 0.4);
    }
    .summary-sidebar {
      background: linear-gradient(135deg, #D4A574 0%, #C89A5E 100%);
      border-radius: 25px;
      padding: 35px;
      color: white;
      box-shadow: 0 15px 50px rgba(212, 165, 116, 0.4);
      position: sticky;
      top: 20px;
      animation: fadeInRight 0.6s ease;
      height: fit-content;
    }
    @keyframes fadeInRight {
      from { opacity: 0; transform: translateX(30px); }
      to { opacity: 1; transform: translateX(0); }
    }
    .summary-header {
      font-size: 1.8rem;
      font-weight: 900;
      text-align: center;
      margin-bottom: 25px;
      text-transform: uppercase;
      letter-spacing: 2px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }
    .total-display-box {
      background: rgba(255, 255, 255, 0.3);
      border-radius: 20px;
      padding: 25px;
      text-align: center;
      margin-bottom: 30px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .total-text {
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 2px;
      opacity: 0.95;
    }
    .total-amount-big {
      font-size: 3.2rem;
      font-weight: 900;
      text-shadow: 3px 3px 6px rgba(0,0,0,0.15);
      letter-spacing: 1px;
    }
    .checkout-form-box {
      background: white;
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .input-group {
      margin-bottom: 16px;
    }
    .input-label {
      display: flex;
      align-items: center;
      color: #3E2723;
      font-weight: 700;
      margin-bottom: 8px;
      font-size: 0.9rem;
      gap: 8px;
    }
    .input-label i {
      color: #D4A574;
      font-size: 1rem;
    }
    .input-field {
      width: 100%;
      padding: 12px 14px;
      border: 2px solid #E8DDD1;
      border-radius: 12px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      background: #FAFAFA;
    }
    .input-field:focus {
      outline: none;
      border-color: #D4A574;
      box-shadow: 0 0 0 4px rgba(212, 165, 116, 0.1);
      background: white;
    }
    .card-fields-row {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 12px;
    }
    .complete-order-btn {
      width: 100%;
      background: linear-gradient(135deg, #3E2723 0%, #5D4037 100%);
      color: white;
      padding: 16px;
      border: none;
      border-radius: 50px;
      font-size: 1.2rem;
      font-weight: 900;
      cursor: pointer;
      margin-top: 20px;
      text-transform: uppercase;
      letter-spacing: 2px;
      transition: all 0.4s ease;
      box-shadow: 0 10px 30px rgba(62, 39, 35, 0.35);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    .complete-order-btn:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 40px rgba(62, 39, 35, 0.45);
    }
    .empty-state {
      text-align: center;
      padding: 120px 40px;
      background: white;
      border-radius: 30px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.08);
      grid-column: 1 / -1;
      animation: fadeIn 0.6s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .empty-icon {
      font-size: 7rem;
      color: #D4A574;
      margin-bottom: 35px;
      animation: bounce 2s infinite;
    }
    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-20px); }
    }
    .empty-state h2 {
      font-size: 2.8rem;
      color: #3E2723;
      font-weight: 900;
      margin-bottom: 20px;
    }
    .empty-state p {
      color: #8D6E63;
      font-size: 1.4rem;
      margin-bottom: 45px;
      font-weight: 500;
    }
    .shop-now-link {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      background: linear-gradient(135deg, #D4A574 0%, #C89A5E 100%);
      color: white;
      padding: 20px 60px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 800;
      font-size: 1.3rem;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(212, 165, 116, 0.35);
    }
    .shop-now-link:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 35px rgba(212, 165, 116, 0.45);
      color: white;
    }
    @media (max-width: 1200px) {
      .cart-grid { grid-template-columns: 1fr 420px; gap: 35px; }
    }
    @media (max-width: 992px) {
      .cart-grid { grid-template-columns: 1fr; gap: 40px; }
      .summary-sidebar { position: static; }
      .item-content { grid-template-columns: 1fr; }
      .item-controls { flex-direction: column; gap: 20px; align-items: stretch; }
      .item-right-section { justify-content: space-between; width: 100%; }
    }
    @media (max-width: 576px) {
      .cart-main-title { font-size: 2.5rem; }
      .total-amount-big { font-size: 3rem; }
      .cart-item-box { padding: 25px; }
    }
    </style>
    
    <title class="pageTitle"></title>    
  </head>

  <body onload="setFooterCurrentYear()">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
          <a class="navbar-brand" id="navLogo" href="index.php">Luca&apos;s Loaves</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100">
              <li class="nav-item ps-5 py-2">
                <a class="nav-link " href="products.php">Products</a>
              </li>
              <li class="nav-item ps-5 py-2">
                <a class="nav-link" href="breadMakingClass.php">Bread Making Class</a>
              </li>
              <li class="nav-item ps-5 py-2">
                <a class="nav-link" href="careers.php">Careers</a>
              </li>
              <li class="nav-item ps-5 py-2">
                <a class="nav-link" href="aboutUs.php">About Us</a>
              </li>
              <li class="nav-item ps-5 py-2">
                <a class="nav-link" href="contact.php">Contact</a>
              </li>
              <li class="nav-item ps-5" id="shoppingCart">
                <a class="nav-link" href="shoppingCart.php">
                  <i class="fas fa-shopping-cart"></i>
                  <sup>
                    <span class='badge badge-primary rounded-circle bg-danger d-none'></span>
                  </sup>
                </a>
              </li>
          </div>
        </div>
      </nav>
    <main>
      <?php include($pageContent);?>
    </main>
    <footer>
      <div class="container-fluid bg-dark">
        <div class="container">
          <div class="row py-5" id="sitemap-row">
            <div class="col-md-4 d-none d-md-block">
              <a class="text-decoration-none text-center" id="footerLogo" href="index.php"><h1>Luca&apos;s Loaves</h1></a>
            </div>
            <div class="col-md-4 col-sm-12">
              <ul class="list-unstyled">
                <li class="sitemapItem"><a href="products.php">Products</a></li>
                <li class="sitemapItem"><a href="breadMakingClass.php">Bread Making Class</a></li>
                <li class="sitemapItem"><a href="careers.php">Careers</a></li>
                <li class="sitemapItem"><a href="aboutUs.php">About Us</a></li>
                <li class="sitemapItem"><a href="contact.php">Contact</a></li>
                <li class="sitemapItem"><a href="privacy.php">Privacy Policy</a></li>
              </ul>
            </div>
            <div class="col-md-4 col-sm-12 pt-3" id="footerSocial">
              <ul class="list-unstyled">
              <li class="d-inline"><a href="https://www.facebook.com/ACBICollege/" target="_blank"><i class="fab fa-facebook fa-2x"></i></a></li>
                <li class="d-inline"><a href="https://au.linkedin.com/school/acbicollege/" target="_blank"><i class="fab fa-linkedin-in fa-2x px-3"></i></a></li>
                <li class="d-inline"><a href="https://www.instagram.com/acbicollege/?hl=en" target="_blank"><i class="fab fa-instagram fa-2x"></i></i></a></li>
              </ul>
            </div>
          </div>
          <div class="row copyright text-center">
              <p>COPYRIGHT&copy; <span class="currentYear"></span> Luca's Loaves Pty Ltd. All rights reserved.</p>
          </div>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/0dd329fe0a.js" crossorigin="anonymous"></script>
    <script src="lucaLoaves.js"></script>
    <script>
      window.addEventListener("load", function(){
        const serverFileGetNumBerOfItemsBought = "Processes/sendNumberOfItemsBought.php";
        ajaxGetDataFromServer(serverFileGetNumBerOfItemsBought, function(parNumberOfItemsBought){
          if(parNumberOfItemsBought > 0)
          {
            document.querySelector(".badge").classList.remove("d-none");
            document.querySelector(".badge").classList.add("d-inline");
            document.querySelector(".badge").innerHTML = parNumberOfItemsBought;
          }
          else
          {
            document.querySelector(".badge").classList.remove("d-inline");
            document.querySelector(".badge").classList.add("d-none");
          }
        });
      });
    </script>
  </body>
</html>