@extends('layouts.app')
@section('content')


<style>
        @media (max-width: 750px) {
            .container {
                padding-top: 120px !important;
            }
        }
    </style>
<section class="product-section" style="padding: 60px 20px; background-color: #f7f7f7; padding-top: 190px;">
  <div class="container" style="max-width: 1200px; margin: auto;">
    <h2 style="text-align: center; font-size: 2.5rem; color: #b62d2d; margin-bottom: 40px; font-family: 'Poppins', sans-serif;">
      🛒 Our Products
    </h2><div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">

  <!-- Product Card 1 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/rice.webp" alt="Basmati Rice" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Basmati Rice</h3>
    <p style="color: #666; font-size: 0.95rem;">Premium quality long-grain rice.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Product Card 2 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/oil.jpg" alt="Wheat" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Oil</h3>
    <p style="color: #666; font-size: 0.95rem;">Sunflower and soybean oil available.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Product Card 3 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/parle.webp" alt="Cooking Oil" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Biscuits</h3>
    <p style="color: #666; font-size: 0.95rem;"> All types of biscuits available.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Add more product cards below as needed -->
<div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/soap.webp" alt="Basmati Rice" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Soap</h3>
    <p style="color: #666; font-size: 0.95rem;">Wheel and Rin Soap available</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Product Card 2 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/dali.webp" alt="Wheat" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Dal(Lentils)</h3>
    <p style="color: #666; font-size: 0.95rem;">All Types of Dal(Lentils) available.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Product Card 3 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/sugar.jpg" alt="Cooking Oil" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Sugar</h3>
    <p style="color: #666; font-size: 0.95rem;">Sugar available.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/wheat.jpg" alt="Basmati Rice" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Wheat</h3>
    <p style="color: #666; font-size: 0.95rem;">Locally sourced fresh wheat grains.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Product Card 2 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/atta.jpg" alt="Wheat" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Atta</h3>
    <p style="color: #666; font-size: 0.95rem;">Locally sourced fresh wheat grains atta.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Product Card 3 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/shendane.webp" alt="Cooking Oil" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;"></h3>Peanuts(Sheng)</h3>
    <p style="color: #666; font-size: 0.95rem;">Big and small Peanuts(Sheng) available.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>
<div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/kaju.webp" alt="Basmati Rice" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Cashew</h3>
    <p style="color: #666; font-size: 0.95rem;">Premium quality Cashew available.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block;  padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Product Card 2 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/badam.webp" alt="Wheat" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Badam(Almonds)</h3>
    <p style="color: #666; font-size: 0.95rem;">Locally sourced fresh Badam(Almonds) available.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

  <!-- Product Card 3 -->
  <div class="product-card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <img src="/imgs/masale.webp" alt="Cooking Oil" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
    <h3 style="margin-top: 15px; color: #333; font-size: 1.3rem;">Spices(Masale's)</h3>
    <p style="color: #666; font-size: 0.95rem;">All Types of Spices(Masale's) available.</p>
    <a href="/order" style="margin-top: 10px; display: inline-block; padding: 8px 16px; background: #b62d2d; color: white; border-radius: 5px; text-decoration: none;">Order Now</a>
  </div>

</div>
<!--  -->

<button id="toggleTable" class="btn btn-success mt-5" ><i>Show Product Table</i></button>

<div id="productTable" style="display: none; margin-top: 20px;">
  <table border="1" cellpadding="10" style="width: 100%; text-align: left; border-collapse: collapse; border: 2px solid #b62d2d;">
    <thead>
      <tr style="background-color: #f2dede;">
        <th style="border: 1px solid #b62d2d;">Product</th>
        <th style="border: 1px solid #b62d2d;">Variety / Company</th>
        <th style="border: 1px solid #b62d2d;">Available In</th>
      </tr>
    </thead>
    <tbody>
      <!--  -->
      <tr></tr>
        <td style="border: 1px solid #b62d2d;">Rice</td>
        <td style="border: 1px solid #b62d2d;">Basmati, Tulsi, Chandtara</td>
        <td style="border: 1px solid #b62d2d;">5kg, 10kg, 25kg</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Wheat Flour</td>
        <td style="border: 1px solid #b62d2d;">Aashirvaad, Pillsbury, Annapurna</td>
        <td style="border: 1px solid #b62d2d;">1kg, 5kg, 10kg</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Sugar</td>
        <td style="border: 1px solid #b62d2d;">Maharashtra Govt., Premium</td>
        <td style="border: 1px solid #b62d2d;">1kg, 5kg</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Tur Dal</td>
        <td style="border: 1px solid #b62d2d;">Unpolished, Organic</td>
        <td style="border: 1px solid #b62d2d;">500g, 1kg, 2kg</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Chana Dal</td>
        <td style="border: 1px solid #b62d2d;">Unpolished, Organic</td>
        <td style="border: 1px solid #b62d2d;">500g, 1kg</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Oil</td>
        <td style="border: 1px solid #b62d2d;">Fortune (Sunflower), Dhara (Mustard), Saffola (Refined)</td>
        <td style="border: 1px solid #b62d2d;">500ml, 1L, 5L</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Tea</td>
        <td style="border: 1px solid #b62d2d;">Red Label, Taj Mahal, Wagh Bakri</td>
        <td style="border: 1px solid #b62d2d;">250g, 500g, 1kg</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Salt</td>
        <td style="border: 1px solid #b62d2d;">Tata, Aashirvaad, Annapurna</td>
        <td style="border: 1px solid #b62d2d;">1kg</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Spices</td>
        <td style="border: 1px solid #b62d2d;">Everest, MDH, Catch</td>
        <td style="border: 1px solid #b62d2d;">100g, 200g</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Soap</td>
        <td style="border: 1px solid #b62d2d;">Lifebuoy, Lux, Rin</td>
        <td style="border: 1px solid #b62d2d;">1pc, 3pcs, 5pcs</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Toothpaste</td>
        <td style="border: 1px solid #b62d2d;">Colgate, Pepsodent, Dabur Red</td>
        <td style="border: 1px solid #b62d2d;">100g, 200g</td>
      </tr>
      <tr>
        <td style="border: 1px solid #b62d2d;">Detergent</td>
        <td style="border: 1px solid #b62d2d;">Surf Excel, Ariel, Tide</td>
        <td style="border: 1px solid #b62d2d;">500g, 1kg, 5kg</td>
      </tr>
      <tr><td style="border: 1px solid #b62d2d;">Rice</td><td style="border: 1px solid #b62d2d;">Basmati, Tulsi, Chandtara</td><td style="border: 1px solid #b62d2d;">5kg, 10kg, 25kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Wheat Flour</td><td style="border: 1px solid #b62d2d;">Aashirvaad, Pillsbury, Annapurna</td><td style="border: 1px solid #b62d2d;">1kg, 5kg, 10kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Sugar</td><td style="border: 1px solid #b62d2d;">Maharashtra Govt., Premium</td><td style="border: 1px solid #b62d2d;">1kg, 5kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Tur Dal</td><td style="border: 1px solid #b62d2d;">Unpolished, Organic</td><td style="border: 1px solid #b62d2d;">500g, 1kg, 2kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Chana Dal</td><td style="border: 1px solid #b62d2d;">Unpolished, Organic</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Oil</td><td style="border: 1px solid #b62d2d;">Fortune (Sunflower), Dhara (Mustard), Saffola</td><td style="border: 1px solid #b62d2d;">500ml, 1L, 5L</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Tea</td><td style="border: 1px solid #b62d2d;">Red Label, Taj Mahal, Wagh Bakri</td><td style="border: 1px solid #b62d2d;">250g, 500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Salt</td><td style="border: 1px solid #b62d2d;">Tata, Aashirvaad, Annapurna</td><td style="border: 1px solid #b62d2d;">1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Soap</td><td style="border: 1px solid #b62d2d;">Lifebuoy, Lux, Rin</td><td style="border: 1px solid #b62d2d;">1pc, 3pcs, 5pcs</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Toothpaste</td><td style="border: 1px solid #b62d2d;">Colgate, Pepsodent, Dabur Red</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Detergent</td><td style="border: 1px solid #b62d2d;">Surf Excel, Ariel, Tide</td><td style="border: 1px solid #b62d2d;">500g, 1kg, 5kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Toor Dal</td><td style="border: 1px solid #b62d2d;">Regular, Organic</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Moong Dal</td><td style="border: 1px solid #b62d2d;">Split, Whole</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Masoor Dal</td><td style="border: 1px solid #b62d2d;">Split, Whole</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Besan (Gram Flour)</td><td style="border: 1px solid #b62d2d;">Regular, Organic</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Poha (Flattened Rice)</td><td style="border: 1px solid #b62d2d;">Thick, Thin</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Suji (Rava)</td><td style="border: 1px solid #b62d2d;">Fine, Coarse</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Maida</td><td style="border: 1px solid #b62d2d;">Regular</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Vermicelli (Shevaya)</td><td style="border: 1px solid #b62d2d;">Bambino, MTR</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Green Gram (Harbhara)</td><td style="border: 1px solid #b62d2d;">Whole, Split</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Groundnuts</td><td style="border: 1px solid #b62d2d;">Raw, Roasted</td><td style="border: 1px solid #b62d2d;">250g, 500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Coriander Powder</td><td style="border: 1px solid #b62d2d;">Everest, MDH</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Cumin Seeds</td><td style="border: 1px solid #b62d2d;">Whole, Powder</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Mustard Seeds</td><td style="border: 1px solid #b62d2d;">Black, Yellow</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Fenugreek (Methi)</td><td style="border: 1px solid #b62d2d;">Whole, Powder</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Turmeric Powder</td><td style="border: 1px solid #b62d2d;">Everest, Organic</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Red Chilli Powder</td><td style="border: 1px solid #b62d2d;">Kashmiri, Teekha</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Jaggery (Gul)</td><td style="border: 1px solid #b62d2d;">Solid, Powder</td><td style="border: 1px solid #b62d2d;">500g, 1kg</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Ghee</td><td style="border: 1px solid #b62d2d;">Amul, Gowardhan, Patanjali</td><td style="border: 1px solid #b62d2d;">200ml, 500ml, 1L</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Papad</td><td style="border: 1px solid #b62d2d;">Lijjat, Local</td><td style="border: 1px solid #b62d2d;">200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Biscuits</td><td style="border: 1px solid #b62d2d;">Parle-G, Bourbon, Hide & Seek</td><td style="border: 1px solid #b62d2d;">Small, Large</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Noodles</td><td style="border: 1px solid #b62d2d;">Maggi, Yippee</td><td style="border: 1px solid #b62d2d;">70g, 280g pack</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Hand Wash</td><td style="border: 1px solid #b62d2d;">Dettol, Lifebuoy</td><td style="border: 1px solid #b62d2d;">200ml, 500ml</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">Floor Cleaner</td><td style="border: 1px solid #b62d2d;">Harpic, Lizol</td><td style="border: 1px solid #b62d2d;">500ml, 1L</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">हळद पावडर (Turmeric Powder)</td><td style="border: 1px solid #b62d2d;">Everest, MDH, Organic India</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">लाल तिखट (Red Chilli Powder)</td><td style="border: 1px solid #b62d2d;">Everest Tikhalal, MDH, Kashmiri</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">धने पावडर (Coriander Powder)</td><td style="border: 1px solid #b62d2d;">MDH, Everest</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">जिरे (Cumin Seeds)</td><td style="border: 1px solid #b62d2d;">Whole, Powder</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">मोहरी (Mustard Seeds)</td><td style="border: 1px solid #b62d2d;">Black, Yellow</td><td style="border: 1px solid #b62d2d;">100g, 200g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">हिंग (Asafoetida)</td><td style="border: 1px solid #b62d2d;">LG Hing, Compounded Hing</td><td style="border: 1px solid #b62d2d;">10g, 50g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">गोडा मसाला (Goda Masala)</td><td style="border: 1px solid #b62d2d;">Homemade, Suhana, Bedekar</td><td style="border: 1px solid #b62d2d;">100g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">गरम मसाला (Garam Masala)</td><td style="border: 1px solid #b62d2d;">MDH, Everest, Catch</td><td style="border: 1px solid #b62d2d;">50g, 100g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">सांबार पावडर (Sambar Masala)</td><td style="border: 1px solid #b62d2d;">Eastern, MTR, Everest</td><td style="border: 1px solid #b62d2d;">100g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">चाट मसाला</td><td style="border: 1px solid #b62d2d;">MDH, Everest</td><td style="border: 1px solid #b62d2d;">100g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">किचन किंग मसाला</td><td style="border: 1px solid #b62d2d;">Everest Kitchen King</td><td style="border: 1px solid #b62d2d;">100g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">मीट मसाला / पाव भाजी मसाला</td><td style="border: 1px solid #b62d2d;">Everest, MDH</td><td style="border: 1px solid #b62d2d;">100g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">तेलकट मसाला (Malvani)</td><td style="border: 1px solid #b62d2d;">Home made, Local</td><td style="border: 1px solid #b62d2d;">100g</td></tr>
      <tr><td style="border: 1px solid #b62d2d;">सुपारी मसाला</td><td style="border: 1px solid #b62d2d;">Rajnigandha, Manikchand</td><td style="border: 1px solid #b62d2d;">Small Sachets</td></tr>
      <!--  -->
    </tbody>
  </table>
</div>

<script>
  const toggleBtn = document.getElementById('toggleTable');
  const productTable = document.getElementById('productTable');

  toggleBtn.addEventListener('click', () => {
    if (productTable.style.display === 'none') {
      productTable.style.display = 'block';
      toggleBtn.innerText = 'Hide Product Table';
    } else {
      productTable.style.display = 'none';
      toggleBtn.innerText = 'Show Product Table';
    }
  });
</script>
<!--  -->
  </div>
</section>
@endsection