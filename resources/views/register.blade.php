@extends('layouts.app')

@section('content')

<style>
/* ===== Page Background ===== */
body {
  background: linear-gradient(120deg, #f8f9fa, #fff1f2);
}

/* ===== Container ===== */
.register-form-container {
  display: flex;
    padding-top: 170px;
  justify-content: center;
  align-items: center;
  min-height: 60vh;
  position: relative;
  overflow: hidden;
}

.register-form-container::after {
  content: "";
  position: absolute;
  width: 320px;
  height: 320px;
  border-radius: 50%;
  top: 10px;
  right: -160px;
  transform: scale(0);
  background: linear-gradient(45deg, purple, orangered);
  animation: circleGrow 2.4s ease-out forwards;
}

/* ===== Form Card ===== */
.register-form {
  background: #fff;

  padding: 32px 26px;
  border-radius: 14px;
  max-width: 460px;
  width: 100%;
  display: flex;
  flex-direction: column;
  gap: 18px;
  box-shadow: 0 15px 40px rgba(0,0,0,0.12);
}

.register-form h3{
text-align:center;
font-size:1.6rem;
font-weight:600;
}

.register-form input{
padding:12px;
font-size:1rem;
border:1.5px solid #ddd;
border-radius:8px;
}

.register-btn{
background:linear-gradient(45deg,purple,orangered);
color:#fff;
padding:12px;
border:none;
border-radius:30px;
cursor:pointer;
}

</style>

<div class="register-form-container">
<form method="POST" action="{{ route('register') }}" class="register-form">

@csrf

<h3>User Registration</h3>

<input type="text" name="storeName" placeholder="Store Name" required>

<input type="text" name="ownerName" placeholder="Owner Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="tel" name="phone" placeholder="Phone" required pattern="[6-9][0-9]{9}">

<input type="password" name="password" placeholder="Password" required>

<button type="submit" class="register-btn">Register</button>

<p>Already registered? <a href="{{ url('/login') }}">Login</a></p>

</form>
</div>

@endsection