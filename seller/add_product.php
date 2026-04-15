<?php
session_start();
require_once '../includes/functions.php';
requireLogin();

// Ensure the user is a seller
if (!hasRole('seller')) {
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

if (isset($_POST['submit'])) {
    // Get form input values
    $product_name = sanitizeInput($_POST['product_name']);
    $description = sanitizeInput($_POST['description']);
    $price = sanitizeInput($_POST['price']);
    $quantity = sanitizeInput($_POST['quantity']);
    $seller_id = $_SESSION['user_id'];

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Define the upload directory
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES['image']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validate the image file type (e.g., JPG, JPEG, PNG, GIF)
        $valid_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $valid_extensions)) {
            $_SESSION['error_message'] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
            header("Location: add_product.php");
            exit;
        }

        // Validate the image file size (e.g., limit to 5MB)
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $_SESSION['error_message'] = "Image file size must be less than 5MB.";
            header("Location: add_product.php");
            exit;
        }

        // Move the uploaded file to the server's "uploads" folder
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // Store the image path in the database
            $image_path = 'uploads/' . basename($_FILES['image']['name']);

            // Insert product details into the database, including the image path
            $stmt = $conn->prepare("
                INSERT INTO products (product_name, description, price, quantity, seller_id, image_path) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("ssdiis", $product_name, $description, $price, $quantity, $seller_id, $image_path);

            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Product added successfully!";
                header("Location: dashboard.php");
                exit;
            } else {
                $_SESSION['error_message'] = "Error adding product: " . $stmt->error;
            }
        } else {
            $_SESSION['error_message'] = "Error uploading image.";
        }
    } else {
        $_SESSION['error_message'] = "No image uploaded.";
    }

    // Redirect back to the add product page with error message
    header("Location: add_product.php");
    exit;
}
?>

<style>
    /* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    line-height: 1.6;
    padding-top: 50px; /* Added space for fixed header if any */
}

/* Header */
header {
    background-color: #333;
    color: #fff;
    padding: 15px 0;
    text-align: center;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 1000;
}

header h1 {
    font-size: 2.5rem;
}

/* Form Container */
.form-container {
    width: 50%;
    margin: 100px auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

.form-container h2 {
    font-size: 2rem;
    margin-bottom: 20px;
    text-align: center;
    color: #333;
}

/* Form Input Fields */
.form-container label {
    font-size: 1rem;
    margin-bottom: 10px;
    display: block;
}

.form-container input[type="text"],
.form-container input[type="number"],
.form-container input[type="file"],
.form-container textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 1rem;
    background-color: #f9f9f9;
    color: #333;
}

.form-container input[type="file"] {
    padding: 5px;
}

/* Submit Button */
.form-container button {
    background-color: #27ae60;
    color: #fff;
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1.1rem;
    width: 100%;
    transition: background-color 0.3s ease;
}

.form-container button:hover {
    background-color: #2ecc71;
}

/* Footer */
footer {
    background-color: #333;
    color: #fff;
    padding: 20px;
    text-align: center;
    position: relative;
    bottom: 0;
    width: 100%;
}

footer p {
    font-size: 1rem;
    margin: 10px 0;
}

footer a {
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

footer a:hover {
    color: #e67e22;
}

/* Media Queries */
@media (max-width: 768px) {
    .form-container {
        width: 70%;
    }
}

@media (max-width: 480px) {
    .form-container {
        width: 90%;
    }
}

</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <h2>Add Product</h2>

    <!-- Display Success/Error Messages -->
    <?php
    if (isset($_SESSION['success_message'])) {
        echo "<p style='color: green;'>" . $_SESSION['success_message'] . "</p>";
        unset($_SESSION['success_message']);
    }

    if (isset($_SESSION['error_message'])) {
        echo "<p style='color: red;'>" . $_SESSION['error_message'] . "</p>";
        unset($_SESSION['error_message']);
    }
    ?>

    <!-- Product Form -->
    <form action="add_product.php" method="POST" enctype="multipart/form-data">
        <label for="product_name">Product Name:</label>
        <input type="text" name="product_name" id="product_name" required><br>

        <label for="description">Description:</label>
        <textarea name="description" id="description"></textarea><br>

        <label for="price">Price:</label>
        <input type="number" name="price" id="price" step="0.01" required><br>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required><br>

        <label for="image">Product Image:</label>
        <input type="file" name="image" id="image" accept="image/*" required><br>

        <button type="submit" name="submit" onclick="return confirm('Are you sure you want to add this product?')">Add Product</button>
    </form>
</body>
</html>

