<?php
session_start();
require_once 'includes/db.php'; // Include the database connection

// Ensure the user is logged in and is a seller
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'seller') {
    header('Location: login.php');
    exit();
}

// Handle Product Add
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    $description = $_POST['description'];

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $add_sql = "INSERT INTO products (name, price, image, description) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($add_sql);
        $stmt->bind_param('ssss', $name, $price, $image, $description);
        $stmt->execute();
        echo "<script>
        alert('Product added successfully!');
        window.location.href='seller.php';
        </script>";
    } else {
        echo "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Style the page container */
.container {
    width: 80%;
    max-width: 800px;
    margin: 0 auto; /* Center the container */
    padding: 20px;
    background-color: #f9f9f9; /* Light background color */
    border-radius: 8px; /* Rounded corners */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Light shadow for depth */
}

/* Heading */
h1 {
    text-align: center;
    font-size: 24px;
    color: #333;
    margin-bottom: 20px;
}

/* Form styles */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Label styles */
label {
    font-size: 16px;
    color: #333;
    font-weight: bold;
}

/* Input styles */
input[type="text"],
input[type="file"],
textarea {
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 5px;
    width: 100%;
    box-sizing: border-box;
}

/* Textarea style */
textarea {
    resize: vertical; /* Allow vertical resizing only */
    height: 120px;
}

/* Button styles */
button {
    padding: 12px 20px;
    font-size: 16px;
    background-color: #4CAF50; /* Green background */
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    align-self: center;
}

/* Button hover effect */
button:hover {
    background-color: #45a049; /* Darker green */
}

/* Button focus effect */
button:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(72, 152, 63, 0.6);
}

/* Error message styling (optional) */
.error-message {
    color: red;
    font-size: 14px;
    text-align: center;
}

/* Success message styling (optional) */
.success-message {
    color: green;
    font-size: 14px;
    text-align: center;
}
    </style>
</head>
<body>

    <header>
        <h1>Add New Product</h1>
    </header>

    <div class="container">
        <form method="POST" enctype="multipart/form-data">
            <label for="name">Product Name:</label>
            <input type="text" name="name" required><br><br>

            <label for="price">Price:</label>
            <input type="number" name="price" step="0.01" required><br><br>

            <label for="image">Product Image:</label>
            <input type="file" name="image" required><br><br>

            <label for="description">Description:</label>
            <textarea name="description" required></textarea><br><br>

            <button type="submit" name="add_product" onclick="return confirm('Are you sure you want to add this product?')">Add Product</button>
        </form>
    </div>

</body>
</html>
