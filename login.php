<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = md5($_POST['password']); // NORMAL MD5

    $sql = "SELECT * FROM admin_users 
            WHERE username='$username' 
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login details";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
}

.login-box{
    width:360px;
    margin:100px auto;
    padding:30px;
    background:#fff;
    border:1px solid #ddd;
    border-radius:6px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

/* LOGO */
.logo-box{
    text-align:center;
    margin-bottom:20px;
}
.logo-box img{
    max-width:220px;
}

/* TITLE */
.login-box h3{
    text-align:center;
    color:#111;
    margin-bottom:20px;
}

/* INPUTS */
.login-box input{
    width:92%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:4px;
    font-size:14px;
}

.login-box input:focus{
    outline:none;
    border-color:#E31E24;
}

/* BUTTON */
.login-box form button{
    padding:12px;
    width:100%;
    background:#E31E24;
    border:none;
    color:#fff;
    font-size:15px;
    font-weight:bold;
    border-radius:4px;
    cursor:pointer;
}

.login-box form button:hover{
    background:#c9181d;
}

/* ERROR */
.login-box form .error{
    color:#E31E24;
    background:#ffe5e6;
    padding:10px;
    border-radius:4px;
    margin-bottom:15px;
    text-align:center;
}
</style>
</head>

<body>

<div class="login-box">
    <div class="logo-box">
        <img src="https://www.gkmladders.com/assets/images/logo/gkm-ladder-quality.svg" alt="GKM Ladders">
    </div>

    <h3>Admin Login</h3>

    <?php if($error){ ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
