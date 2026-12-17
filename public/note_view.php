<?php
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/layout.php';
requireLogin();

$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT n.*,s.name AS subject_name,u.name AS author_name FROM notes n LEFT JOIN subjects s ON s.id=n.subject_id JOIN users u ON u.id=n.author_id WHERE n.id=?");
$stmt->execute([$id]);
$note=$stmt->fetch();
if(!$note){http_response_code(404);exit('Note not found.');}

$me=user();
$canEdit=isAdmin()||(int)$note['author_id']===(int)$me['id'];
if(!$canEdit&&($note['visibility']!=='published'||$note['status']!=='published')){http_response_code(403);exit('You do not have permission to read this note.');}
$view=$pdo->prepare("INSERT INTO note_views(user_id,note_id) VALUES(?,?)");
$view->execute([$me['id'],$id]);
$isFavorite=false;
if($me['role']==='student'){
 $favorite=$pdo->prepare("SELECT 1 FROM favorites WHERE user_id=? AND note_id=?");
 $favorite->execute([$me['id'],$id]);
 $isFavorite=(bool)$favorite->fetchColumn();
}

pageStart($note['title']);?>
<article class="form-card note-reader">
<div class="note-top"><span class="tag"><?=e($note['subject_name']??'General')?></span><span class="visibility"><?=e(ucfirst($note['visibility']))?></span></div>
<h2><?=e($note['title'])?></h2>
<div class="note-meta"><span><?=e($note['author_name'])?></span><span><?=date('M j, Y',strtotime($note['updated_at']))?></span></div>
<div class="note-content"><?=nl2br(e($note['content']))?></div>
<div class="form-actions"><a class="btn secondary" href="notes.php">Back to notes</a><?php if($me['role']==='student'):?><form method="post" action="favorite_toggle.php"><?php csrfField();?><input type="hidden" name="note_id" value="<?=$note['id']?>"><input type="hidden" name="action" value="<?=$isFavorite?'remove':'add'?>"><button class="btn secondary"><?=$isFavorite?'Remove favorite':'Add to favorites'?></button></form><?php endif;?><?php if($canEdit):?><a class="btn primary" href="note_form.php?id=<?=$note['id']?>">Edit note</a><?php endif;?></div>
</article>
<?php pageEnd();?>
