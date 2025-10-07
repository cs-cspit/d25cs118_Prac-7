<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}

$message = "";

// Handle login (accept ANY username/password)
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username != "" && $password != "") {
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit();
    } else {
        $message = "❌ Please enter username and password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body{font-family: Arial, sans-serif; background:#eef2f7; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
.container{background:#fff; padding:30px; border-radius:15px; box-shadow:0 6px 20px rgba(0,0,0,0.2); width:350px;}
h2{text-align:center; margin-bottom:20px; color:#0077cc;}
input[type=text], input[type=password]{width:100%; padding:12px; margin-bottom:12px; border-radius:8px; border:1px solid #ccc; font-size:15px;}
button{width:100%; padding:14px; background:#0077cc; color:#fff; border:none; border-radius:8px; font-weight:bold; font-size:16px; cursor:pointer; transition:0.3s;}
button:hover{background:#005fa3; transform:scale(1.03);}
.message{color:red; text-align:center; margin-bottom:10px; font-size:14px;}
</style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php if ($message!="") echo "<div class='message'>$message</div>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
