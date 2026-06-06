<?php
$message="";
if(isset($_GET['message'])){
    $message=$_GET['message'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register User</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="smallcontainer">
<form action="register_user.php" method="POST">
<h1>Register User</h1>
<div id="messagebox">
<?php
if($message=="regfailed"){
    echo "<div class='message'>
    <p>Registeration failed.Please try again.</p></div>";
}
elseif($message=="fill"){
    echo "<div class='message'>
    <p>Please fill all fields</p></div>";
}
elseif($message=="userexists"){
    echo "<div class='message'>
    <p>User already exists.Login instead.</p></div>";
}
elseif($message=="shortpass"){
    echo "<div class='message'>
    <p>Password must not be less than 8 characters</p></div>";
}
elseif($message=="nosmalletter"){
    echo "<div class='message'>
    <p>Password must contain atleast one lowercase letter</p></div>";
}
elseif($message=="nobigetter"){
    echo "<div class='message'>
    <p>Password must contain atleast one uppercase letter</p></div>";
}
elseif($message=="nonumber"){
    echo "<div class='message'>
    <p>Password must contain atleast one number</p></div>";
}
elseif($message=="nospecial"){
    echo "<div class='message'>
    <p>Password must contain atleast one special character @$./!#%^&*</p></div>";
}
elseif($message=="shortuser"){
    echo "<div class='message'>
    <p>Username too short</p></div>";
}
elseif($message=="longuser"){
    echo "<div class='message'>
    <p>Username too long</p></div>";
}
elseif($message=="invaliduser"){
    echo "<div class='message'>
    <p>Username must only contain alphabets,numbers or _</p></div>";
}
?>
</div>
<label>Enter Username</label>
<br>
<input id="username" name="username" type="text">
<br>
<br>
<label>Enter password</label><br>
<input id ="password" type="password" name="password"><br>
<div id="passwordins">
    <p id="small">❌Atleast 8 characters</p>
    <p id="lowercase">❌Atleast one lowercase character</p>
    <p id="uppercase">❌Atleast one uppercase character</p>
    <p id="special">❌Atleast one special character @$./!#%^&*</p>
    <p id="number">❌Atleast one number</p>
</div>
<br><br>
<button id="registerbtn" type="submit" disabled>Register</button>
<a href="login.php">
    <p class="connect">Already have an account?Login</p>
</a>
</form>
</div>
<script src="register.js"></script>
</body>
</html>
