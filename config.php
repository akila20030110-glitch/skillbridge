<?php
session_start();
date_default_timezone_set('Asia/Colombo');
$db = new PDO('mysql:host=localhost;dbname=skillbridge;charset=utf8mb4','root','',
  [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$_SESSION['t'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD']=='POST' && !hash_equals($_SESSION['t'], $_POST['t'] ?? '')) exit('Refresh the page and try again.');
function q($sql,$p=[]){ global $db; $s=$db->prepare($sql); $s->execute($p); return $s; }
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES); }
function t(){ return '<input type="hidden" name="t" value="'.$_SESSION['t'].'">'; }
function go($u){ header("Location: $u"); exit; }
$me = q('SELECT * FROM users WHERE id=? AND blocked=0',[$_SESSION['uid'] ?? 0])->fetch();
function need(){ global $me; if(!$me) go('auth.php'); }
function top($title){ global $me; ?>
<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> | SkillBridge</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=DM+Sans:wght@400;500;700&display=swap">
<link rel="stylesheet" href="style.css">
<script src="app.js" defer></script>
<header class="top"><div class="container"><a class="brand" href="index.php">SkillBridge</a><nav class="links">
<?php $links = $me ? ['index.php'=>'Discover','profile.php'=>'My skills','requests.php'=>'Requests'] : ['auth.php'=>'Log in'];
if($me && $me['is_admin']) $links+=['community.php'=>'Community','admin.php'=>'Admin'];
foreach($links as $u=>$n) echo "<a class='".(basename($_SERVER['PHP_SELF'])==$u?'on':'')."' href='$u'>$n</a>";
if($me) echo "<form method='post' action='auth.php'>".t()."<button name='logout' class='btn btn-sm btn-outline-dark'>Log out</button></form>"; ?>
</nav></div></header><main class="container"><h1 class="page"><?=e($title)?></h1>
<?php }
