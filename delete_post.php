<?php
include 'db.php';
include 'auth.php';
$id=htmlspecialchars($_POST['id']);
if(!is_numeric($id)){
    echo json_encode([
        "success"=>false,
        "message"=>"Error in deleting Post"
    ]);
    exit();
}
if($_SESSION['role']!="admin"){
    echo json_encode([
        "success"=>false,
        "message"=>"Access denied"
    ]);
    exit();
}
$stmt=$conn->prepare("delete from posts where id=?");
$stmt->bind_param("i",$id);
$result=$stmt->execute();
if($result===TRUE){
    echo json_encode([
        "success"=>true
    ]);
}
else{
    echo json_encode([
        "success"=>false,
        "message"=>"Error in deleting Post"
    ]);
}
?>