<?php
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/layout.php';
requireRole(['student']);

$stmt=$pdo->prepare("SELECT n.id,n.title,n.content,n.visibility,n.updated_at,s.name AS subject_name,u.name AS author_name FROM favorites f JOIN notes n ON n.id=f.note_id LEFT JOIN subjects s ON s.id=n.subject_id JOIN users u ON u.id=n.author_id WHERE f.user_id=? AND n.visibility='published' AND n.status='published' AND n.deleted_at IS NULL ORDER BY f.created_at DESC");
$stmt->execute([user()['id']]);
$notes=$stmt->fetchAll();

pageStart('My favorites');?>
<?php if(!$notes):?><div class="empty-state"><h3>No favorite notes yet</h3><p>Open a published note and save it here for quick access.</p><a class="btn primary" href="notes.php">Browse notes</a></div><?php else:?><div class="notes-grid"><?php foreach($notes as $n):?><a class="note-card" href="note_view.php?id=<?=$n['id']?>"><div class="note-top"><span class="tag"><?=e($n['subject_name']??'General')?></span><span class="visibility">Favorite</span></div><h3><?=e($n['title'])?></h3><p><?=e(excerpt($n['content'],150))?></p><div class="note-meta"><span><?=e($n['author_name'])?></span><span><?=date('M j, Y',strtotime($n['updated_at']))?></span></div></a><?php endforeach;?></div><?php endif;?>
<?php pageEnd();?>
