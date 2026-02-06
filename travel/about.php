<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>About Us</title>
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

    <a href="index.php#service">SERVICE</a>
  </nav>
</header>

<section style="padding:100px 20px; text-align:center;">
    <h2>About Us</h2>
    <p style="max-width:800px; margin:auto; line-height:1.8;">
        We are a passionate travel agency dedicated to creating unforgettable journeys.
        Our mission is to make travel seamless, luxurious, and deeply memorable.
        From mountain adventures to ocean escapes, we craft experiences tailored to your dreams.
    </p>
</section>

</body>
</html>
