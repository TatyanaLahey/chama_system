<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../Config/db.php");

$id = $_GET['id'];

$query = "SELECT * FROM members WHERE member_id='$id'";
$result = mysqli_query($conn,$query);

$member = mysqli_fetch_assoc($result);

$message = "";

if(isset($_POST['update']))
{
    $member_number = $_POST['member_number'];
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $registration_date = $_POST['registration_date'];

    $update_query = "UPDATE members
                     SET member_number='$member_number',
                         full_name='$full_name',
                         phone='$phone',
                         registration_date='$registration_date'
                     WHERE member_id='$id'";

    if(mysqli_query($conn,$update_query))
    {
        header("Location: members.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
</head>
<body>

<?php include("../Includes/header.php"); ?>

<h2>Edit Member</h2>

<form method="POST">

    <label>Member Number</label><br>
    <input
        type="text"
        name="member_number"
        value="<?php echo $member['member_number']; ?>"
        required><br><br>

    <label>Full Name</label><br>
    <input
        type="text"
        name="full_name"
        value="<?php echo $member['full_name']; ?>"
        required><br><br>

    <label>Phone</label><br>
    <input
        type="text"
        name="phone"
        value="<?php echo $member['phone']; ?>"
        required><br><br>

    <label>Registration Date</label><br>
    <input
        type="date"
        name="registration_date"
        value="<?php echo $member['registration_date']; ?>"
        required><br><br>

    <button type="submit" name="update">
        Update Member
    </button>

</form>

</body>
</html>