@extends('layouts.app')
@section('content')



<style>
  .hero-section {
  margin-top: 185px;
  height: 600px;
  background-image: url("https://images.unsplash.com/photo-1586201375761-83865001e31c");
  background-size: cover;
  background-position: center;
  border-radius: 25px;
  overflow: hidden;
}

.hero-overlay {
  height: 100%;
  background: rgba(0,0,0,0.6);
  color: white;
  text-align: center;
  padding: 40px 20px;

  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.hero-overlay h1 {
  font-size: 3.2rem;
  margin-bottom: 10px;
}

.hero-overlay p {
  font-size: 1.3rem;
  margin-bottom: 25px;
  opacity: 0.9;
}

/* Buttons */
.hero-buttons {
  display: flex;
  gap: 15px;
  margin-bottom: 35px;
}

.btn-primary, .btn-secondary {
  padding: 12px 28px;
  border-radius: 30px;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
}

.btn-primary {
  background: #b62d2d;
  color: white;
}

.btn-secondary {
  background: #25D366;
  color: white;
}

.btn-primary:hover,
.btn-secondary:hover {
  transform: translateY(-3px);
}

/* Stats */
.hero-stats {
  display: flex;
  gap: 40px;
  margin-bottom: 40px;
}

.hero-stats h3 {
  font-size: 2rem;
  color: #ffcccb;
}

.hero-stats span {
  font-size: 0.95rem;
}

/* Cards */
.hero-cards {
  display: flex;
  gap: 25px;
  flex-wrap: wrap;
  justify-content: center;
}

.hero-card {
  background: white;
  color: black;
  width: 220px;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  transition: 0.4s;
}

.hero-card:hover {
  transform: translateY(-10px);
}

.hero-card img {
  width: 100%;
  height: 140px;
  object-fit: cover;
}

.hero-card h4 {
  padding: 15px;
  color: #b62d2d;
}

/* Brand strip */
.brand-strip {
  margin: 50px auto;
  display: flex;
  justify-content: center;
  gap: 40px;
  flex-wrap: wrap;
  opacity: 0.8;
}

.brand-strip img {
  height: 45px;
  filter: grayscale(100%);
  transition: 0.3s;
}

.brand-strip img:hover {
  filter: grayscale(0);
  transform: scale(1.1);
}

/* Mobile */
@media (max-width: 768px) {
  .hero-section {
    height: auto;
    padding-bottom: 40px;
  }

  .hero-overlay h1 {
    font-size: 2.2rem;
  }

  .hero-stats {
    flex-direction: column;
    gap: 15px;
  }
}


   body {
    margin: 0;
    padding: 0;
    background-color: #1f3f5f;
  }

  .carousel-item img {
    height: 350px;
    width: 30%;
    object-fit: cover;
    border-radius: 0px 40px 40px 0px; 
  }

  .carousel-caption {
    background-color: rgba(0, 0, 0, 0.6);
    padding: 10px 20px;
    border-radius: 10px;
  }

  .full-width-bg {
    width: 100%;
    
   background-color: aliceblue;
    padding: 40px 0;
  }

  #boxCarousel {
    width: 95%;
    max-width: 1580px;
    margin: 0 auto;
    border-radius: 15px;
    box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);

  background-image: url('/imgs/one.jpg');
  background-size: contain;
    padding: 20px;
  } 
  .full-width-bg {
  width: 100%;
  background-color: aliceblue;
  padding: 40px 0;
} 

/* Slider container */
 #boxCarousel {
  width: 95%;
  max-width: 1580px;
  margin: 0 auto;
  padding: 20px;
  border-radius: 18px;
  background-image: url('/imgs/one.jpg');
  background-size: cover;
  background-position: center;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
} */

/* Row */
.slide-row {
  display: flex;
  justify-content: space-between;
  gap: 20px;
}

/* Image Box */
.img-box {
  flex: 1;
  height: 320px;
  background: white;
  border-radius: 20px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.img-box:hover {
  transform: translateY(-6px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.25);
}

/* Image */
.img-box img {
  width: 100%;
  height: 100%;
  object-fit: contain;   /* 🔥 product images perfect */
  padding: 15px;
}

/* Caption */
.carousel-caption {
  background: rgba(0,0,0,0.6);
  padding: 10px 25px;
  border-radius: 12px;
}

/* Mobile */
@media (max-width: 768px) {
  .slide-row {
    flex-direction: column;
  }

  .img-box {
    height: 250px;
  }
}

/* Extra top spacing fix */
@media (max-width: 750px) {
  .full-width-bg {
    padding-top: 210px !important;
  }
}

  /*  */
.product-img {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.product-img:hover {
  transform: scale(1.05);
}

.product-text {
  font-weight: 600;
  margin-top: 10px;
  font-size: 16px;
}

@media (max-width: 576px) {
  .product-text {
    font-size: 14px;
  }

  .product-img {
    height: 120px;
  }
}
/*  */

.about-section {
  background-color: #fff;
  color: #333;
  text-align: center;
  padding: 60px 20px;
}

.about-section h2 {
  font-size: 32px;
  font-weight: bold;
  margin-bottom: 30px;
  color: #222;
}

.about-section p {
  font-size: 17px;
  line-height: 1.8;
  max-width: 850px;
  margin: 0 auto 20px auto;
  padding: 0 10px;
}

.about-section ul {
  list-style: none;
  padding: 0;
  margin-top: 20px;
  margin-bottom: 20px;
}

.about-section ul li {
  text-align: left;
  font-size: 16px;
  line-height: 1.6;
  margin-bottom: 8px;
  position: relative;
  padding-left: 25px;
}

.about-section ul li::before {
  content: '✔️';
  position: absolute;
  left: 0;
  color: green;
  font-weight: bold;
}
p,li{
  color: #fefefe;
}
/*  */
.enquiry-section input,
.enquiry-section textarea {
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 15px;
}

.enquiry-section .form-control:focus {
  border-color: #dc3545;
  box-shadow: 0 0 0 0.1rem rgba(220, 53, 69, 0.25);
}

.enquiry-section button {
  font-weight: 500;
}
/*  */
.site-footer {
  font-size: 15px;
  background-color: #212529;
  color: #ffffff;
}

.site-footer h5, .site-footer h6 {
  font-weight: 600;
}

.site-footer a:hover {
  text-decoration: underline;
}

.site-footer ul li {
  margin-bottom: 6px;
}
</style>




<div class="full-width-bg">
  <div class="container-fluid" style="margin-top: 80px; padding-top: 75px;">
    <div id="boxCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
<style>
   @media (max-width: 750px) {
            .full-width-bg {
                padding-top: 210px !important;
            }
            
        }
</style>
        <!-- Slide 1 -->
        <div class="carousel-item active">
          <div style="display: flex; justify-content: space-evenly;">
            <img src="/imgs/4.jpg" alt="Box 1">
            <img src="/imgs/2.png" alt="Box 2">
            <img src="/imgs/5.webp" alt="Box 3">
          </div>
          <div class="carousel-caption d-none d-md-block">
            <h5>Best Masale's</h5>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <div style="display: flex; justify-content: space-evenly;">
            <img src="/imgs/fortune.jpeg" alt="Box 2">
            <img src="/imgs/ok.jpg" alt="Box 2">
            <img src="/imgs/fortuneATA.jpeg" alt="Box 2">
          </div>
          <div class="carousel-caption d-none d-md-block">
            <h5>Oil & Atta`s</h5>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
          <div style="display: flex; justify-content: space-evenly;">
            <img src="/imgs/sunnyOil.jpg" alt="Box 3">
            <img src="/imgs/tatasaalt.png" alt="Box 3">
            <img src="/imgs/KIT.png" alt="Box 3">
          </div>
          <div class="carousel-caption d-none d-md-block">
            <h5>Kit & Others</h5>
          </div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#boxCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#boxCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>

      <div class="carousel-indicators">
        <button type="button" data-bs-target="#boxCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#boxCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#boxCarousel" data-bs-slide-to="2"></button>
      </div>
    </div>
  </div>
</div>


<!--  -->
<section class="products-section py-4 container" style="background-color: #d4e2f1; margin-top: 10px;">
  <h1 style="margin-left: 550px;" class="Product">Product's</h1>
  
<style>
        @media (max-width: 750px) {
            .Product {
                margin-left: 10px !important;
            }
            
        }
        .product-text{
          color: #1f3f5f;
          font-weight: 600;
          margin-top: 10px;
          font-size: 16px;
        }
    </style>
  <div class="row g-3 m-0 px-2"> <!-- px-2 for little breathing room on small screens -->
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/rice.webp" class="product-img" alt="तांदूळ">
      <p class="product-text">Rice </p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/oil.jpg" class="product-img" alt="तेल">
      <p class="product-text">Oil </p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/parle.webp" class="product-img" alt="बिस्किटे">
      <p class="product-text">Biscuits </p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/soap.webp" class="product-img" alt="साबण">
      <p class="product-text">Soap </p>
    </div>
  </div>
  <div class="row g-3 m-0 px-2"> <!-- px-2 for little breathing room on small screens -->
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/dali.webp" class="product-img" alt="तांदूळ">
      <p class="product-text">Dal(Lentils)</p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/sugar.jpg" class="product-img" alt="तेल">
      <p class="product-text">Sugar</p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/wheat.jpg" class="product-img" alt="बिस्किटे">
      <p class="product-text">Wheat</p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/atta.jpg" class="product-img" alt="साबण">
      <p class="product-text">Atta</p>
    </div>
  </div>
  <div class="row g-3 m-0 px-2"> <!-- px-2 for little breathing room on small screens -->
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/shendane.webp" class="product-img" alt="तांदूळ">
      <p class="product-text">Peanuts(Sheng)</p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/kaju.webp" class="product-img" alt="तेल">
      <p class="product-text">Cashew</p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/badam.webp" class="product-img" alt="बिस्किटे">
      <p class="product-text"></p>Almonds</p>
    </div>
    <div class="col-6 col-sm-4 col-md-3 text-center">
      <img src="/imgs/masale.webp" class="product-img" alt="साबण">
      <p class="product-text">Spices</p>
    </div>
  </div>
  <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
   <a href="/product" > <button style="
      background-color: #1f3f5f;
      color: #fff;
      border: none;
      border-radius: 6px;
      padding: 8px 22px;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.2s;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    "><i>Show more..</i></button></a>
   
  </div>
</section>
<!--  -->
<hr style="border: 0; height: 5px; background: #ef7e06; background-color: #fb9405; opacity: 1;">

<section class="about-section py-2  text-center" style="background-color: #1f3f5f; color: wheat;">
  <div class="container">
    <h2 class="mb-4 fw-bold" style="color: white;">About Us</h2>
    <p class="lead">
      Welcome to <strong>Shree Ram Traders And  Kirana Stores</strong> – your trusted destination for quality groceries and daily essentials since 2013.
      With over a decade of experience, we are proud to be a one-stop shop for thousands of families in our area.
    </p>
    <p>
      Our store offers a wide variety of grocery items such as rice, pulses, cooking oils, spices, flour, sugar, snacks, packaged foods, soaps, cleaning products, personal care items, and more. 
      Whether you're shopping for your home or for your business, we have products to suit every need and budget.
    </p>
    <p>
      We are committed to delivering:
      <ul class="text-start d-inline-block">
        <li>✅ Fresh and high-quality products</li>
        <li>✅ Fair pricing with wholesale and retail options</li>
        <li>✅ Friendly and helpful customer service</li>
        <li>✅ Timely delivery within local areas (if applicable)</li>
        <li>✅ A clean, organized, and customer-friendly shopping environment</li>
      </ul>
    </p>
    <p>
      At Shree Ram Traders, we believe in building relationships — not just transactions. 
      Our customers are our family, and their satisfaction is our priority.
    </p>
    <p>
      Visit our store today or contact us for home delivery options.  
      We look forward to serving you with honesty, care, and commitment.
    </p>
  </div>
</section>
<hr style="border: 0; height: 5px; background: #ef7e06; background-color: #fb9405; opacity: 1;">

<!--  -->
<section class="enquiry-section py-5 bg-light">
  <div class="container">
    <div class="row align-items-center shadow-sm bg-white rounded p-4">
      
      <!-- Left Side Image -->
      <div class="col-md-5 mb-4 mb-md-0">
        <img src="/imgs/inq.avif" alt="Enquiry" class="img-fluid rounded">
      </div>
      
      <!-- Right Side Form -->
      <div class="col-md-7">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif
        <h3 class="mb-4 text-danger fw-bold">Quick Enquiry</h3>

   
        <form id="enquiryForm" action="/enquiry" method="POST">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" name="product" class="form-control" placeholder="Product / Service Looking for" required>
            </div>
            <div class="col-md-6">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="col-md-6">
              <input type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="col-md-6">
              <input type="tel" name="phone" class="form-control" placeholder="Phone / Mobile" required>
            </div>
            <div class="col-12">
              <textarea name="message" class="form-control" rows="3" placeholder="Leave a message for us..." required></textarea>
            </div>
            <div class="col-12 text-end">
              <button type="submit" class="btn btn-danger px-4">Send Message</button>
            </div>
          </div>
        </form>
      </div>

    </div>
  </div>
</section>
<hr style="border: 0; height: 5px; background: #ef7e06; background-color: #fb9405; opacity: 1;">

<!--footer  -->

<!--  -->
@endsection