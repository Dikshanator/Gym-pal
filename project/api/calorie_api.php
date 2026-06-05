<?php
// Simple API for calorie tracker
require_once __DIR__ . '/../db.php';
session_start();

// require logged-in user
$user_id = null;
if (!empty($_SESSION['user_id'])) $user_id = $_SESSION['user_id'];
elseif (!empty($_SESSION['username'])){
    $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    if ($stmt){ $stmt->bind_param('s', $_SESSION['username']); $stmt->execute(); $res=$stmt->get_result(); if ($res && $res->num_rows===1){ $row=$res->fetch_assoc(); $user_id=$row['id']; } $stmt->close(); }
}

if (!$user_id){ echo json_encode(['success'=>false,'message'=>'Not authenticated']); exit(); }

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'summary';
header('Content-Type: application/json');

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST'){
    $food = trim($_POST['food_name'] ?? '');
    $cal = intval($_POST['calories'] ?? 0);
    $date = $_POST['entry_date'] ?? date('Y-m-d');
    if ($food === '' || $cal <= 0) { echo json_encode(['success'=>false,'message'=>'Invalid input']); exit(); }
    $stmt = $conn->prepare('INSERT INTO calorie_entries (user_id, food_name, calories, entry_date) VALUES (?,?,?,?)');
    $stmt->bind_param('isis', $user_id, $food, $cal, $date);
    $ok = $stmt->execute();
    if ($ok) echo json_encode(['success'=>true]); else echo json_encode(['success'=>false,'message'=>'DB insert failed']);
    $stmt->close(); exit();
}

if ($action === 'today'){
    $date = date('Y-m-d');
    $stmt = $conn->prepare('SELECT id, food_name, calories FROM calorie_entries WHERE user_id=? AND entry_date=? ORDER BY id DESC');
    $stmt->bind_param('is', $user_id, $date);
    $stmt->execute();
    $res = $stmt->get_result();
    $items=[]; $total=0; $count=0;
    while($r=$res->fetch_assoc()){ $items[]=$r; $total += intval($r['calories']); $count++; }
    echo json_encode(['success'=>true,'data'=>$items,'total'=>$total,'count'=>$count]); exit();
}

if ($action === 'delete' && $_SERVER['REQUEST_METHOD']==='POST'){
    $id = intval($_POST['id'] ?? 0);
    if (!$id) { echo json_encode(['success'=>false]); exit(); }
    $stmt = $conn->prepare('DELETE FROM calorie_entries WHERE id=? AND user_id=?');
    $stmt->bind_param('ii', $id, $user_id);
    $stmt->execute();
    echo json_encode(['success'=>true]); exit();
}

if ($action === 'clear_today' && $_SERVER['REQUEST_METHOD']==='POST'){
    $date = $_POST['date'] ?? date('Y-m-d');
    $stmt = $conn->prepare('DELETE FROM calorie_entries WHERE user_id=? AND entry_date=?');
    $stmt->bind_param('is', $user_id, $date);
    $stmt->execute();
    echo json_encode(['success'=>true]); exit();
}

// default: summary for last 7 days
$labels=[]; $totals=[];
for($i=6;$i>=0;$i--){ $d = date('Y-m-d', strtotime("-{$i} days")); $labels[] = $d; $totals[$d]=0; }

$stmt = $conn->prepare('SELECT entry_date, SUM(calories) AS total FROM calorie_entries WHERE user_id=? AND entry_date >= ? GROUP BY entry_date');
$start = date('Y-m-d', strtotime('-6 days'));
$stmt->bind_param('is', $user_id, $start);
$stmt->execute();
$res = $stmt->get_result();
while($r=$res->fetch_assoc()){ $totals[$r['entry_date']] = intval($r['total']); }

$data = array_values($totals);
echo json_encode(['success'=>true,'labels'=>$labels,'totals'=>$data]);
exit();
