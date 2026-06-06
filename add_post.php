<?php
include 'db.php';
include 'auth.php';
$title=trim(htmlspecialchars($_POST["title"]));
$summary=trim(htmlspecialchars($_POST["summary"]));
$content=trim(htmlspecialchars($_POST["content"]));
if(empty($title)===TRUE||empty($summary)===TRUE||empty($content)===TRUE){
    echo json_encode([
        "success"=>false,
        "message"=>"All fields must be filled"
    ]);
    exit();
}
if(strlen($title)>255){
    echo json_encode([
        "success"=>false,
        "message"=>"Too long title.Make title smaller"
    ]);
    exit();
}
if(strlen($summary)>500){
    echo json_encode([
        "success"=>false,
        "message"=>"Too long summary.Make summary smaller"
    ]);
    exit();
}
if(strlen($content)>5000){
    echo json_encode([
        "success"=>false,
        "message"=>"Too long content.Make content smaller"
    ]);
    exit();
}
$stmt=$conn->prepare("insert into posts(title,summary,content)values(?,?,?)");
$stmt->bind_param("sss",$title,$summary,$content);
$result=$stmt->execute();

if($result===TRUE){
    echo json_encode([
        "success"=>true
    ]);
}
else{
    echo json_encode([
        "success"=>false,
        "message"=>"Error in creating post Please try again"
    ]);
    exit();
}
?>