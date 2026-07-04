<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE product_id='$id'";
$result = mysqli_query($conn,$query);

$product = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $product_name = $_POST['product_name'];
    $member_price = $_POST['member_price'];
    $public_price = $_POST['public_price'];
    $stock_quantity = $_POST['stock_quantity'];

    $update_query = "UPDATE products
                     SET product_name='$product_name',
                         member_price='$member_price',
                         public_price='$public_price',
                         stock_quantity='$stock_quantity'
                     WHERE product_id='$id'";

    mysqli_query($conn,$update_query);

    header("Location: products.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
</head>
<body>

<?php include("../Includes/header.php"); ?>

<h2>Edit Product</h2>

<form method="POST">

<label>Product Name</label><br>
<input type="text"
name="product_name"
value="<?php echo $product['product_name']; ?>"
required><br><br>

<label>Member Price</label><br>
<input type="number"
name="member_price"
value="<?php echo $product['member_price']; ?>"
required><br><br>

<label>Public Price</label><br>
<input type="number"
name="public_price"
value="<?php echo $product['public_price']; ?>"
required><br><br>

<label>Stock Quantity</label><br>
<input type="number"
name="stock_quantity"
value="<?php echo $product['stock_quantity']; ?>"
required><br><br>

<button type="submit" name="update">
Update Product
</button>

</form>

</body>
</html>