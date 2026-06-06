<?php
include 'auth.php';
include 'db.php';
$search=trim($_GET['search']);
if(empty($search)){
    exit();
}
$stmt=$conn->prepare("
select * from posts where title like ? or summary like ? or content like ? order by created_at desc;
");
$searchin="%".$search."%";
$stmt->bind_param("sss",$searchin,$searchin,$searchin);
$stmt->execute();
$result=$stmt->get_result();
$posts=[];
while($row=$result->fetch_assoc()){
    $posts[]=$row;
}
echo json_encode($posts);
?>