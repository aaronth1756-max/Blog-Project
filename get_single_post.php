<?php
include 'db.php';
include 'auth.php';
$id=$_GET['id'];
if(!is_numeric($id)){
    exit();
}
$stmt=$conn->prepare("select * from posts where id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result=$stmt->get_result();
$post=$result->fetch_assoc();
echo json_encode($post);
?>