<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Our Services</title>
    <link rel="stylesheet" href="passport.css">
</head>
<body>

<header class="navbar">
  <div class="logo-box"></div>

  <nav class="nav-links">
    <a href="index.php">HOME</a>
    <a href="about.php">ABOUT US</a>

    <?php if(isset($_SESSION['user'])){ ?>
        <a href="dashboard.php">DASHBOARD</a>
        <a href="logout.php">LOGOUT</a>
    <?php } else { ?>
        <a href="login.php">LOGIN</a>
    <?php } ?>

    <a href="service.php">SERVICE</a>
  </nav>
</header>

<section style="padding:100px 20px; text-align:center;">
    <h2>Our Services</h2>
    <p style="max-width:800px; margin:auto; line-height:1.8;">
        ✈ Flight Booking with best prices<br><br>
        🏨 Luxury Hotel Reservations<br><br>
        🗺 Personalized Travel Packages<br><br>
        📄 Visa Assistance & Documentation<br><br>
        🌍 Guided Tours & Adventure Trips
    </p>
</section>

</body>
</html>
