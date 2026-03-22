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

<section>
    <form>
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" placeholder="Your Name">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" placeholder="Your Email">
        </div>
        <div class="mb-3">
            <label for="contact" class="form-label">Contact Number</label>
            <input type="tel" class="form-control" id="contact" placeholder="Your Contact Number">
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</section>


<footer>
  <hr>
  <p>&copy; 2024–2025 Shop Name, Inc.</p>
  <?php include 'footer.php'; ?>
</footer>

</body>
</html>