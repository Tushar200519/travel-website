<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Passport</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="passport.css" />
</head>
<body>

  <header class="navbar">
  <div class="logo-box">
  </div>

  <nav class="nav-links">
    <a href="#home">HOME</a>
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

  <!-- Hero -->
  <section class="hero">
    <div class="hero-overlay"></div>

    <div class="container hero-content">
      <h1>TRAVEL AGENCY</h1>
      <p>
        Step into a new era of exploration with our AR-powered travel experience. Imagine pointing your phone at a landmark and instantly seeing its history, cultural facts, and hidden stories come to life right before your eyes. Whether you’re wandering ancient streets, exploring breathtaking landscapes, or planning your next adventure, our platform brings destinations to life through immersive 3D visuals, interactive maps, and real-time AR guides. Travel smarter, explore deeper, and make every journey unforgettable—because the world is more magical when you can see it in AR.
      </p>
      <a class="btn" href="#">LEARN MORE</a>
    </div>
  </section>

  <!-- Services -->
  <section class="services">
    <div class="container">
      <h2 class="section-title">Our services</h2>
      <p class="section-subtitle">
        We create personalized travel packages, book flights and hotels, and offer guided local experiences.
Enjoy hassle-free visa support, travel insurance, and exclusive deals for groups and families.
      </p>

      <div class="grid">
        <div class="card">
          <img src="mountain.jpeg" class="zoom-img" alt="">

          <div class="card-body">
            <h3>Mountain</h3>
            <p>
              Mountains are majestic natural formations rising high above the land, shaping landscapes and climates.
They are home to diverse wildlife, unique vegetation, and breathtaking scenic views.
Mountains also offer adventure, recreation, and a peaceful escape from everyday life.
            </p>
            <a class="btn-sm" href="#">Book Now</a>
          </div>
        </div>

        <div class="card">
          <img src="ocean.jpeg" class="zoom-img"alt="">
          <div class="card-body">
            <h3>Ocean Beach</h3>
            <p>
              Ocean beaches are stunning stretches of sand where the sea meets the shore, creating a serene escape.
They offer sun, waves, and a playground for relaxation, water sports, and seaside adventures.
Beaches are also home to unique marine life and breathtaking sunsets that captivate every visitor.
            </p>
            <a class="btn-sm" href="#">Book Now</a>
          </div>
        </div>

        <div class="card">
          <img src="kashmir.jpeg"class="zoom-img"alt="">
          <div class="card-body">
            <h3>Kashmir in Winter Valley</h3>
            <p>
              Kashmir in winter is a breathtaking wonderland of snow-covered valleys and majestic mountains.
The serene landscapes are dotted with frost-kissed trees, frozen lakes, and charming villages.
It’s a perfect destination for winter adventures, cozy retreats, and magical scenic beauty.
            </p>
            <a class="btn-sm" href="#">Book Now</a>
          </div>
        </div>

        <div class="card">
          <img src="lakewithforestarea.jpeg"class="zoom-img" alt="">
          <div class="card-body">
            <h3>Forest with Lake</h3>
            <p>
              A forest with a lake is a serene blend of lush greenery and calm, reflective waters.
It’s a haven for wildlife, offering peaceful trails, birdwatching, and nature exploration.
The tranquil lake mirrors the surrounding forest, creating a perfect escape into nature’s beauty.
              </p>
               <a class="btn-sm" href="#">Book Now</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Quote -->
  <section class="quote">
    <div class="container quote-box">
      <p class="quote-text">
        We are dedicated to creating unforgettable journeys tailored to your dreams.
From flights and hotels to guided tours and adventure experiences, we handle every detail.
Our goal is to make travel seamless, safe, and full of memorable moments.
      </p>
      <span class="quote-author"> [[Client Name]],High Net Worth individual</span>
    </div>
  </section>

  <!-- Contact -->
  <section class="contact">
    <div class="container">
      <h2 class="section-title">Contact</h2>

      <div class="contact-grid">
        <div class="contact-block">
          <h4>Office Address in Tenerife</h4>
          <p>Canary Islands, Spain</p>
        </div>

        <div class="contact-block">
          <h4>Opening Hours</h4>
          <p>Mon–Fri: 9am – 5pm</p>
          <p>Saturday: 10am – 2pm</p>
          <p>Sunday: Closed</p>
        </div>

        <div class="contact-block">
          <h4>Contact</h4>
          <p>[[phonenumber]]</p>
          <p>[[email]]</p>
        </div>

        <div class="contact-block">
          <h4>Socials</h4>
          <p>Facebook / Instagram / LinkedIn</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p>© 2026 Passport.</p>
    </div>
  </footer>

</body>
</html>
