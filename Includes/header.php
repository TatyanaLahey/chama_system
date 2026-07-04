<?php if($_SESSION['role'] == 'Admin') { ?>

<a href="../Pages/users.php">Users</a>

<?php } ?>

<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*
{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body
{
    background:#f5f7fb;
}

/* SIDEBAR */

.sidebar
{
    position:fixed;
    left:0;
    top:0;
    width:260px;
    height:100vh;

    background:linear-gradient(
    180deg,
    #08264d,
    #0d2f5e,
    #0a2245);

    color:white;
}

/* LOGO SECTION */

.logo
{
    padding:25px 20px;
    border-bottom:1px solid rgba(255,255,255,.08);
  
    display:flex;
    gap:15px;
    align-items:center;
}

.logo i
{
	
    font-size:38px;
}

.logo-text h2
{
    font-size: 28px;
    margin-bottom: 5px;
    color: #ffffff;
    font-weight: bold;
}

.logo-text p
{
    font-size:13px;
    line-height:20px;
    color:white;
}

/* SECTION TITLE */

.menu-title
{
    padding:25px 20px 10px;
    font-size:12px;
    letter-spacing:1px;
    color:#9db7e5;
    text-transform:uppercase;
}

/* MENU */

.sidebar ul
{
    list-style:none;
}

.sidebar ul li
{
    margin:8px 12px;
}

.sidebar ul li a
{
    display:flex;
    align-items:center;
    gap:15px;

    text-decoration:none;
    color:white;

    padding:14px 16px;

    border-radius:10px;

    transition:.3s;
}

.sidebar ul li a:hover
{
    background:#1f5fc9;
}

.sidebar ul li a.active
{
    background:#2f73e0;
}

.sidebar ul li i
{
    width:20px;
    text-align:center;
}

/* TOPBAR */

.topbar
{
    position:fixed;
    left:260px;
    right:0;
    top:0;

    height:70px;

    background:white;

    display:flex;
    justify-content:flex-end;
    align-items:center;

    padding:0 30px;

    border-bottom:1px solid #ddd;
    z-index:100;
}

.user-box
{
    font-weight:bold;
    color:#333;
}

/* PAGE CONTENT */

.main-content
{
    margin-left:260px;
    margin-top:70px;
    padding:25px;
}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">

        <i class="fas fa-users"></i>

        <div class="logo-text">

            <h2>VERIFUND</h2>


        </div>

    </div>

    <div class="menu-title">
        Main Modules
    </div>

    <ul>

        <li>
            <a href="../Pages/dashboard.php" class="active">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="../Pages/members.php">
                <i class="fas fa-user"></i>
                Members
            </a>
        </li>

        <li>
            <a href="../Pages/products.php">
                <i class="fas fa-box"></i>
                Products
            </a>
        </li>

        <li>
            <a href="../Pages/sales.php">
                <i class="fas fa-cart-shopping"></i>
                Sales
            </a>
        </li>

        <li>
            <a href="../Pages/reports.php">
                <i class="fas fa-chart-column"></i>
                Reports
            </a>
        </li>
		
       
    </ul>

    <div class="menu-title">
        System
    </div>

    <ul>

        <li>
            <a href="../Pages/users.php">
                <i class="fas fa-user-gear"></i>
                Users
            </a>
        </li>

        <li>
            <a href="../logout.php">
                <i class="fas fa-right-from-bracket"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<!-- TOP BAR -->

<div class="topbar">

    <div class="user-box">

        <i class="fas fa-circle-user"></i>

        <?php echo $_SESSION['full_name']; ?>

    </div>

</div>

<!-- PAGE CONTENT START -->

<div class="main-content">