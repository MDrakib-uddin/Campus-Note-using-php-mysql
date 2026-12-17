<?php
require_once __DIR__.'/../app/bootstrap.php';requireLogin();if($_SERVER['REQUEST_METHOD']!=='POST')redirect('notes.php');verifyCsrf();
$id=(int)($_GET['id']??0);$s=$pdo->prepare("SELECT author_id FROM notes WHERE id=?");$s->execute([$id]);$n=$s->fetch();
if($n && (isAdmin()||(int)$n['author_id']===(int)user()['id'])){$pdo->prepare("DELETE FROM notes WHERE id=?")->execute([$id]);flash('success','Note deleted.');}else flash('error','You cannot delete this note.');
redirect('notes.php');
