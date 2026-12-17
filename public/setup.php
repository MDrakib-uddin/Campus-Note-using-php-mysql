<?php
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/layout.php';
$count = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
if ($count > 0) { http_response_code(403); exit('An administrator already exists. Delete setup.php and sign in.'); }
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verifyCsrf();
 $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<10) $error='Enter a name, valid email and password with at least 10 characters.';
 else {
  $stmt=$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
  try {$stmt->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]); flash('success','Administrator created. Please sign in.'); redirect('login.php');}
  catch(Throwable $e){$error='Could not create administrator. Check that the email is unique.';}
 }
}
pageStart('Create administrator');
?>
<div class="auth-card"><div class="brand auth-brand"><span class="brand-mark">C</span><span>Campus<span class="brand-light">Note</span></span></div><span class="eyebrow">FIRST-TIME SETUP</span><h2>Create your administrator</h2><p class="muted">Set up the account that manages your campus workspace.</p>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><?php csrfField();?><label>Full name</label><input name="name" required><label>Email address</label><input type="email" name="email" required><label>Password <small>(minimum 10 characters)</small></label><input type="password" name="password" minlength="10" required><button class="btn primary full">Create administrator</button></form></div>
<?php pageEnd(); ?>
