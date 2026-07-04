<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

$message = "";

/* Load Products */

$product_query =
"SELECT * FROM products
 ORDER BY product_name ASC";

$product_result =
mysqli_query($conn, $product_query);

if(isset($_POST['save_sale']))
{
    $member_number =
    trim($_POST['member_number']);

    $product_id =
    $_POST['product_id'];

    $quantity =
    (int)$_POST['quantity'];

    $payment_type =
    $_POST['payment_type'];

    $member_id = NULL;

    $customer_type = "Public";

    /* Verify Member */

    if(!empty($member_number))
    {
        $member_query =
        "SELECT *
         FROM members
         WHERE member_number='$member_number'";

        $member_result =
        mysqli_query($conn,$member_query);

        if(mysqli_num_rows($member_result) > 0)
        {
            $member =
            mysqli_fetch_assoc($member_result);

            $member_id =
            $member['member_id'];

            $customer_type =
            "Member";
        }
    }

    /* Get Product */

    $product_query2 =
    "SELECT *
     FROM products
     WHERE product_id='$product_id'";

    $product_result2 =
    mysqli_query($conn,$product_query2);

    $product =
    mysqli_fetch_assoc($product_result2);

    if($product)
    {
        if($quantity > $product['stock_quantity'])
        {
            $message =
            "Error: Only "
            . $product['stock_quantity']
            . " item(s) available in stock.";
        }
        else
        {
            if($customer_type == "Member")
            {
                $unit_price =
                $product['member_price'];
            }
            else
            {
                $unit_price =
                $product['public_price'];
            }

            $total_amount =
            $unit_price * $quantity;

            if($member_id === NULL)
            {
                $member_value = "NULL";
            }
            else
            {
                $member_value = $member_id;
            }

            $sale_query =
            "INSERT INTO sales
            (
                member_id,
                product_id,
                quantity,
                unit_price,
                customer_type,
                total_amount,
                payment_type,
                sale_date
            )
            VALUES
            (
                $member_value,
                '$product_id',
                '$quantity',
                '$unit_price',
                '$customer_type',
                '$total_amount',
                '$payment_type',
                NOW()
            )";

            if(mysqli_query($conn,$sale_query))
            {
                $sale_id =
                mysqli_insert_id($conn);

                $new_stock =
                $product['stock_quantity']
                - $quantity;

                mysqli_query(
                    $conn,
                    "UPDATE products
                     SET stock_quantity='$new_stock'
                     WHERE product_id='$product_id'"
                );

                header(
                    "Location: receipt.php?id="
                    . $sale_id
                );

                exit();
            }
            else
            {
                $message =
                "Database Error: "
                . mysqli_error($conn);
            }
        }
    }
}

/* Recent Transactions */

$recent_sales =
mysqli_query(
    $conn,
    "SELECT
        sales.sale_id,
        products.product_name,
        sales.total_amount
     FROM sales

     INNER JOIN products
     ON sales.product_id = products.product_id

     ORDER BY sales.sale_id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Sales Processing</title>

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

.message
{
    background: #e9f7ef;
    color: #198754;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 20px;
}

input,
select
{
    width: 300px;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button
{
    background: #0d6efd;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
}

button:hover
{
    background: #0b5ed7;
}

table
{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th
{
    background: #0d6efd;
    color: white;
    padding: 12px;
}

table td
{
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

</style>

</head>

<body>

<?php include("../Includes/header.php"); ?>

<div class="container">

<h2>Member Verification and Sales Processing</h2>

<?php if(!empty($message)) { ?>

<div class="message">

<?php echo $message; ?>

</div>

<?php } ?>

<form method="POST">

<label>Member Number (Optional)</label><br>

<input
type="text"
name="member_number">

<br>

<label>Select Product</label><br>

<select
name="product_id"
required>

<option value="">
Select Product
</option>

<?php

mysqli_data_seek($product_result,0);

while($row =
mysqli_fetch_assoc($product_result))
{
?>

<option
value="<?php echo $row['product_id']; ?>">

<?php echo $row['product_name']; ?>

</option>

<?php } ?>

</select>

<br>

<label>Quantity</label><br>

<input
type="number"
name="quantity"
min="1"
required>

<br>

<label>Payment Type</label><br>

<select
name="payment_type"
required>

<option value="">
Select Payment Type
</option>

<option value="Cash">
Cash
</option>

<option value="Mpesa">
Mpesa
</option>

</select>

<br>

<button
type="submit"
name="save_sale">

Process Sale

</button>

</form>

<h3>Recent Transactions</h3>

<table>

<tr>
    <th>Sale ID</th>
    <th>Product</th>
    <th>Amount</th>
</tr>

<?php
while($sale =
mysqli_fetch_assoc($recent_sales))
{
?>

<tr>

<td><?php echo $sale['sale_id']; ?></td>

<td><?php echo $sale['product_name']; ?></td>

<td>
KES
<?php echo number_format($sale['total_amount'],2); ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>