<?php
require_once __DIR__.'/../app/bootstrap.php'; require_once __DIR__.'/../app/layout.php';
if(user()) redirect('index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verifyCsrf(); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 $s=$pdo->prepare("SELECT id,name,email,password_hash,role,department_id FROM users WHERE email=? AND is_active=1"); $s->execute([$email]); $u=$s->fetch();
 if($u && password_verify($password,$u['password_hash'])){session_regenerate_id(true);unset($u['password_hash']);$_SESSION['user']=$u;redirect('index.php');}
 $error='Email or password is incorrect.';
}
pageStart('Welcome back');
?>
<div class="auth-card"><div class="brand auth-brand"><span class="brand-mark">C</span><span>Campus<span class="brand-light">Note</span></span></div><span class="eyebrow">YOUR CAMPUS KNOWLEDGE HUB</span><h2>Welcome back</h2><p class="muted">Sign in to continue to your notes.</p>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><?php csrfField();?><label>Email address</label><input type="email" name="email" placeholder="you@campus.edu" required autofocus><label>Password</label><input type="password" name="password" required><button class="btn primary full">Sign in <span>→</span></button></form><p class="auth-foot">New student? <a href="register.php">Create an account</a><br><br>New installation? <a href="setup.php">Create the first admin</a></p></div>
<?php pageEnd(); ?>
