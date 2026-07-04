<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $query = "SELECT * FROM products
              WHERE product_name LIKE '%$search%'
              ORDER BY product_id ASC";
}
else
{
    $query = "SELECT * FROM products
              ORDER BY product_id ASC";
}

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Products</title>

<style>

body
{
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 20px;
}

.container
{
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
}

h2
{
    color: #333;
}

.search-box
{
    margin-bottom: 20px;
}

.search-box input
{
    padding: 10px;
    width: 300px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.search-btn
{
    padding: 10px 15px;
    background-color: #0d6efd;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.search-btn:hover
{
    background-color: #0b5ed7;
}
.clear-btn
{
    padding: 10px 15px;
    background: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.add-btn
{
    display: inline-block;
    padding: 10px 15px;
    background-color: #198754;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-bottom: 20px;
}

.add-btn:hover
{
    background-color: #157347;
}

table
{
    width: 100%;
    border-collapse: collapse;
}

table th
{
    background-color: #0d6efd;
    color: white;
    padding: 12px;
    text-align: left;
}

table td
{
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.edit-btn
{
    background-color: #0d6efd;
    color: white;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 4px;
}

.delete-btn
{
    background-color: #dc3545;
    color: white;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 4px;
}

.edit-btn:hover
{
    background-color: #0b5ed7;
}

.delete-btn:hover
{
    background-color: #bb2d3b;
}

.low-stock
{
    color: red;
    font-weight: bold;
}

</style>

</head>

<body>

<?php include("../Includes/header.php"); ?>

<div class="container">

<h2>Product Management</h2>

<form method="GET" class="search-box">

    <input
        type="text"
        name="search"
        placeholder="Search product">

    <button
        type="submit"
        class="search-btn">

        Search

    </button>
      <a href="products.php" class="clear-btn">
        Clear
    </a>
</form>

<a href="add_product.php" class="add-btn">
    + Add New Product
</a>

<table>

<tr>
    <th>ID</th>
    <th>Product Name</th>
    <th>Member Price</th>
    <th>Public Price</th>
    <th>Stock Quantity</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

    <td><?php echo $row['product_id']; ?></td>

    <td><?php echo $row['product_name']; ?></td>

    <td>KES <?php echo number_format($row['member_price'],2); ?></td>

    <td>KES <?php echo number_format($row['public_price'],2); ?></td>

    <td>

        <?php
        if($row['stock_quantity'] <= 5)
        {
            echo "<span class='low-stock'>".$row['stock_quantity']." (Low Stock)</span>";
        }
        else
        {
            echo $row['stock_quantity'];
        }
        ?>

    </td>

    <td>

        <a
        href="edit_product.php?id=<?php echo $row['product_id']; ?>"
        class="edit-btn">

        Edit

        </a>

        <a
        href="delete_product.php?id=<?php echo $row['product_id']; ?>"
        class="delete-btn"
        onclick="return confirm('Delete this product?');">

        Delete

        </a>

    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>