<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

$message = "";

if(isset($_POST['save']))
{
    $product_name = $_POST['product_name'];
    $member_price = $_POST['member_price'];
    $public_price = $_POST['public_price'];
    $stock_quantity = $_POST['stock_quantity'];

    $query = "INSERT INTO products
    (product_name, member_price, public_price, stock_quantity)

    VALUES

    ('$product_name',
     '$member_price',
     '$public_price',
     '$stock_quantity')";

    if(mysqli_query($conn,$query))
    {
        $message = "Product added successfully!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
</head>
<body>

<?php include("../Includes/header.php"); ?>

<h2>Add Product</h2>

<p><?php echo $message; ?></p>

<form method="POST">

<label>Product Name</label><br>
<input type="text"
name="product_name"
required><br><br>

<label>Member Price</label><br>
<input type="number"
name="member_price"
required><br><br>

<label>Public Price</label><br>
<input type="number"
name="public_price"
required><br><br>

<label>Stock Quantity</label><br>
<input type="number"
name="stock_quantity"
required><br><br>

<button type="submit" name="save">
Save Product
</button>

</form>

</body>
</html>