<?php require 'config.php'; need();
if(!$me['is_admin']){ http_response_code(403); exit('Admins only.'); }
top('Community');
$n=fn($sql)=>q($sql)->fetchColumn();
$stats=['Members'=>$n('SELECT COUNT(*) FROM users WHERE blocked=0'),
 'Skills offered'=>$n("SELECT COUNT(DISTINCT skill) FROM skills WHERE type='offer'"),
 'Requests sent'=>$n('SELECT COUNT(*) FROM requests'),
 'Sessions done'=>$n("SELECT COUNT(*) FROM requests WHERE status='accepted' AND session_at<NOW()")];
echo '<div class="stats">'; foreach($stats as $k=>$v) echo "<div class='item'><strong>$v</strong>$k</div>"; echo '</div>';
echo '<h2 class="h4 mt-3">Popular skills</h2><div class="item">';
foreach(q("SELECT skill,COUNT(*) c FROM skills WHERE type='offer' GROUP BY skill ORDER BY c DESC LIMIT 8") as $s) echo '<span class="chip">'.e($s['skill'])." ({$s['c']})</span>";
echo '</div><h2 class="h4 mt-3">Members</h2><div class="grid">';
foreach(q("SELECT u.name,u.district,
 (SELECT GROUP_CONCAT(skill SEPARATOR ', ') FROM skills WHERE user_id=u.id AND type='offer') teaches,
 (SELECT COUNT(*) FROM requests r WHERE (r.from_id=u.id OR r.to_id=u.id) AND r.status='accepted' AND r.session_at<NOW()) done
 FROM users u WHERE u.blocked=0 ORDER BY done DESC,u.name") as $u)
 echo "<div class='item'><strong>".e($u['name'])."</strong>, ".e($u['district'])."<br>Teaches: ".e($u['teaches'] ?: 'nothing added yet')."<br>Sessions done: {$u['done']}</div>";
echo '</div>';
