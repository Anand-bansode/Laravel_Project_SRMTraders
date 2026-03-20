<?php
@include('layout.header')
?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Top Section Styles */
        .top-bar {
            background: #5f3f13;
            padding: 6px 0;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            flex-wrap: wrap;
        }

        .top-bar .left,
        .top-bar .right {
            margin: 0 200px;
        }

        .top-bar .left span,
        .top-bar .right a {
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
        }

        .top-bar .left span {
            font-size: 20px;
        }

        .top-bar .right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }

        .top-bar .right a {
            font-size: 14px;
            text-decoration: none;
            color: #fff;
        }

        /* Top Action Buttons */
        .top-action-btn {
            color: #fff;
            font-size: 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .top-action-btn.sms-btn {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            box-shadow: 0 4px 8px rgba(46, 204, 113, 0.3);
        }

        .top-action-btn.sms-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(46, 204, 113, 0.5);
        }

        .top-action-btn.email-btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }

        .top-action-btn.email-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(52, 152, 219, 0.5);
        }

        /* Middle Trader Bar */
        .trader-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 0;
            margin: 0;
            background-color: #eaefec;
            flex-wrap: wrap;
        }

        .trader-bar .left {
            font-size: 2rem;
            font-weight: 500;
            color: #440d0d;
            font-family: 'Times New Roman', Times, serif;
            padding-left: 140px;
        }

        .trader-bar .right {
            display: flex;
            gap: 50px;
            align-items: center;
            padding-right: 180px;
        }

        .trader-bar .right a {
            text-decoration: none;
            font-weight: bold;
        }

        /* Contact Styles */
        .top-contact {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #2c2c2c;
            font-family: 'Poppins', sans-serif;
        }

        .top-contact i {
            font-size: 30px;
            color: #25D366;
        }

        .contact-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .contact-number {
            font-size: 17px;
            font-weight: 600;
            font-family: Bahnschrift;
        }

        .contact-label {
            font-size: 16px;
            color: #777;
            font-family: Sitka Banner Semibold;
        }

        .call-contact i {
            font-size: 28px;
            color: #e74c3c;
        }

        .mail-contact i {
            font-size: 28px;
            color: #3498db;
        }

        /* Bottom Navigation */
        .navbar-bottom {
            background: linear-gradient(135deg, #2c3e50, #1f2d3a);
            padding: 12px 0;
            position: relative;
            z-index: 1000;
        }

        .navbar-bottom ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
        }

        .navbar-bottom li a {
            color: #ffffff;
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 500;
            position: relative;
            padding: 6px 0;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .navbar-bottom li a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0%;
            height: 2px;
            background: linear-gradient(45deg, orangered, gold);
            transition: width 0.35s ease;
        }

        .navbar-bottom li a:hover::after {
            width: 100%;
        }

        .navbar-bottom li a:hover {
            color: #f39c12;
            transform: translateY(-2px);
            text-shadow: 0 4px 12px rgba(243,156,18,0.6);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                padding: 10px 15px;
            }

            .top-bar .left,
            .top-bar .right {
                margin: 0;
                width: 100%;
            }

            .top-bar .right {
                align-items: flex-start;
                gap: 6px;
                margin-top: 8px;
            }

            .top-bar .left span {
                font-size: 16px;
            }

            .top-bar .right a {
                font-size: 13px;
            }

            .trader-bar {
                flex-direction: column;
                align-items: flex-start;
                padding: 14px 15px;
            }

            .trader-bar .left {
                padding-left: 0;
                font-size: 1.5rem;
                margin-bottom: 10px;
            }

            .trader-bar .right {
                flex-direction: column;
                gap: 10px;
                padding-right: 0;
                align-items: flex-start;
            }

            .trader-bar .right a {
                font-size: 15px;
            }

            @media (max-width: 750px) {
                .right {
                    display: none !important;
                }
            }

            .navbar-toggle {
                display: block;
                position: absolute;
                right: 20px;
                top: 10px;
                background: none;
                border: none;
                font-size: 2rem;
                color: #ff4d4d;
                cursor: pointer;
                transition: transform 0.3s ease, color 0.3s ease;
            }

            .navbar-toggle:hover {
                transform: rotate(90deg) scale(1.1);
                color: orangered;
            }

            .navbar-bottom ul {
                display: none;
                flex-direction: column;
                background: linear-gradient(135deg, #2c3e50, #1f2d3a);
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                padding: 18px 0;
                box-shadow: 0 8px 20px rgba(0,0,0,0.25);
                transform-origin: top;
            }

            .navbar-bottom ul.active {
                display: flex;
                animation: menuSlide 0.45s ease forwards;
            }

            @keyframes menuSlide {
                from {
                    opacity: 0;
                    transform: scaleY(0);
                }
                to {
                    opacity: 1;
                    transform: scaleY(1);
                }
            }
        }
        
    </style>
</head>
<body>
<div>
<nav style="font-family: Arial, sans-serif; position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;">

    <!-- Top Section -->
    <div class="top-bar">
        <div class="left">
            <span style="font-family: Sitka Banner Semibold;">
                <i class="fas fa-map-marker-alt" style="color: #2d0be9; font-size: 1.1rem;"></i>
                Andhalgaon, Mangalwedha, Solapur, MH - <span style="font-family: 'Times New Roman', Times, serif">413305</span>
            </span>
            <span style="font-size: 16px; margin-left: 30px; color: #ffd700; font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">GST No: 22AAAAA0000A1Z5</span>
        </div>
        <div style="display: flex; gap: 25px; padding-right: 100px;">
            <a class="top-action-btn sms-btn" href="sms:+917276045536?body=">📩 Send SMS</a>
            <a class="top-action-btn email-btn" href="mailto:srmtraderinfo@gmail.com?subject=">📧 Send Email</a>
        </div>
    </div>

    <!-- Middle Section -->
    <div class="container-fluid trader-bar">
        <div class="left" style="font-size: 2.5rem; font-family: 'Times New Roman', Times, serif;">
            <img src="/imgs/sh3.png" alt="Shree Ram Traders Logo" style="height: 60px; width: 150px; margin-right: -12px; border-radius: 10px 0px 10px 0px;">
            <span style="color: rgb(131, 18, 18);">Shree Ram Traders</span>
        </div>
        <div class="right">
            <a href="https://wa.me/917276045536" target="_blank" class="top-contact">
                <i class="fa-brands fa-whatsapp"></i>
                <div class="contact-text">
                    <span class="contact-number">+91-7276045536</span>
                    <span class="contact-label">CALL / WHATSAPP</span>
                </div>
            </a>
            <a href="tel:+917276045536" class="top-contact call-contact">
                <i class="fa-solid fa-phone"></i>
                <div class="contact-text">
                    <span class="contact-number">7276045536</span>
                    <span class="contact-label">CALL US</span>
                </div>
            </a>
            <a href="mailto:srmtraderinfo@gmail.com" class="top-contact mail-contact">
                <i class="fa-solid fa-envelope"></i>
                <div class="contact-text">
                    <span class="contact-number">srmtraderinfo@gmail.com</span>
                    <span class="contact-label">DROP US A LINE</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Bottom Navigation -->
   <div class="navbar-bottom" style="position: relative;">
<!-- <button class="navbar-toggle" onclick="document.querySelector('.navbar-bottom ul').classList.toggle('active')">&#9776;</button> -->
<ul>

<li class="{{ request()->is('/') ? 'active' : '' }}">
    <a href="/">Home</a>
</li>

<li class="{{ request()->is('about') ? 'active' : '' }}">
    <a href="/about">About Us</a>
</li>

<li class="{{ request()->is('product') ? 'active' : '' }}">
    <a href="/product">Product</a>
</li>

<li class="{{ request()->is('contact') ? 'active' : '' }}">
    <a href="/contact">Contact Us</a>
</li>

<li class="{{ request()->is('transport') ? 'active' : '' }}">
    <a href="/transport">Transport Solution</a>
</li>

<li class="{{ request()->is('order') ? 'active' : '' }}">
    <a href="/order">Order Now</a>
</li>

{{-- Login user --}}
@auth

<li class="{{ request()->is('dashboard') ? 'active' : '' }}">
    <a href="/dashboard">My Orders</a>
</li>

{{-- Admin --}}
@if(auth()->user()->role == 'admin')
<li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
    <a href="/admin/dashboard">Admin Dashboard</a>
</li>
@endif

<li style="color:#f6ee05;">
Welcome, {{ explode(' ', auth()->user()->ownerName)[0] }}
</li>

<li>
<form action="{{ route('logout') }}" method="POST" style="display:inline;">
@csrf
<button style="background:none;border:none;color:red;cursor:pointer;">
Logout
</button>
</form>
</li>

@endauth

{{-- Guest --}}
@guest
<li class="{{ request()->is('login') ? 'active' : '' }}">
    <a href="/login">Login</a>
</li>

<li class="{{ request()->is('register') ? 'active' : '' }}">
    <a href="/register">Register</a>
</li>
@endguest

</ul>

<style>
    .navbar-bottom li.active a {
        color: #f39c12 !important;
        background: rgba(243, 156, 18, 0.15);
        border-radius: 6px;
        padding: 8px 16px;
        box-shadow: 0 0 20px rgba(243, 156, 18, 0.4), inset 0 0 10px rgba(243, 156, 18, 0.2);
        text-shadow: 0 0 10px rgba(243, 156, 18, 0.6);
        font-weight: 700;
    }

    .navbar-bottom li.active a::after {
        width: 100% !important;
    }
</style>
</div>

</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('navbar-toggle-btn');
    const navList = document.querySelector('.navbar-bottom ul');
    
    if (toggleBtn && navList) {
        toggleBtn.addEventListener('click', function() {
            navList.classList.toggle('active');
        });
    }
});
</script>
</div>
</body>
</html>
