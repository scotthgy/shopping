<?php
  $pageContent = "contentPages/contentHomeBaker.php";
  include("templates/template.php");
?>
<style>
/* ===== BAKER THEME STYLES ===== */

/* Hero Section */
.hero-banner {
  position: relative;
  height: 650px;
  background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
              url('images/hero-bakery.jpg');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-align: center;
}

.hero-content h1 {
  font-size: 4rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 2px;
  margin-bottom: 20px;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.hero-content p {
  font-size: 1.5rem;
  margin-bottom: 30px;
  font-weight: 300;
}

.hero-btn {
  background: #D4A574;
  color: white;
  padding: 15px 50px;
  font-size: 1.2rem;
  font-weight: 600;
  border: none;
  border-radius: 50px;
  text-decoration: none;
  display: inline-block;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(212, 165, 116, 0.4);
}

.hero-btn:hover {
  background: #C89A5E;
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(212, 165, 116, 0.6);
  color: white;
}

/* Section Titles */
.section-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #3E2723;
  margin-bottom: 15px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.section-subtitle {
  font-size: 1.1rem;
  color: #6D4C41;
  margin-bottom: 50px;
}

/* Feature Cards */
.feature-card {
  padding: 40px 30px;
  background: white;
  border-radius: 10px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  text-align: center;
  height: 100%;
}

.feature-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.feature-icon {
  font-size: 3.5rem;
  color: #D4A574;
  margin-bottom: 25px;
}

.feature-card h4 {
  font-size: 1.4rem;
  font-weight: 700;
  color: #3E2723;
  margin-bottom: 15px;
}

.feature-card p {
  color: #6D4C41;
  line-height: 1.8;
}

/* Product Cards - Improved */
.product-card {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 5px 25px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  height: 100%;
}

.product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 35px rgba(0,0,0,0.2);
}

.product-card img {
  width: 100%;
  height: 250px;
  object-fit: cover;
}

.product-card-body {
  padding: 25px;
  text-align: center;
}

.product-name {
  font-size: 1.5rem;
  font-weight: 700;
  color: #3E2723;
  margin-bottom: 10px;
}

.product-price {
  font-size: 1.8rem;
  color: #D4A574;
  font-weight: 700;
  margin-bottom: 20px;
}

.product-btn {
  background: #D4A574;
  color: white;
  padding: 12px 40px;
  border-radius: 50px;
  border: none;
  font-weight: 600;
  transition: all 0.3s ease;
  cursor: pointer;
}

.product-btn:hover {
  background: #C89A5E;
  transform: scale(1.05);
  color: white;
}

/* About Section */
.about-section {
  background: #FFF8E1;
  padding: 80px 0;
}

.about-img {
  border-radius: 15px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.15);
  width: 100%;
}

.about-content {
  padding: 40px;
}

.about-content h2 {
  font-size: 2.5rem;
  font-weight: 700;
  color: #3E2723;
  margin-bottom: 20px;
}

.about-content p {
  font-size: 1.1rem;
  line-height: 1.8;
  color: #6D4C41;
  margin-bottom: 15px;
}

.about-list {
  list-style: none;
  padding: 0;
}

.about-list li {
  font-size: 1.1rem;
  color: #6D4C41;
  padding: 10px 0;
  padding-left: 30px;
  position: relative;
}

.about-list li:before {
  content: "✓";
  position: absolute;
  left: 0;
  color: #D4A574;
  font-weight: 900;
  font-size: 1.3rem;
}

/* Class Section */
.class-section {
  background: white;
  padding: 80px 0;
}

.class-card {
  background: linear-gradient(135deg, #D4A574 0%, #C89A5E 100%);
  color: white;
  padding: 60px;
  border-radius: 15px;
  text-align: center;
  box-shadow: 0 10px 40px rgba(212, 165, 116, 0.3);
}

.class-card h3 {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 20px;
}

.class-card p {
  font-size: 1.2rem;
  margin-bottom: 30px;
  opacity: 0.95;
}

.class-btn {
  background: white;
  color: #D4A574;
  padding: 15px 50px;
  border-radius: 50px;
  text-decoration: none;
  display: inline-block;
  font-weight: 700;
  font-size: 1.1rem;
  transition: all 0.3s ease;
}

.class-btn:hover {
  transform: scale(1.05);
  box-shadow: 0 5px 20px rgba(255,255,255,0.3);
  color: #C89A5E;
}

/* Testimonials */
.testimonial-card {
  background: white;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  text-align: center;
  height: 100%;
}

.testimonial-text {
  font-style: italic;
  font-size: 1.1rem;
  color: #6D4C41;
  margin-bottom: 20px;
  line-height: 1.8;
}

.testimonial-author {
  font-weight: 700;
  color: #3E2723;
  font-size: 1rem;
}

.testimonial-stars {
  color: #FFB300;
  margin-bottom: 15px;
  font-size: 1.2rem;
}
</style>

<script type="text/javascript">
  setPageTitle("Home - Luca's Loaves Artisan Bakery");
</script>