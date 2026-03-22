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
    <style>
        /* Override shop.css modal conflict with Bootstrap modals */
        .modal.fade {
            z-index: 1050 !important;
        }
        .modal-backdrop {
            z-index: 1040 !important;
        }
    </style>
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

<section>
<?php 
include 'db.php';

// Handle Add Product
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $product_name = $_POST['product_name'];
        $price = $_POST['price'];
        $stocks = $_POST['stocks'];
        $image_name = '';
        
        // Handle image upload
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $allowed = array('jpg', 'jpeg', 'gif', 'png');
            $filename = $_FILES['product_image']['name'];
            $ext = pathinfo($filename, PATHINFO_EXTENSION);
            
            if (in_array($ext, $allowed)) {
                $image_name = time() . '_' . basename($filename);
                $upload_path = 'image/' . $image_name;
                
                if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                    echo "<script>alert('Error uploading image'); window.location.href='admin.php';</script>";
                    exit;
                }
            } else {
                echo "<script>alert('Invalid file type. Only jpg, jpeg, gif, png allowed'); window.location.href='admin.php';</script>";
                exit;
            }
        }
        
        $sql = "INSERT INTO product (product_name, price, stocks) VALUES ('$product_name', '$price', '$stocks')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Product added successfully!'); window.location.href='admin.php';</script>";
        } else {
            echo "<script>alert('Error adding product: " . $conn->error . "');</script>";
        }
    } elseif ($_POST['action'] === 'delete') {
        $product_id = $_POST['product_id'];
        $sql = "DELETE FROM product WHERE product_id='$product_id'";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Product deleted successfully!'); window.location.href='admin.php';</script>";
        } else {
            echo "<script>alert('Error deleting product: " . $conn->error . "');</script>";
        }
    } elseif ($_POST['action'] === 'update') {
        $product_id = $_POST['product_id'];
        $product_name = $_POST['product_name'];
        $price = $_POST['price'];
        
        $sql = "UPDATE product SET product_name='$product_name', price='$price' WHERE product_id='$product_id'";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Product updated successfully!'); window.location.href='admin.php';</script>";
        } else {
            echo "<script>alert('Error updating product: " . $conn->error . "');</script>";
        }
    }
}

$sql = "SELECT * FROM product";
$result = $conn->query($sql);
?>


<section class="container-fluid mt-5 pt-4">
    <div class="row g-4">

        <div class="col-lg-3 col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-center mb-4">Admin Panel</h5>

                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="product_name" placeholder="Enter product name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Price</label>
                            <input type="number" class="form-control" name="price" placeholder="Enter price" step="0.01" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stocks</label>
                            <input type="number" class="form-control" name="stocks" placeholder="Enter stock quantity" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" class="form-control" name="product_image" accept="image/jpeg,image/jpg,image/png,image/gif">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Add Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-9 col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Product List</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                include 'db.php';
                                $sql = "SELECT * FROM product";
                                $result = $conn->query($sql);
                                $count = 1;

                                while($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?= $count++ ?></td>
                                    <td><?= $row['product_name'] ?></td>
                                    <td>₱<?= $row['price'] ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal" onclick="setEditValues(<?= $row['product_id'] ?>, '<?= addslashes($row['product_name']) ?>', <?= $row['price'] ?>)">Edit</button>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editModalLabel">Edit Product</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="product_id" id="editProductId">
          <div class="mb-3">
            <label for="editProductName" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="editProductName" name="product_name" required>
          </div>
          <div class="mb-3">
            <label for="editProductPrice" class="form-label">Product Price</label>
            <input type="number" class="form-control" id="editProductPrice" name="price" step="0.01" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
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
function setEditValues(productId, productName, price) {
    document.getElementById('editProductId').value = productId;
    document.getElementById('editProductName').value = productName;
    document.getElementById('editProductPrice').value = price;
}
</script>
</body>
</html>