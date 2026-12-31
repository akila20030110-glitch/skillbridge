<?php require 'config.php'; need(); $id=$me['id']; $rid=(int)($_POST['rid'] ?? 0); $uid=(int)($_POST['user'] ?? 0);
if(isset($_POST['send']) && $uid!=$id && q('SELECT 1 FROM users WHERE id=? AND blocked=0',[$uid])->fetch()
  && !q("SELECT 1 FROM requests WHERE status<>'rejected' AND ((from_id=? AND to_id=?) OR (from_id=? AND to_id=?))",[$id,$uid,$uid,$id])->fetch())
  q('INSERT INTO requests(from_id,to_id) VALUES(?,?)',[$id,$uid]);
if(isset($_POST['report']) && trim($_POST['reason'])) q('INSERT INTO reports(by_id,user_id,reason) VALUES(?,?,?)',[$id,$uid,trim($_POST['reason'])]);
if(isset($_POST['answer'])) q("UPDATE requests SET status=? WHERE id=? AND to_id=? AND status='pending'",[$_POST['answer']=='accepted'?'accepted':'rejected',$rid,$id]);
if(isset($_POST['plan']) && strtotime($_POST['at'])>time())
  q("UPDATE requests SET session_at=?,place=? WHERE id=? AND status='accepted' AND (from_id=? OR to_id=?)",[date('Y-m-d H:i:s',strtotime($_POST['at'])),trim($_POST['place']),$rid,$id,$id]);
if(isset($_POST['rate']) && q("SELECT 1 FROM requests WHERE id=? AND status='accepted' AND session_at<? AND (from_id=? OR to_id=?)",[$rid,date('Y-m-d H:i:s'),$id,$id])->fetch())
  q('REPLACE INTO reviews VALUES(?,?,?,?)',[$rid,$id,max(1,min(5,(int)$_POST['rating'])),trim($_POST['comment'])]);
if($_POST) go('requests.php');
top('Requests');
foreach(q('SELECT r.*,u.name,u.email FROM requests r JOIN users u ON u.id=IF(r.from_id=?,r.to_id,r.from_id) WHERE r.from_id=? OR r.to_id=? ORDER BY r.id DESC',[$id,$id,$id]) as $r): ?>
<form method="post" class="item"><?=t()?><input type="hidden" name="rid" value="<?=$r['id']?>">
<p><strong><?=e($r['name'])?></strong>: <?=$r['status']?><?php if($r['status']=='accepted') echo ', contact: '.e($r['email']); ?><?php if($r['session_at']) echo ', session '.e($r['session_at']).' at '.e($r['place']); ?></p>
<?php if($r['status']=='pending' && $r['to_id']==$id): ?>
<button class="btn btn-primary" name="answer" value="accepted">Accept</button> <button class="btn btn-outline-danger" name="answer" value="rejected">Reject</button>
<?php elseif($r['status']=='accepted' && $r['session_at'] && strtotime($r['session_at'])<time()): ?>
<input class="form-control mb-2" type="number" name="rating" min="1" max="5" placeholder="Rating 1 to 5"><input class="form-control mb-2" name="comment" placeholder="Feedback"><button class="btn btn-primary" name="rate">Save review</button>
<?php elseif($r['status']=='accepted'): ?>
<input class="form-control mb-2" type="datetime-local" name="at"><input class="form-control mb-2" name="place" placeholder="Place or meeting link"><button class="btn btn-primary" name="plan">Schedule session</button>
<?php endif; ?></form>
<?php endforeach;
