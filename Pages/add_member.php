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
    $member_number = $_POST['member_number'];
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $registration_date = $_POST['registration_date'];

    $query = "INSERT INTO members
              (member_number, full_name, phone, registration_date)
              VALUES
              ('$member_number','$full_name','$phone','$registration_date')";

    if(mysqli_query($conn,$query))
    {
        $message = "Member added successfully!";
    }
    else
    {
        $message = "Error adding member.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Member</title>
</head>
<body>

<?php include("../Includes/header.php"); ?>

<h2>Add Member</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Member Number</label><br>
    <input type="text" name="member_number" required><br><br>

    <label>Full Name</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Phone Number</label><br>
    <input type="text" name="phone" required><br><br>

    <label>Registration Date</label><br>
    <input type="date" name="registration_date" required><br><br>

    <button type="submit" name="save">
        Save Member
    </button>

</form>

</body>
</html>