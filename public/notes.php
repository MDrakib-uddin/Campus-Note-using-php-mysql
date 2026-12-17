<?php
require_once __DIR__.'/../app/bootstrap.php';require_once __DIR__.'/../app/layout.php';requireLogin();
$term=trim($_GET['q']??'');$subject=(int)($_GET['subject']??0);$me=user();
$w=[];$p=[];
if(!isAdmin()){$w[]="((n.visibility='published' AND n.status='published') OR n.author_id=?)";$p[]=$me['id'];}
if($term!==''){$w[]="(n.title LIKE ? OR n.content LIKE ?)";$p[]='%'.$term.'%';$p[]='%'.$term.'%';}
if($subject){$w[]='n.subject_id=?';$p[]=$subject;}
$sql="SELECT n.*,s.name AS subject_name,u.name AS author_name FROM notes n LEFT JOIN subjects s ON s.id=n.subject_id JOIN users u ON u.id=n.author_id".($w?' WHERE '.implode(' AND ',$w):'')." ORDER BY n.updated_at DESC";
$q=$pdo->prepare($sql);$q->execute($p);$notes=$q->fetchAll();$subjects=$pdo->query("SELECT id,name FROM subjects ORDER BY name")->fetchAll();
pageStart('All notes');?>
<div class="toolbar"><form class="filter-form" method="get"><input name="q" value="<?=e($term)?>" placeholder="Search titles and content…"><select name="subject"><option value="0">All subjects</option><?php foreach($subjects as $s):?><option value="<?=$s['id']?>" <?=$subject===$s['id']?'selected':''?>><?=e($s['name'])?></option><?php endforeach;?></select><button class="btn secondary">Filter</button></form><a class="btn primary" href="note_form.php">＋ New note</a></div>
<?php if(!$notes):?><div class="empty-state"><h3>No notes found</h3><p>Try another search or create a new note.</p></div><?php else:?><div class="notes-grid"><?php foreach($notes as $n):?><a class="note-card" href="note_view.php?id=<?=$n['id']?>"><div class="note-top"><span class="tag"><?=e($n['subject_name']??'General')?></span><span class="visibility"><?=e(ucfirst($n['visibility']))?></span></div><h3><?=e($n['title'])?></h3><p><?=e(excerpt($n['content'],150))?></p><div class="note-meta"><span><?=e($n['author_name'])?></span><span><?=date('M j, Y',strtotime($n['updated_at']))?></span></div></a><?php endforeach;?></div><?php endif;?>
<?php pageEnd();?>
