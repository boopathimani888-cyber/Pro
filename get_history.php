<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){ echo json_encode([]); exit; }
$user_id=$_SESSION['user_id'];

$sql="SELECT user_message, bot_reply, created_at FROM chat_history WHERE user_id=? ORDER BY created_at ASC";
$stmt=$conn->prepare($sql);
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result=$stmt->get_result();

$chats=[];
while($row=$result->fetch_assoc()){
    $chats[]= ['sender'=>'user','message'=>$row['user_message'],'created_at'=>$row['created_at']];
    $chats[]= ['sender'=>'bot','message'=>$row['bot_reply'],'created_at'=>$row['created_at']];
}
echo json_encode($chats);
?>
