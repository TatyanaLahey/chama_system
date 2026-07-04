<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

$search = "";

/* Total Revenue */
$revenue_query = mysqli_query(
    $conn,
    "SELECT SUM(total_amount) AS total_revenue FROM sales"
);

$revenue = mysqli_fetch_assoc($revenue_query);

/* Total Sales */
$sales_count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_sales FROM sales"
);

$sales_count = mysqli_fetch_assoc($sales_count_query);

$query = "
SELECT
    sales.sale_id,
    sales.customer_type,
    sales.quantity,
    sales.unit_price,
    sales.total_amount,
    sales.payment_type,
    sales.sale_date,
    members.member_number,
    products.product_name

FROM sales

LEFT JOIN members
ON sales.member_id = members.member_id

LEFT JOIN products
ON sales.product_id = products.product_id
";

if(isset($_GET['search']) && !empty($_GET['search']))
{
    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );

    $query .= "
    WHERE
        members.member_number LIKE '%$search%'
        OR products.product_name LIKE '%$search%'
        OR sales.payment_type LIKE '%$search%'
        OR sales.customer_type LIKE '%$search%'
    ";
}

$query .= " ORDER BY sales.sale_id DESC";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Sales Reports</title>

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

.dashboard-cards
{
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.card
{
    background: white;
    border-radius: 10px;
    padding: 20px;
    width: 250px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
    text-align: center;
}

.card h3
{
    margin: 0;
    color: #555;
}

.number
{
    font-size: 28px;
    font-weight: bold;
    color: #0d6efd;
    margin-top: 10px;
}

.search-box
{
    margin-bottom: 20px;
}

.search-box input
{
    padding: 10px;
    width: 350px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.search-btn
{
    padding: 10px 15px;
    background: #0d6efd;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.clear-btn
{
    padding: 10px 15px;
    background: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.print-btn
{
    padding: 10px 15px;
    background: #198754;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-left: 10px;
}

table
{
    width: 100%;
    border-collapse: collapse;
}

table th
{
    background: #0d6efd;
    color: white;
    padding: 12px;
    text-align: left;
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

<h2>Sales Reports</h2>

<div class="dashboard-cards">

    <div class="card">
        <h3>Total Sales</h3>
        <div class="number">
            <?php echo $sales_count['total_sales']; ?>
        </div>
    </div>

    <div class="card">
        <h3>Total Revenue</h3>
        <div class="number">
            KES <?php echo number_format($revenue['total_revenue'],2); ?>
        </div>
    </div>

</div>

<form method="GET" class="search-box">

    <input
        type="text"
        name="search"
        placeholder="Search member, product or payment type..."
        value="<?php echo $search; ?>">

    <button type="submit" class="search-btn">
        Search
    </button>

    <a href="reports.php" class="clear-btn">
        Clear
    </a>

    <a href="#" onclick="window.print();" class="print-btn">
        Print Report
    </a>

</form>

<table>

<tr>
    <th>Sale ID</th>
    <th>Customer Type</th>
    <th>Member Number</th>
    <th>Product</th>
    <th>Quantity</th>
    <th>Unit Price</th>
    <th>Total Amount</th>
    <th>Payment Type</th>
    <th>Sale Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['sale_id']; ?></td>

<td><?php echo $row['customer_type']; ?></td>

<td>
<?php
echo $row['member_number']
? $row['member_number']
: "Public Customer";
?>
</td>

<td><?php echo $row['product_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>KES <?php echo number_format($row['unit_price'],2); ?></td>

<td>KES <?php echo number_format($row['total_amount'],2); ?></td>

<td>
<?php
echo !empty($row['payment_type'])
? $row['payment_type']
: "Not Recorded";
?>
</td>

<td><?php echo $row['sale_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>