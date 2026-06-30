<!DOCTYPE html>
<html>
<head>
  <title>outdoor plants</title>

  <style>
    body {
      margin: 0;
      font-family: Arial;
      background: #f5f5f5;
    }

    /* Heading same style */
    h2 {
      text-align: center;
      padding: 15px;
      background: #ddd;
    }

    /* SAME layout like your indoor page */
    .container {
      display: grid;
      grid-template-columns: repeat(2, 1fr); /* 2 big cards per row */
      gap: 20px;
      padding: 20px;
    }

    .card {
      background: #fff;
      border-radius: 15px;
      padding: 10px;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .card img {
      width: 100%;
      height: 220px;
      border-radius: 15px;
      transition: 0.3s;
      cursor: pointer;
    }

    /* 🔥 Hover zoom */
    .card img:hover {
      transform: scale(1.05);
    }

    .stars {
      color: gold;
    }

    .buy {
      background: green;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
    }

    .cart {
      background: orange;
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
    }

    /* Fullscreen viewer */
    #imageModal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.9);
      justify-content: center;
      align-items: center;
    }

    #imageModal img {
      max-width: 90%;
      max-height: 90%;
    }

  </style>
</head>

<body>

<h2>outdoor plants</h2>

<div class="container">

  <!-- 8 ITEMS -->

  <div class="card">
    <img src="out1.jpeg" onclick="openImage(this.src)">
    <h3>rose</h3>
    <div class="stars">★★★★★</div>
    <button class="buy">Buy Now</button>
    <button class="cart">Add to Cart</button>
  </div>

  <div class="card">
    <img src="out2.jpeg" onclick="openImage(this.src)">
    <h3>jasmine</h3>
    <div class="stars">★★★★★</div>
    <button class="buy">Buy Now</button>
    <button class="cart">Add to Cart</button>
  </div>

  <div class="card">
    <img src="outthree.jpeg" onclick="openImage(this.src)">
    <h3>sun flower</h3>
    <div class="stars">★★★★★</div>
    <button class="buy">Buy Now</button>
    <button class="cart">Add to Cart</button>
  </div>

  <div class="card">
    <img src="out4.jpeg" onclick="openImage(this.src)">
    <h3>hibiscus</h3>
    <div class="stars">★★★★★</div>
    <button class="buy">Buy Now</button>
    <button class="cart">Add to Cart</button>
  </div>

  <div class="card">
    <img src="out5.jpeg" onclick="openImage(this.src)">
    <h3>marigold</h3>
    <div class="stars">★★★★★</div>
    <button class="buy">Buy Now</button>
    <button class="cart">Add to Cart</button>
  </div>

  <div class="card">
    <img src="out6.jpeg" onclick="openImage(this.src)">
    <h3>ficus</h3>
    <div class="stars">★★★★★</div>
    <button class="buy">Buy Now</button>
    <button class="cart">Add to Cart</button>
  </div>

  <div class="card">
    <img src="out7.jpeg" onclick="openImage(this.src)">
    <h3>lemon plant</h3>
    <div class="stars">★★★★★</div>
    <button class="buy">Buy Now</button>
    <button class="cart">Add to Cart</button>
  </div>

  <div class="card">
    <img src="out8.jpeg" onclick="openImage(this.src)">
    <h3>petunia</h3>
    <div class="stars">★★★★★</div>
    <button class="buy">Buy Now</button>
    <button class="cart">Add to Cart</button>
  </div>

</div>

<!-- Fullscreen Image -->
<div id="imageModal" onclick="closeImage()">
  <img id="fullImage">
</div>

<script>
function openImage(src) {
  document.getElementById("imageModal").style.display = "flex";
  document.getElementById("fullImage").src = src;
}

function closeImage() {
  document.getElementById("imageModal").style.display = "none";
}
</script>

</body>
</html>