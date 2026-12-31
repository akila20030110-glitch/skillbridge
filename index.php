<?php require 'config.php'; need(); $id=$me['id'];
$find=trim($_GET['skill'] ?? ''); $dist=trim($_GET['district'] ?? $me['district']);
if($find){ $title='Search results';
  $rows=q("SELECT DISTINCT u.* FROM users u JOIN skills s ON s.user_id=u.id AND s.type='offer'
   WHERE s.skill LIKE ? AND u.district LIKE ? AND u.id<>? AND u.blocked=0",["%$find%","%$dist%",$id]);
} else { $title='Your matches';
  $rows=q("SELECT u.* FROM users u WHERE u.id<>? AND u.blocked=0 AND u.district LIKE ?
   AND EXISTS(SELECT 1 FROM skills a JOIN skills b ON a.skill=b.skill WHERE a.user_id=u.id AND a.type='offer' AND b.user_id=? AND b.type='want')
   AND EXISTS(SELECT 1 FROM skills a JOIN skills b ON a.skill=b.skill WHERE a.user_id=u.id AND a.type='want' AND b.user_id=? AND b.type='offer')",
   [$id,"%$dist%",$id,$id]);
}
top($title); ?>
<form class="item d-flex flex-wrap flex-md-nowrap gap-2"><div class="field"><input class="form-control" name="skill" data-skills="<?=e(json_encode(q('SELECT DISTINCT skill FROM skills')->fetchAll(PDO::FETCH_COLUMN)))?>" placeholder="Skill" value="<?=e($find)?>"></div>
<input class="form-control" name="district" placeholder="District (blank = all)" value="<?=e($dist)?>"><button class="btn btn-primary">Search</button></form>
<?php $rows=$rows->fetchAll(); if(!$rows) echo '<p>No one found. Add skills to your profile or clear the district.</p>';
foreach($rows as $u):
  $sk=q("SELECT GROUP_CONCAT(skill SEPARATOR ', ') FROM skills WHERE user_id=? AND type='offer'",[$u['id']])->fetchColumn();
  $r=q('SELECT ROUND(AVG(rating),1) FROM reviews v JOIN requests r ON r.id=v.request_id WHERE v.by_id<>? AND (r.from_id=? OR r.to_id=?)',[$u['id'],$u['id'],$u['id']])->fetchColumn(); ?>
<div class="item"><div class="who"><div class="avatar"><?=e(mb_strtoupper(mb_substr($u['name'],0,1)))?></div>
<div><strong><?=e($u['name'])?></strong><br><span class="text-secondary"><?=e($u['district'])?>, &#9733; <?=$r ?: 'no ratings yet'?></span></div></div>
<?php foreach(explode(', ',(string)$sk) as $c) if($c!=='') echo '<span class="chip">'.e($c).'</span>'; ?>
<form method="post" action="requests.php"><?=t()?><input type="hidden" name="user" value="<?=$u['id']?>">
<button class="btn btn-primary" name="send">Send request</button>
<details><summary>Report this user</summary><div class="d-flex gap-2 mt-2"><input class="form-control" name="reason" placeholder="Reason"><button class="btn btn-outline-danger" name="report">Report</button></div></details></form></div>
<?php endforeach;

