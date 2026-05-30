<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    $title=$_POST["title"];
    $content=$_POST["content"];
    echo "<strong>Title:</strong>".$title."<br>";
    echo "<strong>Content:</strong>".$content."<br>";
}
?>
<h1>Create a post</h1>
<form method="post">
    <label>Title:</label><br>
    <input type="text" name="title">
    <br><br>
    <label>Content:</label>
    <textarea name="content"></textarea>
    <br><br>
    <button type="submit">Submit</button>
</form>