<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    echo "Login first!";
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT user_message, bot_reply, created_at 
        FROM chat_history 
        WHERE user_id = ?
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h3>Chat History</h3>";
$current_date = '';
while($row = $result->fetch_assoc()){
    $date = date('Y-m-d', strtotime($row['created_at']));
    if($date != $current_date){
        echo "<h4>Date: $date</h4>";
        $current_date = $date;
    }
    echo "<b>You:</b> ".$row['user_message']."<br>";
    echo "<b>Bot:</b> ".$row['bot_reply']."<br><hr>";
}
?>
