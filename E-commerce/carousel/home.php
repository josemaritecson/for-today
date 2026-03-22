<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E</title>

    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="carousel.css" rel="stylesheet" />
    <link href="shop.css" rel="stylesheet" />
    <link href="footer.css" rel="stylesheet" />
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2 fixed-top">
  <div class="container-fluid">

 <div class="d-flex align-items-center">
      <a class="navbar-brand fw-bold text-white me-3" href="#">Shop Name</a>
      <a class="nav-link text-white me-3" href="home.php">Home</a>
      <a class="nav-link text-white me-3" href="ecommerce.php">Products</a>
      <a class="nav-link text-white me-3" href="about.php">About</a>
      <a class="nav-link text-white" href="contact.php">Contact Us</a>
    </div>

    <div class="d-flex align-items-center">
      <a href="#" class="nav-link fs-4 me-3">👤</a>
      <a href="#" class="nav-link fs-4">🛒</a>
    </div>

  </div>
</nav>

<!-- carousel -->
<div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="carousel1.jpg" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="carousel2.jpg" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="carousel3.jpg" class="d-block w-100">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

</section>

<div>
  <section>
    <div class="container marketing">
      <div class="row featurette">
        <div class="col-md-7">
          <h2 class="featurette-heading fw-normal lh-1">Welcome to Our Shop</h2>
          <p class="lead">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut aperiam pariatur odio nemo voluptatem dolore maxime. Assumenda distinctio dolore optio, magni ratione consequuntur nostrum. Sunt eum nesciunt corrupti nulla magnam.</p>
          <br>
            <p>We offer high quality products at competitive prices. Browse our collection and find the perfect items for you!  </p>
        </div>
      </div>
    </div>
  </section>
</div>

<footer>
  <hr>
  <p>&copy; 2024–2025 Shop Name, Inc.</p>
  <?php include 'footer.php'; ?>
</footer>

<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>