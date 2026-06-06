<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Blog App</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">
<div class="userpanel">
    <div class="usericon">
        <?php echo strtoupper(substr(htmlspecialchars($_SESSION['username']),0,1));?>
</div>
<p class="username">
    <?php echo htmlspecialchars($_SESSION['username']);?>
</p>
<p class="username">
    <?php echo ucfirst(htmlspecialchars($_SESSION['role']));?>
</p>
<a href="logout.php">
    <button class="logoutbtn">Logout</button>
</a>
</div>
</div>
<div class="container">
<h1>Blog Platform</h1>
<div class="searchcontain">
    <input type="text" id="searchinput" placeholder="Search Posts....">
    <button id="searchbtn">Search</button>
</div>
<a href="create_posts.php">
    <button id="createbtnpost">Create Post</button>
</a>
<br>
<br>
<div id="postcontainer"></div>
<div id="pages"></div>
</div>
<script src="script.js"></script>
</body>
</html>