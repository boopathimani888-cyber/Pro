<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(['status'=>'error','reply'=>'User not logged in']); exit;
}

$user_id = $_SESSION['user_id'];
$user_message = trim($_POST['message']);
$bot_reply = "Please consult a doctor for proper advice.";

$sql = "SELECT s.id, s.symptom_name,
        e.medicine_name AS english_medicine, e.dosage AS english_dosage, e.advice AS english_advice,
        si.medicine_name AS siddha_medicine, si.preparation AS siddha_preparation, si.advice AS siddha_advice
        FROM symptoms s
        LEFT JOIN english_medicine e ON s.id=e.symptom_id
        LEFT JOIN siddha_medicine si ON s.id=si.symptom_id
        WHERE s.symptom_name LIKE ?";

$stmt = $conn->prepare($sql);
$search_param="%$user_message%";
$stmt->bind_param("s",$search_param);
$stmt->execute();
$result=$stmt->get_result();

if($result->num_rows>0){
    $row=$result->fetch_assoc();
    $bot_reply="Symptom: ".$row['symptom_name']."\n\n";
    if(!empty($row['english_medicine'])){
        $bot_reply.="English Medicine:\n".$row['english_medicine']." - ".$row['english_dosage']."\nAdvice: ".$row['english_advice']."\n\n";
    }
    if(!empty($row['siddha_medicine'])){
        $bot_reply.="Siddha Medicine:\n".$row['siddha_medicine']." - ".$row['siddha_preparation']."\nAdvice: ".$row['siddha_advice']."\n";
    }
}

$insert=$conn->prepare("INSERT INTO chat_history(user_id,user_message,bot_reply) VALUES(?,?,?)");
$insert->bind_param("iss",$user_id,$user_message,$bot_reply);
$insert->execute();

echo json_encode(['status'=>'success','reply'=>$bot_reply]);
?>
