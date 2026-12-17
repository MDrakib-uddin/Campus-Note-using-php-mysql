<?php
require_once __DIR__.'/../app/bootstrap.php';
requireRole(['student']);
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('notes.php');
verifyCsrf();

$id=(int)($_POST['note_id']??0);
$action=$_POST['action']??'';
$stmt=$pdo->prepare("SELECT id FROM notes WHERE id=? AND visibility='published' AND status='published' AND deleted_at IS NULL");
$stmt->execute([$id]);
if(!$stmt->fetch()){http_response_code(404);exit('Published note not found.');}

if($action==='add'){
 $stmt=$pdo->prepare("INSERT IGNORE INTO favorites(user_id,note_id) VALUES(?,?)");
 $stmt->execute([user()['id'],$id]);
 flash('success','Note added to favorites.');
}elseif($action==='remove'){
 $stmt=$pdo->prepare("DELETE FROM favorites WHERE user_id=? AND note_id=?");
 $stmt->execute([user()['id'],$id]);
 flash('success','Note removed from favorites.');
}else{
 http_response_code(400);
 exit('Invalid favorite action.');
}

redirect('note_view.php?id='.$id);
