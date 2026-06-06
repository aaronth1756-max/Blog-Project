<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>View Post</title>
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
    <div id="postcontain"></div>
</div>
<script> const userrole="<?php echo htmlspecialchars($_SESSION['role']); ?>";
</script>
<script src="post.js"></script>
</body>
</html>