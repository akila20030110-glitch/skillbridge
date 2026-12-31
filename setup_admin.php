<?php require 'config.php';
if(!in_array($_SERVER['REMOTE_ADDR'],['127.0.0.1','::1'])) exit('Open this page on the server computer.');
if(q('SELECT 1 FROM users WHERE is_admin=1')->fetch()) exit('An admin account already exists. <a href="auth.php">Log in</a>');
$err='';
if($_POST){ $m=trim($_POST['email']); $p=$_POST['pass'];
  if(!filter_var($m,FILTER_VALIDATE_EMAIL) || strlen($p)<8) $err='Use a valid email and a password of 8+ characters.';
  elseif(q('SELECT 1 FROM users WHERE email=?',[$m])->fetch()) $err='Use an email that is not registered yet.';
  else { q("INSERT INTO users(name,email,pass,district,is_admin) VALUES('Admin',?,?,'-',1)",[$m,password_hash($p,PASSWORD_DEFAULT)]); go('auth.php'); }
}
top('Create admin account'); if($err) echo "<div class='alert alert-danger'>".e($err)."</div>"; ?>
<form method="post" class="item"><?=t()?><input class="form-control mb-2" type="email" name="email" placeholder="Admin email" required>
<input class="form-control mb-2" type="password" name="pass" placeholder="Password" required><button class="btn btn-primary">Create admin</button></form>
