<?php

session_start();
include("Config/db.php");

$message = "";

if(isset($_POST['login']))
{
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        header("Location: Pages/dashboard.php");
        exit();
    }
    else
    {
        $message = "Invalid username or password";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login - Chama System</title>

<style>

*
{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body
{
    font-family: Arial, sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    background:
    linear-gradient(
    135deg,
    #0d6efd,
    #4e73df,
    #6f42c1
    );
}

.login-container
{
    width: 450px;
    background: white;
    padding: 40px;
    border-radius: 15px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.2);
}

.system-title
{
    text-align: center;
    margin-bottom: 30px;
}

.system-title h1
{
    color: #0d6efd;
    font-size: 22px;
    margin-bottom: 10px;
}

.system-title p
{
    color: #666;
}

.error-message
{
    background: #f8d7da;
    color: #842029;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.form-group
{
    margin-bottom: 20px;
}

.form-group label
{
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.form-group input
{
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.form-group input:focus
{
    outline: none;
    border-color: #0d6efd;
}

.password-container
{
    position: relative;
}

.password-container input
{
    padding-right: 50px;
}

.show-password
{
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: none;
    cursor: pointer;
    font-size: 18px;
}

.login-btn
{
    width: 100%;
    padding: 13px;

    border: none;
    border-radius: 8px;

    background: #0d6efd;
    color: white;

    font-size: 16px;
    font-weight: bold;

    cursor: pointer;
}

.login-btn:hover
{
    background: #0b5ed7;
}

.footer-text
{
    text-align: center;
    margin-top: 20px;
    color: #666;
}

</style>

</head>

<body>

<div class="login-container">

    <div class="system-title">

        <h1>
            VERIFUND
        </h1>

        <p>Login in to continue</p>

    </div>

    <?php if($message != "") { ?>

        <div class="error-message">
            <?php echo $message; ?>
        </div>

    <?php } ?>

    <form method="POST">

        <div class="form-group">

            <label>Username</label>

            <input
                type="text"
                name="username"
                required>

        </div>

        <div class="form-group">

            <label>Password</label>

            <div class="password-container">

                <input
                    type="password"
                    id="password"
                    name="password"
                    required>

                <button
                    type="button"
                    class="show-password"
                    onclick="togglePassword()">

                    👁

                </button>

            </div>

        </div>

        <button
            type="submit"
            name="login"
            class="login-btn">

            Login

        </button>

    </form>

    <div class="footer-text">
        WELCOME :)
    </div>

</div>

<script>

function togglePassword()
{
    var password =
    document.getElementById("password");

    if(password.type === "password")
    {
        password.type = "text";
    }
    else
    {
        password.type = "password";
    }
}

</script>

</body>
</html>