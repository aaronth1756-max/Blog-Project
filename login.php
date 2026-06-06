<?php
$message="";
if(isset($_GET['message'])){
    $message=$_GET['message'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login User</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="smallcontainer">
<form action="login_user.php" method="POST">
<h1>Login User</h1>
<div id="messagebox">
<?php
if($message=="fill"){
    echo "<div class='message'>
    <p>Kindly enter both username and password</p></div>";
}
elseif($message=="registered"){
    echo "<div class='message'>
    <p>Account created successfully.Please Login.</p></div>";
}
elseif($message=="nouser"){
    echo "<div class='message'>
    <p>No User found.Please register</p></div>";
}
elseif($message=="wrongpass"){
    echo "<div class='message'>
    <p>Wrong Password.Please try again.</p></div>";
}
?>
</div>
<label>Enter Username</label>
<br>
<input id="username" name="username" type="text">
<br>
<br>
<label>Enter password</label><br>
<input id="password" type="password" name="password">
<br><br>
<button type="submit">Login</button>
<a href="register.php">
    <p class="connect">New User?Register here</p>
</a>
</form>
<script src="login.js"></script>
</div>
</body>
</html>
