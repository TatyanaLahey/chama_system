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

    $query = "SELECT * FROM members
              WHERE member_number LIKE '%$search%'
              OR full_name LIKE '%$search%'
              ORDER BY member_id ASC";
}
else
{
    $query = "SELECT * FROM members
              ORDER BY member_id ASC";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>

<title>Members</title>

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

</style>

</head>

<body>

<?php include("../Includes/header.php"); ?>

<div class="container">

<h2>Member Management</h2>

<form method="GET" class="search-box">

    <input
        type="text"
        name="search"
        placeholder="Search member number or name">

    <button
        type="submit"
        class="search-btn">

        Search
        </button>
     <a href="products.php" class="clear-btn">
        Clear
</form>

<a href="add_member.php" class="add-btn">
    + Add New Member
</a>

<table>

<tr>
    <th>ID</th>
    <th>Member Number</th>
    <th>Full Name</th>
    <th>Phone</th>
    <th>Registration Date</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

    <td><?php echo $row['member_id']; ?></td>

    <td><?php echo $row['member_number']; ?></td>

    <td><?php echo $row['full_name']; ?></td>

    <td><?php echo $row['phone']; ?></td>

    <td><?php echo $row['registration_date']; ?></td>

    <td>

        <a
        href="edit_member.php?id=<?php echo $row['member_id']; ?>"
        class="edit-btn">

        Edit

        </a>

        <a
        href="delete_member.php?id=<?php echo $row['member_id']; ?>"
        class="delete-btn"
        onclick="return confirm('Are you sure you want to delete this member?');">

        Delete

        </a>

    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>