<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

if(!isset($_GET['id']))
{
    die("Receipt not found.");
}

$sale_id = $_GET['id'];

$query = "
SELECT
    sales.*,
    products.product_name,
    members.member_number

FROM sales

LEFT JOIN products
ON sales.product_id = products.product_id

LEFT JOIN members
ON sales.member_id = members.member_id

WHERE sales.sale_id = '$sale_id'
";

$result = mysqli_query($conn,$query);

$sale = mysqli_fetch_assoc($result);

if(!$sale)
{
    die("Receipt not found.");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Receipt</title>

<style>

body
{
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}

.receipt
{
    width: 500px;
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
}

h2
{
    text-align: center;
}

.row
{
    margin-bottom: 12px;
}

.label
{
    font-weight: bold;
}

.print-btn
{
    background: #198754;
    color: white;
    border: none;
    padding: 10px 15px;
    cursor: pointer;
    border-radius: 5px;
}
.back-btn
{
    background: #6c757d;
    color: white;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    margin-left: 10px;
}

.back-btn:hover
{
    background: #5a6268;
}
</style>

</head>

<body>

<div class="receipt">

<h2>SALES RECEIPT</h2>

<hr>

<div class="row">
<span class="label">Receipt No:</span>
<?php echo $sale['sale_id']; ?>
</div>

<div class="row">
<span class="label">Customer:</span>

<?php

echo $sale['member_number']
? $sale['member_number']
: "Public Customer";

?>

</div>

<div class="row">
<span class="label">Product:</span>
<?php echo $sale['product_name']; ?>
</div>

<div class="row">
<span class="label">Quantity:</span>
<?php echo $sale['quantity']; ?>
</div>

<div class="row">
<span class="label">Unit Price:</span>
KES <?php echo number_format($sale['unit_price'],2); ?>
</div>

<div class="row">
<span class="label">Total Amount:</span>
KES <?php echo number_format($sale['total_amount'],2); ?>
</div>

<div class="row">
<span class="label">Payment Type:</span>
<?php echo $sale['payment_type']; ?>
</div>

<div class="row">
<span class="label">Date:</span>
<?php echo $sale['sale_date']; ?>
</div>

<hr>

<div style="margin-top:20px;">

<button
class="print-btn"
onclick="window.print();">
Print Receipt
</button>

<a href="sales.php" class="back-btn">
Back to Sales
</a>

</div>

</div>

</body>
</html>