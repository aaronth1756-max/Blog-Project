<?php
include 'db.php';
include 'auth.php';
$page=isset($_GET['page']) ? $_GET['page'] : 1;
$sql="
select count(*) as total from posts; 
";
$result=$conn->query($sql);
$countrow=$result->fetch_assoc();
$totalposts=$countrow['total'];
$limit=5;
$totalpages=ceil($totalposts/$limit);
$offset=($page-1)*$limit;
$stmt=$conn->prepare("select * from posts order by created_at desc limit ? offset ?");
$stmt->bind_param("ii",$limit,$offset);
$stmt->execute();
$result=$stmt->get_result();
$posts=[];
while($row=$result->fetch_assoc()){
    $posts[]=$row;
}
echo json_encode([
    "posts"=>$posts,
    "totalpages"=>$totalpages
]);
?>