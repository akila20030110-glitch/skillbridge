<?php require 'config.php';
$err='';
if(isset($_POST['logout'])){ session_destroy(); go('auth.php'); }
if(isset($_POST['register'])){
  [$n,$m,$p,$d]=[trim($_POST['name']),trim($_POST['email']),$_POST['pass'],trim($_POST['district'])];
  if(!$n || !$d || !filter_var($m,FILTER_VALIDATE_EMAIL) || strlen($p)<8) $err='Fill every field and use a password of 8+ characters.';
  elseif(q('SELECT 1 FROM users WHERE email=?',[$m])->fetch()) $err='That email already has an account.';
  else { q('INSERT INTO users(name,email,pass,district) VALUES(?,?,?,?)',[$n,$m,password_hash($p,PASSWORD_DEFAULT),$d]);
    session_regenerate_id(true); $_SESSION['uid']=$db->lastInsertId(); go('profile.php'); }
}
if(isset($_POST['login'])){
  $u=q('SELECT * FROM users WHERE email=? AND blocked=0',[trim($_POST['email'])])->fetch();
  if($u && password_verify($_POST['pass'],$u['pass'])){ session_regenerate_id(true); $_SESSION['uid']=$u['id']; go('index.php'); }
  $err='Wrong email or password.';
}
top('Welcome');
$art=is_file('images/hero.jpg') ? '<div class="art"><img src="images/hero.jpg" alt="People learning together"></div>' : '<div class="art" aria-hidden="true"><svg viewBox="0 0 320 240"><circle class="orbit" cx="160" cy="120" r="100" fill="none" stroke="#fff4" stroke-width="2" stroke-dasharray="6 10"/><g class="float"><circle cx="80" cy="90" r="34" fill="#ffc43d"/><path d="M36 190c0-60 88-60 88 0z" fill="#ffc43d"/></g><g class="float late"><circle cx="240" cy="90" r="34" fill="#ff7a9c"/><path d="M196 190c0-60 88-60 88 0z" fill="#ff7a9c"/></g><g class="float mid" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"><path d="M132 105h56l-14-14M188 135h-56l14 14"/></g></svg></div>';
echo '<section class="hero split"><div><h2>Teach what you know. Learn what you love.</h2><p>Free skill exchange with people near you.</p><div class="swap"><span>Graphic design</span><b>&#8644;</b><span>English</span></div></div>'.$art.'</section>';
echo '<div class="grid steps"><div class="item"><h2 class="h5">1. Add your skills</h2>Say what you can teach and want to learn.</div><div class="item"><h2 class="h5">2. Find a match</h2>Meet people in your district.</div><div class="item"><h2 class="h5">3. Swap and learn</h2>Plan a session, then rate it.</div></div>';
if($err) echo "<div class='alert alert-danger'>".e($err)."</div>";
$forms=['login'=>['Log in',['email'=>'email','pass'=>'password']],
 'register'=>['Create account',['name'=>'text','email'=>'email','pass'=>'password','district'=>'text']]];
echo '<div class="grid">';
foreach($forms as $key=>[$label,$fields]){ echo "<form method='post' class='item'>".t()."<h2 class='h5'>$label</h2>";
  foreach($fields as $f=>$type) echo "<input class='form-control mb-2' name='$f' type='$type' placeholder='".($f=='pass'?'Password':ucfirst($f))."' required>";
  echo "<button class='btn btn-primary' name='$key'>$label</button></form>"; }
echo '</div>';
