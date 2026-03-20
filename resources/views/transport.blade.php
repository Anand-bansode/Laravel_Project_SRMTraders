@extends('layouts.app')

@section('content')
 

<style>
        @media (max-width: 750px) {
            .contain {
                padding-top: 250px !important;
                
            }
        }
    </style>
<!-- AOS Library --><link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script> AOS.init(); </script><section class="contain" style="padding: 60px 20px; background: linear-gradient(to right, #f4f4f4, #fff); padding-top: 190px;">
  <div style="max-width: 1200px; margin: auto;">
    <h2 data-aos="fade-down" data-aos-duration="1000" style="text-align: center; font-size: 2.5rem; color: #b62d2d; font-family: 'Poppins', sans-serif; margin-bottom: 40px;">
      🚛 Our Transport Solutions
    </h2><div class="transport-main" style="display: flex; flex-wrap: wrap; gap: 40px; align-items: center;">
  <!-- Left Text -->
  <div style="flex: 1; min-width: 300px;" data-aos="fade-right" data-aos-delay="200">
    <h3 style="font-size: 1.8rem; color: #b62d2d; margin-bottom: 20px;">Fast, Safe & Reliable Delivery</h3>
    <p style="font-size: 1.05rem; line-height: 1.7; color: #333;">
      At Shree Ram Trader, we provide local transport support to ensure your goods are delivered timely and in perfect condition.
      Whether you're ordering bulk grocery stock for your shop or daily needs for your home, our in-house transport helps reach you quickly.
    </p>

    <ul style="margin-top: 20px; padding-left: 20px; line-height: 1.8;">
      <li>✅ Delivery within 24 hours in local area</li>
      <li>✅ GPS-tracked vehicles</li>
      <li>✅ Experienced delivery staff</li>
      <li>✅ Cash-on-delivery available</li>
    </ul>
  </div>

  <!-- Right Image -->
  <div style="flex: 1; min-width: 300px;" data-aos="fade-left" data-aos-delay="400">
    <img src="/imgs/ashoklaylend.png" alt="Transport Vehicle" style="width: 60%; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
     <img src="/imgs/pickup.avif" alt="Transport Vehicle" style="width: 60%; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">

  </div>
</div>

<!-- Service Highlights -->
<div class="highlight-cards" style="margin-top: 60px; display: flex; flex-wrap: wrap; gap: 30px; justify-content: space-between;">
  <div data-aos="zoom-in" data-aos-delay="200" style="flex: 1; min-width: 220px; background: #fff5f5; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h4 style="color: #b62d2d;">📦 Same Day Delivery</h4>
    <p style="font-size: 0.95rem;">We ensure delivery the same day for all local orders placed before 2PM.</p>
  </div>

  <div data-aos="zoom-in" data-aos-delay="400" style="flex: 1; min-width: 220px; background: #f1f9ff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h4 style="color: #0d6efd;">📍 Real-Time Tracking</h4>
    <p style="font-size: 0.95rem;">Track your goods live with our real-time GPS tracking system.</p>
  </div>

  <div data-aos="zoom-in" data-aos-delay="600" style="flex: 1; min-width: 220px; background: #f4fff2; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h4 style="color: #2ecc71;">🤝 Trusted Staff</h4>
    <p style="font-size: 0.95rem;">Our delivery team is trained, verified, and customer-friendly.</p>
  </div>
</div>

<!-- CTA -->
<div style="text-align: center; margin-top: 60px;" data-aos="fade-up" data-aos-delay="200">
  <a href="/contact" style="padding: 14px 28px; background-color: #b62d2d; color: white; border-radius: 6px; text-decoration: none; font-weight: bold;">
    📞 Enquire About Transport Services
  </a>
</div>

  </div>
</section>  
@endsection