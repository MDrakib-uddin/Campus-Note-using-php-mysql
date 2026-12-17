<?php
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/layout.php';

if(user()) redirect('index.php');

$error='';
$departments=$pdo->query("SELECT id,name FROM departments WHERE is_active=1 ORDER BY name")->fetchAll();
$programs=$pdo->query("SELECT id,name FROM programs WHERE is_active=1 ORDER BY name")->fetchAll();
$semesters=$pdo->query("SELECT id,name FROM semesters WHERE is_active=1 ORDER BY semester_number")->fetchAll();

if($_SERVER['REQUEST_METHOD']==='POST'){
 verifyCsrf();
 $name=trim($_POST['name']??'');
 $email=trim($_POST['email']??'');
 $password=$_POST['password']??'';
 $departmentId=(int)($_POST['department_id']??0);
 $programId=(int)($_POST['program_id']??0);
 $semesterId=(int)($_POST['semester_id']??0);

 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10){
  $error='Enter your name, a valid email address, and a password with at least 10 characters.';
 }else{
  try{
   $stmt=$pdo->prepare("INSERT INTO users(name,email,password_hash,role,department_id,program_id,semester_id) VALUES(?,?,?,'student',?,?,?)");
   $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$departmentId?:null,$programId?:null,$semesterId?:null]);
   flash('success','Student account created. Please sign in.');
   redirect('login.php');
  }catch(PDOException $e){
   if($e->getCode()==='23000') $error='That email address is already registered.';
   else throw $e;
  }
 }
}

pageStart('Student registration');?>
<div class="auth-card"><div class="brand auth-brand"><span class="brand-mark">C</span><span>Campus<span class="brand-light">Note</span></span></div><span class="eyebrow">JOIN YOUR CAMPUS</span><h2>Create a student account</h2><p class="muted">Register to browse and read campus notes.</p>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><?php csrfField();?><label>Full name</label><input name="name" value="<?=e($_POST['name']??'')?>" autocomplete="name" required><label>Email address</label><input type="email" name="email" value="<?=e($_POST['email']??'')?>" autocomplete="email" required><label>Password <small>(minimum 10 characters)</small></label><input type="password" name="password" minlength="10" autocomplete="new-password" required>
<label>Department</label><select name="department_id"><option value="0">Not assigned</option><?php foreach($departments as $d):?><option value="<?=$d['id']?>" <?=((int)($_POST['department_id']??0)===(int)$d['id'])?'selected':''?>><?=e($d['name'])?></option><?php endforeach;?></select>
<label>Program</label><select name="program_id"><option value="0">Not assigned</option><?php foreach($programs as $p):?><option value="<?=$p['id']?>" <?=((int)($_POST['program_id']??0)===(int)$p['id'])?'selected':''?>><?=e($p['name'])?></option><?php endforeach;?></select>
<label>Semester</label><select name="semester_id"><option value="0">Not assigned</option><?php foreach($semesters as $s):?><option value="<?=$s['id']?>" <?=((int)($_POST['semester_id']??0)===(int)$s['id'])?'selected':''?>><?=e($s['name'])?></option><?php endforeach;?></select>
<button class="btn primary full">Create student account</button></form><p class="auth-foot">Already registered? <a href="login.php">Sign in</a></p></div>
<?php pageEnd();?>
