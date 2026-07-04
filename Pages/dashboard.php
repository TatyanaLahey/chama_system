<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

/* Total Members */
$members_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_members FROM members"
);

$members = mysqli_fetch_assoc($members_query);

/* Total Products */
$products_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_products FROM products"
);

$products = mysqli_fetch_assoc($products_query);

/* Total Sales */
$sales_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_sales FROM sales"
);

$sales = mysqli_fetch_assoc($sales_query);

/* Total Revenue */
$revenue_query = mysqli_query(
    $conn,
    "SELECT SUM(total_amount) AS total_revenue FROM sales"
);

$revenue = mysqli_fetch_assoc($revenue_query);

/* Low Stock Products */
$low_stock_query = mysqli_query(
    $conn,
    "SELECT *
     FROM products
     WHERE stock_quantity <= 5
     ORDER BY stock_quantity ASC"
);

/* Recent Sales */
$recent_sales_query = mysqli_query(
    $conn,
    "SELECT
        sales.sale_id,
        sales.customer_type,
        sales.total_amount,
        sales.sale_date,
        products.product_name
     FROM sales
     INNER JOIN products
     ON sales.product_id = products.product_id
     ORDER BY sales.sale_id DESC
     LIMIT 5"
);

/* Payment 	Type Chart */
$chart_query = mysqli_query(
    $conn,
    "SELECT
        payment_type,
        COUNT(*) AS total_transactions
     FROM sales
     GROUP BY payment_type"
);

$payment_type = [];
$payment_totals = [];

while($chart = mysqli_fetch_assoc($chart_query))
{
    $payment_type[] = $chart['payment_type'];
    $payment_totals[] = $chart['total_transactions'];
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body
{
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;

}

.dashboard-container
{
    padding: 20px;

}

h1
{
    color: #333;
}

h2
{
    color: #333;
    margin-top: 30px;
}

.welcome-text
{
    color: #666;
    margin-bottom: 20px;
}
.card:nth-child(1)
{
    border-left:5px solid #2563eb;
}

.card:nth-child(2)
{
    border-left:5px solid #16a34a;
}

.card:nth-child(3)
{
    border-left:5px solid #f59e0b;
}

.card:nth-child(4)
{
    border-left:5px solid #dc2626;
}
.dashboard-cards
{
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card
{
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: 0.3s;
    position: relative;
}

.card:hover
{
    transform: translateY(-5px);
}

.card-icon
{
    font-size: 40px;
    margin-bottom: 15px;
}

.card-title
{
    color: #666;
    font-size: 14px;
}

.card-value
{
    font-size: 32px;
    font-weight: bold;
    margin-top: 10px;
}

.number
{
    font-size: 30px;
    font-weight: bold;
    color: #0d6efd;
    margin-top: 15px;
}

table
{
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 30px;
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
    border: 1px solid #ddd;
}

.chart-container
{
    width: 350px;
    height: 350px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.dashboard-row
{
    display: flex;
    gap: 20px;
    margin-top: 20px;
}

.left-panel
{
    flex: 1;
}

.right-panel
{
    flex: 1;
}
</style>

</head>

<body>
       <?php include("../Includes/header.php"); ?>

<div class="dashboard-container">
<div class="page-header">

    <div>

        <h1>Dashboard</h1>

        <p class="welcome-text">
            Welcome back,
            <strong><?php echo $_SESSION['full_name']; ?></strong>
        </p>

    </div>

</div>

    <div class="dashboard-cards">

        <div class="card">
            <h3>👥 Total Members</h3>
            <div class="number">
                <?php echo $members['total_members']; ?>
            </div>
        </div>

        <div class="card">
            <h3>📦 Total Products</h3>
            <div class="number">
                <?php echo $products['total_products']; ?>
            </div>
        </div>

        <div class="card">
            <h3>🛒 Total Sales</h3>
            <div class="number">
                <?php echo $sales['total_sales']; ?>
            </div>
        </div>

        <div class="card">
            <h3>💰 Total Revenue</h3>
            <div class="number">
                KES <?php echo number_format($revenue['total_revenue'] ?? 0, 2); ?>
            </div>
        </div>

    </div>
<div class="dashboard-row">

    <div class="left-panel">
	
        <h2>Payment Methods</h2>

        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>

    </div>

    <div class="right-panel">

        
    <h2>Low Stock Alert</h2>

    <table>

        <tr>
            <th>Product Name</th>
            <th>Stock Remaining</th>
        </tr>

        <?php

        if(mysqli_num_rows($low_stock_query) > 0)
        {
            while($row = mysqli_fetch_assoc($low_stock_query))
            {
        ?>

        <tr>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['stock_quantity']; ?></td>
        </tr>

        <?php
            }
        }
        else
        {
        ?>

        <tr>
            <td colspan="2">
                No products are running low on stock.
            </td>
        </tr>
   

   
        <?php } ?>

    </table>

    <h2>Recent Sales</h2>

    <table>

        <tr>
            <th>Sale ID</th>
            <th>Product</th>
            <th>Customer Type</th>
            <th>Total Amount</th>
            <th>Sale Date</th>
        </tr>

        <?php while($sale = mysqli_fetch_assoc($recent_sales_query)) { ?>

        <tr>

            <td><?php echo $sale['sale_id']; ?></td>

            <td><?php echo $sale['product_name']; ?></td>

            <td><?php echo $sale['customer_type']; ?></td>

            <td>
                KES <?php echo number_format($sale['total_amount'], 2); ?>
            </td>

            <td><?php echo $sale['sale_date']; ?></td>

        </tr>
        <?php } ?>

    </table>

    

</div>

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx,
{
    type: 'doughnut',
    cutout: '70%',

    data:
    {
        labels: <?php echo json_encode($payment_type); ?>,

        datasets:
        [{
            data: <?php echo json_encode($payment_totals); ?>,

            backgroundColor:
            [
                '#2563eb',
                '#16a34a',
                '#f59e0b',
                '#dc2626',
                '#7c3aed',
                '#0891b2'
            ]
        }]
    },

    options:
    {
        responsive: true,
        maintainAspectRatio: false,

        plugins:
        {
            legend:
            {
                position: 'bottom'
            }
        }
    }
});

</script>

</body>
</html>