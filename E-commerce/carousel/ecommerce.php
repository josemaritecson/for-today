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
      <img src="placeholder_landscape2.png" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="placeholder_landscape2.png" class="d-block w-100">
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
<?php 
include 'db.php';
$sql = "SELECT * FROM product";
$result = $conn->query($sql);
?>

<div class="product-grid">
<?php while($product = $result->fetch_assoc()): ?>
  <div class="product-card">

    <div class="product-img-holder">
      <img src="showimage.php?id=<?php echo $product['product_id']; ?>">
    </div>

    <div class="label-box">
      <strong>Product Name:</strong> <?php echo $product['product_name']; ?>
    </div>

    <div class="label-box">
      <strong>Price:</strong> ₱<?php echo number_format($product['price'], 2); ?>
    </div>

    <div class="label-box">
      <strong>Stocks Available:</strong> <?php echo $product['stocks']; ?>
    </div>

    <div class="btn-group">
      <button class="add-cart"
        onclick="openModal(
          'add',
          <?php echo $product['product_id']; ?>,
          '<?php echo addslashes($product['product_name']); ?>',
          <?php echo $product['price']; ?>
        )">
        Add to Cart
      </button>

      <button class="buy-now"
        onclick="openModal(
          'buy',
          <?php echo $product['product_id']; ?>,
          '<?php echo addslashes($product['product_name']); ?>',
          <?php echo $product['price']; ?>
        )">
        Buy Now
      </button>
    </div>

  </div>
<?php endwhile; ?>
</div>
</section>

<!-- SIMPLE MODAL -->
<div id="simpleModal" class="simple-modal">
  <div class="simple-modal-content">
    <span class="close-btn" onclick="closeModal()">&times;</span>

    <h3 id="modalTitle"></h3>
    
    <div class="modal-section">
      <h5>Product Details</h5>
      <p><strong>Product: </strong><span id="modalProduct"></span></p>
      <p><strong>Quantity: </strong><input type="number" id="quantityInput" name="quantity" min="1" max="100" value="1" style="width: 80px; padding: 5px;" onchange="updateTotalPrice()" oninput="updateTotalPrice()"/></p>
      <p><strong>Total Price: </strong> ₱<span id="modalPrice"></span></p>
    </div>

    <div class="modal-section">
      <h5>Customer Information</h5>
      <div class="form-group">
        <label for="customerName"><strong>Full Name:</strong></label>
        <input type="text" id="customerName" name="name" placeholder="Enter your full name" required/>
      </div>
      <div class="form-group">
        <label for="customerEmail"><strong>Email:</strong></label>
        <input type="email" id="customerEmail" name="email" placeholder="Enter your email" required/>
      </div>
      <div class="form-group">
        <label for="customerPhone"><strong>Contact Number:</strong></label>
        <input type="tel" id="customerPhone" name="phone" placeholder="Enter your phone number" required/>
      </div>
      <div class="form-group">
        <label for="customerAddress"><strong>Address:</strong></label>
        <textarea id="customerAddress" name="address" placeholder="Enter your delivery address" rows="3" required></textarea>
      </div>
    </div>

    <div style="margin-top: 20px; text-align: center;">
      <button onclick="confirmOrder()">Confirm Order</button>
      <button onclick="closeModal()">Cancel</button>
    </div>
  </div>
</div>

<footer>
  <hr>
  <p>&copy; 2024–2025 Shop Name, Inc.</p>
  <?php include 'footer.php'; ?>
</footer>

<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

<script>
function updateTotalPrice() {
  const quantity = parseInt(document.getElementById("quantityInput").value) || 1;
  const totalPrice = currentProductPrice * quantity;
  document.getElementById("modalPrice").innerText = totalPrice.toFixed(2);
}

function openModal(type, id, name, price) {
  currentModalType = type;
  currentProductId = id;
  currentProductPrice = price;
  
  document.getElementById("modalProduct").innerText = name;
  document.getElementById("modalPrice").innerText = price.toFixed(2);
  document.getElementById("quantityInput").value = 1;
  
  document.getElementById("customerName").value = '';
  document.getElementById("customerEmail").value = '';
  document.getElementById("customerPhone").value = '';
  document.getElementById("customerAddress").value = '';

  if (type === 'add') {
    document.getElementById("modalTitle").innerText = "Add to Cart";
  } else {
    document.getElementById("modalTitle").innerText = "Proceed to Purchase";
  }

  document.getElementById("simpleModal").style.display = "block";
}

function closeModal() {
  document.getElementById("simpleModal").style.display = "none";
}

function confirmOrder() {
  const name = document.getElementById("customerName").value.trim();
  const email = document.getElementById("customerEmail").value.trim();
  const phone = document.getElementById("customerPhone").value.trim();
  const address = document.getElementById("customerAddress").value.trim();
  const quantity = document.getElementById("quantityInput").value;
  const product = document.getElementById("modalProduct").innerText;
  
  if (!name || !email || !phone || !address) {
    alert('Please fill in all customer information fields.');
    return;
  }
  
  if (!email.includes('@')) {
    alert('Please enter a valid email address.');
    return;
  }
  
  if (isNaN(quantity) || quantity < 1) {
    alert('Please enter a valid quantity.');
    return;
  }
  
  if (currentModalType === 'add') {
    alert(`Added ${quantity} ${product}(s) to cart!\n\nCustomer: ${name}\nEmail: ${email}`);
  } else {
    // Submit order to purchase.php
    console.log('Submitting order with:', {
      product_id: currentProductId,
      product_name: product,
      price: currentProductPrice,
      total_order: quantity
    });
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'purchase.php';
    
    form.innerHTML = `
      <input type="hidden" name="product_id" value="${currentProductId}">
      <input type="hidden" name="product_name" value="${product}">
      <input type="hidden" name="price" value="${currentProductPrice}">
      <input type="hidden" name="total_order" value="${quantity}">
      <input type="hidden" name="total_price" value="${currentProductPrice * quantity}">
    `;
    
    document.body.appendChild(form);
    form.submit();
    return;
  }
  
  closeModal();
}

window.onclick = function(event) {
  const modal = document.getElementById("simpleModal");
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>

</body>
</html>