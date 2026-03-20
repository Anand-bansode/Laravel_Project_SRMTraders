@extends('layouts.app')

@section('content')
<style>

body {
  font-family: 'Segoe UI', sans-serif;
}

section {
  background: linear-gradient(135deg, #fdfcfb, #e2d1c3);
  padding: 120px 15px 60px;
  min-height: 100vh;
}

.contai {
  max-width: 800px;
  margin: auto;
  background: #fff;
  padding: 35px;
  padding-top: 110px;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
  font-size: 2.3rem;
  color: #b62d2d;
  margin-bottom: 25px;
}

/* Inputs */
input {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ddd;
  border-radius: 8px;
  transition: 0.3s;
  font-size: 14px;
}

input:focus {
  border-color: #b62d2d;
  outline: none;
  box-shadow: 0 0 5px rgba(182,45,45,0.3);
}

/* Product Row */
.productItem {
  display: flex;
  gap: 10px;
}

.productItem input {
  flex: 1;
}

/* Buttons */
button {
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  transition: 0.3s;
}

/* Add Button */
button[type="button"] {
  background: #eee;
}

button[type="button"]:hover {
  background: #ddd;
}

/* Submit Button */
button[type="submit"] {
  background: #b62d2d;
  color: white;
  font-weight: bold;
}

button[type="submit"]:hover {
  background: #8f1f1f;
}

/* Responsive */
@media (max-width: 750px) {
  .container {
    padding: 20px;
  }

  .productItem {
    flex-direction: column;
  }
}

</style>

<section>
<div class="contai" style="max-width:800px;margin:auto;">

<h2 style="text-align:center;font-size:2.5rem;color:#b62d2d;margin-bottom:30px;">
🛒 Place Your Order
</h2>

<form method="POST" action="{{ route('order.store') }}">
@csrf

<div style="display:flex;flex-direction:column;gap:20px;">

<input type="text" name="name" placeholder="Your Name" required>

<input type="tel" name="phone" placeholder="Phone Number" required>

<input type="email" name="email" placeholder="Enter your email" required>

<input type="text" name="storeName" placeholder="Store Name" required>

<input type="text" name="address" placeholder="Delivery Address" required>

<div id="productList">
<div class="productItem">
<input type="text" name="productName[]" placeholder="Product Name" required>
<input type="text" name="productQty[]" placeholder="Quantity" required>
</div>
</div>

<button type="button" onclick="addProduct()">
➕ Add Product
</button>

<button type="submit">
📲 Send Order
</button>

</div>

</form>

</div>
</section>

<script>
function addProduct(){
const div=document.createElement("div");
div.classList.add("productItem");

div.innerHTML=`
<input type="text" name="productName[]" placeholder="Product Name" required>
<input type="text" name="productQty[]" placeholder="Quantity" required>
`;

document.getElementById("productList").appendChild(div);
}
</script>

@endsection