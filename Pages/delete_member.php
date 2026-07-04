<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

$id = $_GET['id'];

$query = "DELETE FROM members
          WHERE member_id='$id'";

mysqli_query($conn,$query);

header("Location: members.php");
exit();

?>