<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Create Post</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="backbtn">
    <button id="rebtn" onclick="window.location.href='index.php'">
        ← Back To Homepage
</button></div>
    <div class="container">
        <h1>Create Blog Post</h1>
        <div class="createpostinput">
        <div class="formcontainer">
            <input type="text "id="title" placeholder="Enter Post Title">
            <textarea id="summary" placeholder="Enter Post Summary"></textarea>
            <textarea id="content" placeholder="Enter Post Content"></textarea>
            <button id="publishbtn">Publish Post</button>
</div>
</div>
</div>
<script src="create.js"></script>
</body>
</html>