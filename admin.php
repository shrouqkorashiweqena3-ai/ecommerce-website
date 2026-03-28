<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background:#f4f6f9;
    }

    .card {
      border:none;
      border-radius:15px;
    }

    .navbar a {
      text-decoration: none;
    }

    .badge-status {
      font-size: 13px;
      padding: 6px 10px;
    }

    .card:hover {
      transform: scale(1.01);
      transition: 0.2s;
    }
  </style>

</head>

<body>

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

<div class="container mt-4">

<h1 class="mb-4 text-center">👑 Admin Dashboard</h1>

<!-- FILTER -->
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4">
    <input type="email" name="email" class="form-control" placeholder="Filter by Email">
  </div>
  <div class="col-md-3">
    <input type="date" name="date" class="form-control">
  </div>
  <div class="col-md-2">
    <button class="btn btn-primary w-100">Filter</button>
  </div>
</form>

<!-- SEARCH -->
<form method="GET" class="row g-2 mb-4">
  <div class="col-md-4">
    <input type="number" name="id" class="form-control" placeholder="Search by ID">
  </div>
  <div class="col-md-2">
    <button class="btn btn-dark w-100">Search</button>
  </div>
</form>

<?php
$orders = json_decode(file_get_contents("orders.json"), true);
if(!$orders) $orders = [];

// DELETE
if(isset($_GET['delete'])) {
  $id = $_GET['delete'];

  $orders = array_filter($orders, function($o) use ($id) {
    return $o['id'] != $id;
  });

  file_put_contents("orders.json", json_encode(array_values($orders)));
  header("Location: admin.php");
  exit;
}

// UPDATE
if(isset($_POST['update'])) {
  foreach($orders as &$order) {
    if($order['id'] == $_POST['id']) {
      $order['name']  = $_POST['name'];
      $order['email'] = $_POST['email'];
      $order['date']  = $_POST['date'];
      $order['total'] = $_POST['total'];
      $order['status'] = $_POST['status'];
    }
  }

  file_put_contents("orders.json", json_encode($orders));
  header("Location: admin.php");
  exit;
}

// FILTER
$emailFilter = $_GET['email'] ?? '';
$dateFilter  = $_GET['date'] ?? '';

// SEARCH
$searchId = $_GET['id'] ?? '';
$foundOrder = null;

if($searchId) {
  foreach($orders as $order) {
    if($order['id'] == $searchId) {
      $foundOrder = $order;
      break;
    }
  }
}
?>

<!-- SEARCH RESULT -->
<?php if($foundOrder): ?>
<div class="alert alert-success shadow">
  <h5>Order Found ✅</h5>
  <p><b>ID:</b> <?php echo $foundOrder['id']; ?></p>
  <p><b>Name:</b> <?php echo $foundOrder['name']; ?></p>
  <p><b>Email:</b> <?php echo $foundOrder['email']; ?></p>
  <p><b>Total:</b> <?php echo $foundOrder['total']; ?> EGP</p>
</div>
<?php elseif($searchId): ?>
<div class="alert alert-danger">Order not found ❌</div>
<?php endif; ?>

<?php
$totalAll = 0;
$orderCount = 0;
$productCount = [];

foreach($orders as $order):

if($emailFilter && $order['email'] != $emailFilter) continue;
if($dateFilter && $order['date'] != $dateFilter) continue;

$orderCount++;
$totalAll += $order['total'];

$status = $order['status'] ?? 'Pending';
?>

<div class="card shadow-sm mb-4">
  <div class="card-body">

    <div class="d-flex justify-content-between">
      <h5>Order #<?php echo $order['id']; ?></h5>

      <span class="badge badge-status bg-<?php echo $status == 'Done' ? 'success' : 'warning'; ?>">
        <?php echo $status; ?>
      </span>
    </div>

    <p class="mt-2">
      <b>Name:</b> <?php echo $order['name']; ?><br>
      <b>Email:</b> <?php echo $order['email']; ?><br>
      <b>Date:</b> <?php echo $order['date']; ?><br>
      <b>Total:</b> <?php echo $order['total']; ?> EGP
    </p>

    <h6>Products:</h6>

    <div class="row">
    <?php
    if(isset($order['products'])) {
      foreach($order['products'] as $p) {

        echo "
        <div class='col-md-3 mb-2'>
          <div class='border p-2 rounded text-center'>
            <small>".$p['name']."</small><br>
            <b>".$p['price']." EGP</b>
          </div>
        </div>
        ";

        $name = $p['name'];
        $productCount[$name] = ($productCount[$name] ?? 0) + 1;
      }
    }
    ?>
    </div>

    <hr>

    <!-- ACTIONS -->
    <a href="admin.php?delete=<?php echo $order['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Delete?')">
       Delete
    </a>

    <!-- UPDATE -->
    <form method="POST" class="mt-3">

      <input type="hidden" name="id" value="<?php echo $order['id']; ?>">

      <div class="row">
        <div class="col-md-3">
          <input type="text" name="name" value="<?php echo $order['name']; ?>" class="form-control mb-2">
        </div>
        <div class="col-md-3">
          <input type="email" name="email" value="<?php echo $order['email']; ?>" class="form-control mb-2">
        </div>
        <div class="col-md-2">
          <input type="date" name="date" value="<?php echo $order['date']; ?>" class="form-control mb-2">
        </div>
        <div class="col-md-2">
          <input type="number" name="total" value="<?php echo $order['total']; ?>" class="form-control mb-2">
        </div>
        <div class="col-md-2">
          <select name="status" class="form-control mb-2">
            <option <?php if($status=='Pending') echo 'selected'; ?>>Pending</option>
            <option <?php if($status=='Done') echo 'selected'; ?>>Done</option>
          </select>
        </div>
      </div>

      <button name="update" class="btn btn-warning w-100">
        Update Order ✏️
      </button>

    </form>

  </div>
</div>

<?php endforeach; ?>

<hr>

<div class="alert alert-info text-center">
  <h5>Total Orders: <?php echo $orderCount; ?></h5>
  <h5>Total Revenue: <?php echo $totalAll; ?> EGP 💰</h5>
</div>

<?php
$topProduct = '';
$maxCount = 0;

foreach($productCount as $name => $count) {
  if($count > $maxCount) {
    $maxCount = $count;
    $topProduct = $name;
  }
}
?>

<div class="alert alert-success text-center">
  <h5>🔥 Most Sold Product:</h5>
  <p>
    <?php echo $topProduct ? $topProduct . " ($maxCount times)" : "No data yet"; ?>
  </p>
</div>

</div>

</body>
</html>