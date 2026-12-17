<?php
require_once __DIR__.'/../app/bootstrap.php';require_once __DIR__.'/../app/layout.php';requireLogin();
$me=user();$id=(int)($_GET['id']??0);$note=null;$error='';
if($id){$s=$pdo->prepare("SELECT * FROM notes WHERE id=?");$s->execute([$id]);$note=$s->fetch();if(!$note) {http_response_code(404);exit('Note not found.');}if(!isAdmin() && (int)$note['author_id']!== (int)$me['id']){http_response_code(403);exit('You can only edit your own notes.');}}
$subjects=$pdo->query("SELECT id,name,code FROM subjects ORDER BY name")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verifyCsrf();$title=trim($_POST['title']??'');$content=trim($_POST['content']??'');$sid=(int)($_POST['subject_id']??0);$visibility=$_POST['visibility']??'published';
 if(!in_array($visibility,['published','private','draft'],true))$visibility='draft';
 if($title===''||$content==='')$error='Title and note content are required.';
 else {
  $academic=['department_id'=>null,'program_id'=>null,'semester_id'=>null,'academic_session_id'=>null];
  if($sid){
   $subject=$pdo->prepare("SELECT s.department_id,s.program_id,s.semester_id,se.academic_session_id FROM subjects s LEFT JOIN semesters se ON se.id=s.semester_id WHERE s.id=? AND s.is_active=1");
   $subject->execute([$sid]);$academic=$subject->fetch()?:[];
   if(!$academic)$error='Select a valid subject.';
  }
  if(!$error){
   $status=$visibility==='published'?'published':'draft';
   if($id){$sql="UPDATE notes SET title=?,content=?,subject_id=?,department_id=?,program_id=?,semester_id=?,academic_session_id=?,visibility=?,status=?,updated_at=CURRENT_TIMESTAMP WHERE id=?";$p=[$title,$content,$sid?:null,$academic['department_id']??null,$academic['program_id']??null,$academic['semester_id']??null,$academic['academic_session_id']??null,$visibility,$status,$id];}
   else{$sql="INSERT INTO notes(title,content,subject_id,department_id,program_id,semester_id,academic_session_id,author_id,visibility,status) VALUES(?,?,?,?,?,?,?,?,?,?)";$p=[$title,$content,$sid?:null,$academic['department_id']??null,$academic['program_id']??null,$academic['semester_id']??null,$academic['academic_session_id']??null,$me['id'],$visibility,$status];}
   $st=$pdo->prepare($sql);$st->execute($p);flash('success',$id?'Note updated successfully.':'Note created successfully.');redirect('notes.php');
  }
 }
}
pageStart($id?'Edit note':'Create a note');?>
<div class="form-card"><div class="form-intro"><span class="eyebrow">YOUR KNOWLEDGE, ORGANIZED</span><h2><?=$id?'Refine your note':'Start a new note'?></h2><p class="muted">Add a clear title and capture what matters.</p></div>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><?php csrfField();?><label>Note title</label><input name="title" maxlength="200" value="<?=e($note['title']??($_POST['title']??''))?>" placeholder="e.g. Introduction to Database Systems" required>
<label>Subject</label><select name="subject_id"><option value="0">General / no subject</option><?php foreach($subjects as $s):?><option value="<?=$s['id']?>" <?=((int)($note['subject_id']??0)===(int)$s['id'])?'selected':''?>><?=e($s['code'].' — '.$s['name'])?></option><?php endforeach;?></select>
<label>Note content</label><textarea name="content" rows="14" placeholder="Write your notes here…" required><?=e($note['content']??($_POST['content']??''))?></textarea>
<label>Visibility</label><select name="visibility"><?php foreach(['published'=>'Published — visible to campus','private'=>'Private — only you and admins','draft'=>'Draft — not published'] as $v=>$label):?><option value="<?=$v?>" <?=($note['visibility']??'published')===$v?'selected':''?>><?=$label?></option><?php endforeach;?></select>
<div class="form-actions"><a class="btn secondary" href="notes.php">Cancel</a><?php if($id):?><button class="btn danger" type="submit" formaction="note_delete.php?id=<?=$id?>" formmethod="post" onclick="return confirm('Delete this note?')">Delete</button><?php endif;?><button class="btn primary"><?= $id?'Save changes':'Create note'?></button></div></form></div>
<?php pageEnd();?>
