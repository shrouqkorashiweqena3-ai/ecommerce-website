<?php

if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['cartData'])) {

  $name  = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);

  $cartData = json_decode($_POST['cartData'], true);

  if(!$cartData || !is_array($cartData)) {
    echo "<h3 class='text-center mt-5'>Cart is empty ❌</h3>";
    exit;
  }

  $orders = json_decode(file_get_contents("orders.json"), true);
  if(!$orders) $orders = [];

  // ✅ التوتال بالكمية
  $total = 0;
  foreach($cartData as $item) {
    $qty = isset($item['qty']) ? $item['qty'] : 1;
    $total += $item['price'] * $qty;
  }

  $newOrder = [
    "id" => time(),
    "name" => $name,
    "email" => $email,
    "products" => $cartData,
    "total" => $total,
    "date" => date("Y-m-d")
  ];

  $orders[] = $newOrder;

  file_put_contents("orders.json", json_encode($orders, JSON_PRETTY_PRINT));

?>

<!DOCTYPE html>
<html>
<head>
  <title>Order Success</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 sticky-top">

  <a class="navbar-brand" href="index.html">🛍️ Hijab Store</a>

  <div class="ms-auto d-flex align-items-center flex-wrap">
    <a class="text-white me-3" href="index.html">Home</a>
    <a class="text-white me-3" href="products.html">Products</a>
    <a class="text-white me-3" href="cart.html">Cart</a>
    <a class="text-white me-3" href="checkout.html">Checkout</a>
    <a class="text-white me-3" href="about.html">About</a>
    <a class="text-white me-3" href="contact.html">Contact</a>

    <!-- CART BUTTON -->
    <button class="btn btn-light position-relative" onclick="toggleCart()">
      🛒
      <span id="cart-count"
        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        0
      </span>
    </button>
  </div>

</nav>


<div class="container mt-5">

  <div class="card p-4 shadow text-center">

    <h2 class="text-success">✅ Order Saved Successfully</h2>

    <p class="mt-3"><b>Order ID:</b> <?php echo $newOrder['id']; ?></p>
    <p><b>Name:</b> <?php echo $name; ?></p>
    <p><b>Total:</b> <?php echo $total; ?> EGP 💰</p>

    <hr>

    <h5>🛍️ Products:</h5>

    <div class="row mt-3">

      <?php foreach($cartData as $item): 
        $qty = isset($item['qty']) ? $item['qty'] : 1;
      ?>

        <div class="col-md-4 mb-3">
          <div class="border p-3 rounded">

            <small><?php echo $item['name']; ?></small><br>

            <b>
              <?php echo $item['price']; ?> × <?php echo $qty; ?>
            </b>

            <br>

            <span class="text-success">
              = <?php echo $item['price'] * $qty; ?> EGP
            </span>

          </div>
        </div>

      <?php endforeach; ?>

    </div>

    <div class="mt-4">
      <a href="products.html" class="btn btn-dark me-2">
        Continue Shopping 🛍️
      </a>

      <a href="cart.html" class="btn btn-outline-dark">
        View Cart 🛒
      </a>
    </div>

  </div>

</div>

<script>
  localStorage.removeItem("cart");
</script>

</body>
</html>

<?php

} else {
  echo "<h3 class='text-center mt-5'>No Data ❌</h3>";
}

?>