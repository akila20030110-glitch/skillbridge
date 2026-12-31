<?php require 'config.php'; need(); $id=$me['id'];
if(isset($_POST['add']) && ($s=trim($_POST['skill'])))
  q('INSERT IGNORE INTO skills VALUES(?,?,?)',[$id,$s,$_POST['type']=='want'?'want':'offer']);
if(isset($_POST['del'])) q('DELETE FROM skills WHERE user_id=? AND skill=? AND type=?',[$id,$_POST['skill'],$_POST['del']]);
if($_POST) go('profile.php');
top('My skills'); ?>
<form method="post" class="item d-flex gap-2"><?=t()?><div class="field"><input class="form-control" name="skill" data-skills="<?=e(json_encode(q('SELECT DISTINCT skill FROM skills')->fetchAll(PDO::FETCH_COLUMN)))?>" placeholder="Skill, e.g. Photography" maxlength="60" required></div>
<select class="form-select w-auto" name="type"><option value="offer">I can teach</option><option value="want">I want to learn</option></select>
<button class="btn btn-primary" name="add">Add</button></form>
<?php foreach(q('SELECT * FROM skills WHERE user_id=? ORDER BY type',[$id]) as $s): ?>
<form method="post" class="item d-flex justify-content-between"><?=t()?><input type="hidden" name="skill" value="<?=e($s['skill'])?>">
<span><?=$s['type']=='offer'?'Teach':'Learn'?>: <?=e($s['skill'])?></span><button class="btn btn-sm btn-outline-danger" name="del" value="<?=$s['type']?>">Remove</button></form>
<?php endforeach;
