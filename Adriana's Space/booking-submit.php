<?php
require_once __DIR__ . '/database.php';
if (empty($_SESSION['user_id'])) { header('Location: login.html'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: support.html'); exit; }
$userId=(int)$_SESSION['user_id'];
$counsellor=trim($_POST['counsellor_name']??''); $date=trim($_POST['session_date']??''); $time=trim($_POST['session_time']??''); $mode=trim($_POST['session_mode']??''); $reason=trim($_POST['reason']??'');
$allowed=['Elena Ruiz','Jordan Lee','Maya Patel']; $modes=['In person','Video call'];
$dt=DateTime::createFromFormat('Y-m-d',$date); $validDate=$dt && $dt->format('Y-m-d')===$date && $date>=date('Y-m-d');
if(!in_array($counsellor,$allowed,true)||!$validDate||!preg_match('/^(09|10|11|14|15|16):00$/',$time)||!in_array($mode,$modes,true)||strlen($reason)>1000){ header('Location: booking.html?error=1'); exit; }
$stmt=$conn->prepare('INSERT INTO counselling_bookings (user_id,counsellor_name,session_date,session_time,session_mode,reason,status) VALUES (?,?,?,?,?,?,\'Pending\')');
$stmt->bind_param('isssss',$userId,$counsellor,$date,$time,$mode,$reason);
if($stmt->execute()){header('Location: my-bookings.php?success=1');}else{http_response_code(500);echo 'Unable to save booking. Please check the database table counselling_bookings.';}
$stmt->close();
