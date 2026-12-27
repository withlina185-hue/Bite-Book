<!doctype html>
<html lang="en">
<head>
  
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Account - Bite & Book</title><!--Leena Nofal-->
  <link rel="stylesheet" href="css/bite-pages.css">
  <link rel="stylesheet" href="css/bite-responsive.css">
  <link rel="stylesheet" href="css/navstyle.css">
  <script src="js/account.js" defer></script>
</head>
<body class="bite-pages">
  <!--Navigation section-->
  <header>
    <a href="home.php"><img src="image/logo2.jpg" alt="Logo" style="width:80px;height:80px"></a>
    <nav>
      <a href="home.php">Home</a>
      <a href="menu.php">Menu</a>
      <a href="build-meal.php">Build Meal</a>
      <a href="reservation.php">Reserve Table</a>
      <a href="subscription.php">Subscription</a>
      <a href="about.php">About</a>
      <a href="login.php">Login</a>
      <a href="account.php" class="active">My Account</a>
    </nav>
  </header>
  <main class="bite-main">
    <div class="page-heading">
      <div><p class="eyebrow">My Account</p><h1>Good afternoon, Maya.</h1><p>Here’s what’s happening with your meals.</p></div>
      <a class="button" href="build-meal.php">Build a meal ＋</a>
    </div>
    <div class="account-grid">
      <aside class="panel profile">
        <div class="avatar">MR</div><strong>Maya Rahman</strong><small>maya@example.com</small>
        <nav aria-label="Account sections">
          <button data-panel="overview" aria-pressed="true">Overview</button>
          <button data-panel="orders" aria-pressed="false">Orders</button>
          <button data-panel="reservations" aria-pressed="false">Reservations</button>
          <button data-panel="favorites" aria-pressed="false">Favorite meals</button>
          <button data-panel="settings" aria-pressed="false">Profile settings</button>
        </nav>
      </aside>
      <div class="account-content">
        <section id="overview">
          <div class="reservation panel">
            <div><p class="eyebrow">Next reservation</p><h2>Friday dinner</h2><p>May 23 at 19:30 · Table for 2</p></div>
            <div class="inline-actions"><a class="outline" href="build-meal.php">Choose meals</a></div>
          </div>
          <div class="account-cards">
            <section class="panel"><div class="card-heading"><h2>Current plan</h2></div><span class="plan">STANDARD</span><p><strong class="large">7</strong> meals remaining</p><progress value="7" max="12" aria-label="Meals remaining"></progress></section>
            <section class="panel"><div class="card-heading"><h2>Recent order</h2><button class="text-button" data-panel="orders">View all</button></div><h3>Custom Bowl</h3><p>May 14 · 480 g</p><strong>14.80 JOD</strong></section>
          </div>
          <section class="panel"><div class="card-heading"><h2>Favorite meals</h2><button class="text-button" data-panel="favorites">View all</button></div><div class="favorites"><a href="build-meal.php?type=Bowl">Mediterranean Chicken Bowl →</a><a href="build-meal.php?type=Salad">Garden Salad →</a></div></section>
        </section>
        <section class="panel" id="orders" hidden><h2>Orders</h2><p>Recent order · Custom Bowl · 14.80 JOD</p><h3>Meals in your bag</h3><ul id="bag-meals"></ul><p id="bag-empty">Your bag is empty.</p><a href="build-meal.php">Build a meal</a></section>
        <section class="panel" id="reservations" hidden><h2>Reservations</h2><p>Friday dinner · May 23 at 19:30 · Table for 2</p></section>
        <section class="panel" id="favorites" hidden><h2>Favorite meals</h2><div class="favorites"><a href="build-meal.php?type=Bowl">Build a bowl →</a><a href="build-meal.php?type=Salad">Build a salad →</a></div></section>
        <section class="panel" id="settings" hidden><h2>Profile settings</h2><dl><dt>Name</dt><dd>Maya Rahman</dd><dt>Email</dt><dd>maya@example.com</dd></dl></section>
      </div>
    </div>
  </main>
  <!--Footer section-->
  <footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF;">
  <span>Bite & Book</span>
  <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
</footer>
</body>
</html>
