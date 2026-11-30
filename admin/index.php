<?php session_start();require '../config.php';$pdo=db();
if(isset($_GET['logout'])){session_destroy();header('Location: ./');exit;}
function csrf(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['login'])){
 $s=$pdo->prepare("SELECT * FROM admins WHERE username=?");$s->execute([$_POST['u']]);$a=$s->fetch();
 if($a&&password_verify($_POST['p'],$a['pass'])){session_regenerate_id(true);$_SESSION['aid']=$a['id'];}else $err='Wrong username or password';
 header('Location: ./'.(isset($err)?'?e=1':''));exit;}
if(empty($_SESSION['aid'])){?><!DOCTYPE html><meta name=viewport content="width=device-width,initial-scale=1"><title>Admin login</title><style>body{font-family:system-ui;background:#0b2a5b;display:grid;place-items:center;height:100vh;margin:0}form{background:#fff;padding:30px;border-radius:14px;width:300px}input,button{width:100%;padding:11px;margin:6px 0;box-sizing:border-box}button{background:#1b7a3a;color:#fff;border:0;border-radius:8px}</style><form method=post><img src="../assets/logo.jpg" width=120 style="display:block;margin:auto"><?php if(isset($_GET['e']))echo'<p style="color:red">Wrong username or password</p>'?><input name=u placeholder=Username><input name=p type=password placeholder=Password><button name=login>Log in</button></form><?php exit;}
// ---- authenticated actions
function up($f,$dir='../uploads/'){if(empty($_FILES[$f]['name'])||$_FILES[$f]['error'])return null;$e=strtolower(pathinfo($_FILES[$f]['name'],PATHINFO_EXTENSION));if(!in_array($e,['jpg','jpeg','png','webp','gif','mp4','webm']))return null;$n=bin2hex(random_bytes(6)).'.'.$e;move_uploaded_file($_FILES[$f]['tmp_name'],$dir.$n);return 'uploads/'.$n;}
$tab=$_GET['tab']??'content';$msg='';
$TY=['team'=>['Leadership','Name','Role','Bio',1,0],'timeline'=>['Timeline','Title','Year / label','Description',0,0],'programs'=>['Programs','Title','Audience (e.g. Learners)','Description',1,1,'Duration (e.g. 8 weeks)'],'partners'=>['Partners','Partner name','','',1,1],'schools'=>['Impact / Schools','School or location','Badge (e.g. Hub, Active)','Details (e.g. 120 learners)',0,0],'stories'=>['Stories','Name','Role','Quote',1,0],'press'=>['As seen in','Outlet','Date','Headline / quote',0,1],'values'=>['Values','Title','Icon emoji','Description',0,0]];
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['a'])){
 if(!hash_equals(csrf(),$_POST['t']??''))die('Bad token');$a=$_POST['a'];
 if($a==='content'){$s=$pdo->prepare("REPLACE INTO content VALUES(?,?)");foreach($_POST['c'] as $k=>$v)$s->execute([$k,$v]);
  foreach(['hero_image','video_file'] as $k)if($p=up($k))$s->execute([$k,$p]);$msg='Content saved';}
 if($a==='news_add'){$pdo->prepare("INSERT INTO news(title,body,image,published) VALUES(?,?,?,?)")->execute([$_POST['title'],$_POST['body'],up('image'),isset($_POST['pub'])?1:0]);}
 if($a==='news_del')$pdo->prepare("DELETE FROM news WHERE id=?")->execute([$_POST['id']]);
 if($a==='news_tog')$pdo->prepare("UPDATE news SET published=1-published WHERE id=?")->execute([$_POST['id']]);
 if($a==='gal_add'){foreach($_FILES['files']['name'] as $i=>$nm){$_FILES['one']=['name'=>$nm,'tmp_name'=>$_FILES['files']['tmp_name'][$i],'error'=>$_FILES['files']['error'][$i]];if($p=up('one'))$pdo->prepare("INSERT INTO gallery(file,caption,type,sort) VALUES(?,?,?,?)")->execute([$p,$_POST['caption'],preg_match('/\.(mp4|webm)$/',$p)?'video':'image',time()%100000]);}}
 if($a==='gal_del')$pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$_POST['id']]);
 if($a==='fac_add')$pdo->prepare("INSERT INTO facilities(name,description,icon,sort) VALUES(?,?,?,99)")->execute([$_POST['name'],$_POST['description'],$_POST['icon']]);
 if($a==='fac_del')$pdo->prepare("DELETE FROM facilities WHERE id=?")->execute([$_POST['id']]);
 if($a==='msg_del')$pdo->prepare("DELETE FROM messages WHERE id=?")->execute([$_POST['id']]);
 if($a==='pw'){$pdo->prepare("UPDATE admins SET pass=? WHERE id=?")->execute([password_hash($_POST['pw'],PASSWORD_DEFAULT),$_SESSION['aid']]);$msg='Password changed';}
 if($a==='item_save'&&isset($TY[$_POST['type']])){$img=up('image');$id=(int)($_POST['id']??0);$v=[$_POST['title'],$_POST['subtitle']??'',$_POST['body']??'',$_POST['link']??'',$_POST['duration']??'',(int)$_POST['sort']];
  if($id){$q='UPDATE items SET title=?,subtitle=?,body=?,link=?,duration=?,sort=?'.($img?',image=?':'').' WHERE id=? AND type=?';if($img)$v[]=$img;$v[]=$id;$v[]=$_POST['type'];$pdo->prepare($q)->execute($v);}
  else{$pdo->prepare('INSERT INTO items(type,title,subtitle,body,link,duration,sort,image) VALUES(?,?,?,?,?,?,?,?)')->execute(array_merge([$_POST['type']],$v,[$img]));}}
 if($a==='item_del')$pdo->prepare('DELETE FROM items WHERE id=?')->execute([$_POST['id']]);
 if($a!=='content'&&$a!=='pw'){header("Location: ?tab=$tab");exit;}
}
$c=content();$T=csrf();
function itemform($tab,$r,$TY){[$lab,$tl,$sl,$bl,$hi,$hl,$dl]=array_pad($TY[$tab],7,null);$new=!$r;$r=$r?:['id'=>0,'title'=>'','subtitle'=>'','body'=>'','link'=>'','image'=>'','duration'=>'','sort'=>0];
echo "<form method=post enctype=multipart/form-data>".f('item_save',"<input type=hidden name=type value=$tab><input type=hidden name=id value={$r['id']}>");
echo "<label>$tl</label><input name=title required value='".h($r['title'])."'>";
if($sl)echo "<label>$sl</label><input name=subtitle value='".h($r['subtitle'])."'>";
if($dl)echo "<label>$dl</label><input name=duration value='".h($r['duration'])."'>";
if($bl)echo "<label>$bl</label><textarea name=body rows=3>".h($r['body'])."</textarea>";
if($hl)echo "<label>Link (optional)</label><input name=link value='".h($r['link'])."'>";
if($hi)echo "<label>Image".($r['image']?' (current: '.h($r['image']).') - upload to replace':'')."</label><input type=file name=image accept=image/*>";
echo "<label>Order (small number first)</label><input name=sort type=number value=".(int)$r['sort']."><button>".($new?'Add':'Save')."</button></form>";}
function f($act,$extra=''){global $T;return "<input type=hidden name=a value=$act><input type=hidden name=t value=$T>$extra";}
?><!DOCTYPE html><html><head><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Okela Admin</title><style>
body{font-family:system-ui;margin:0;background:#f1f4f9;color:#1a2233}header{background:#0b2a5b;color:#fff;padding:10px 20px;display:flex;justify-content:space-between;align-items:center}header a{color:#fff;margin-left:14px}
nav{background:#fff;padding:0 14px;display:flex;overflow:auto;border-bottom:1px solid #ddd}nav a{padding:14px;text-decoration:none;color:#0b2a5b;white-space:nowrap}nav a.on{border-bottom:3px solid #1b7a3a;font-weight:600}
main{max-width:900px;margin:20px auto;padding:0 14px}.box{background:#fff;padding:18px;border-radius:12px;margin-bottom:16px}
input,textarea{width:100%;padding:9px;margin:4px 0 10px;box-sizing:border-box;border:1px solid #bbb;border-radius:6px;font:inherit}
button{background:#1b7a3a;color:#fff;border:0;padding:9px 16px;border-radius:6px;cursor:pointer}button.d{background:#b3261e}.row{display:flex;gap:10px;align-items:center;justify-content:space-between;border-bottom:1px solid #eee;padding:8px 0}.row img{height:50px;border-radius:4px}.ok{background:#d9f2e0;padding:10px;border-radius:8px}
</style></head><body><header><b>Okela STEM Center · Admin</b><span><a href="../" target=_blank>View site</a><a href="?logout=1">Log out</a></span></header>
<nav><?php foreach(array_merge(['content'=>'Page content','news'=>'News','gallery'=>'Gallery & video','fac'=>'Facilities'],array_map(fn($t)=>$t[0],$TY),['msgs'=>'Messages','pw'=>'Password']) as $k=>$l)echo"<a class='".($tab==$k?'on':'')."' href='?tab=$k'>$l</a>"?></nav><main>
<?php if($msg)echo"<p class=ok>$msg</p>";
if($tab==='content'):$labels=['hero_title'=>'Homepage headline (custom override)','hero_sub'=>'Hero subtitle','about'=>'About text','vision'=>'Vision','pathways'=>'Healthcare pathways','innovation'=>'Innovation','teachers'=>'Teachers','stat1_n'=>'Stat 1 number','stat1_l'=>'Stat 1 label','stat2_n'=>'Stat 2 number','stat2_l'=>'Stat 2 label','stat3_n'=>'Stat 3 number','stat3_l'=>'Stat 3 label','address'=>'Address','email'=>'Email','phone'=>'Phone','leader_quote'=>'Leadership page quote','leader_by'=>'Quote author','impact_intro'=>'Impact page intro'];?>
<form class=box method=post enctype=multipart/form-data><?=f('content')?><?php foreach($labels as $k=>$l):?><label><b><?=$l?></b></label><?=strlen($c[$k]??'')>70?"<textarea rows=4 name='c[$k]'>".h($c[$k]??'')."</textarea>":"<input name='c[$k]' value='".h($c[$k]??'')."'>"?><?php endforeach?>
<label><b>Hero image (fallback / replace)</b></label><input type=file name=hero_image accept=image/*>
<label><b>Homepage background story video (muted and looping)</b></label>
<?php if (!empty($c['video_file'])): ?><p>Current video: <a href="../<?=h($c['video_file'])?>" target="_blank" rel="noopener"><?=h($c['video_file'])?></a></p><?php endif; ?>
<input type=file name=video_file accept=".mp4,.webm,video/mp4,video/webm"><small>Upload a new MP4 or WebM and save to change the video shown on the homepage.</small><br><br><button>Save all</button></form>
<?php elseif($tab==='news'):?><form class=box method=post enctype=multipart/form-data><?=f('news_add')?><h3>Add news</h3><input name=title placeholder=Title required><textarea name=body rows=5 placeholder="Story" required></textarea><input type=file name=image accept=image/*><label><input type=checkbox name=pub checked style="width:auto"> Publish</label><button>Add</button></form>
<div class=box><?php foreach($pdo->query("SELECT * FROM news ORDER BY created DESC") as $n):?><div class=row><span><?=h($n['title'])?> <small>(<?=$n['published']?'live':'hidden'?>)</small></span><form method=post><?=f('news_tog',"<input type=hidden name=id value={$n['id']}>")?><button>Toggle</button></form><form method=post onsubmit="return confirm('Delete?')"><?=f('news_del',"<input type=hidden name=id value={$n['id']}>")?><button class=d>Delete</button></form></div><?php endforeach?></div>
<?php elseif($tab==='gallery'):?><form class=box method=post enctype=multipart/form-data><?=f('gal_add')?><h3>Upload photos / videos</h3><input type=file name=files[] multiple required><input name=caption placeholder="Caption (optional)"><button>Upload</button></form>
<div class=box><?php foreach($pdo->query("SELECT * FROM gallery ORDER BY sort,id") as $g):?><div class=row><?=$g['type']==='video'?'🎬 '.h($g['file']):"<img src='../".h($g['file'])."'>"?><form method=post onsubmit="return confirm('Delete?')"><?=f('gal_del',"<input type=hidden name=id value={$g['id']}>")?><button class=d>Delete</button></form></div><?php endforeach?></div>
<?php elseif($tab==='fac'):?><form class=box method=post><?=f('fac_add')?><h3>Add facility</h3><input name=icon placeholder="Emoji icon e.g. 🔭"><input name=name placeholder=Name required><textarea name=description placeholder=Description></textarea><button>Add</button></form>
<div class=box><?php foreach($pdo->query("SELECT * FROM facilities ORDER BY sort") as $x):?><div class=row><span><?=h($x['icon'].' '.$x['name'])?></span><form method=post><?=f('fac_del',"<input type=hidden name=id value={$x['id']}>")?><button class=d>Delete</button></form></div><?php endforeach?></div>
<?php elseif($tab==='msgs'):?><div class=box><?php foreach($pdo->query("SELECT * FROM messages ORDER BY created DESC") as $m):?><div class=row><span><b><?=h($m['name'])?></b> &lt;<?=h($m['email'])?>&gt; <small><?=$m['created']?></small><br><?=nl2br(h($m['message']))?></span><form method=post><?=f('msg_del',"<input type=hidden name=id value={$m['id']}>")?><button class=d>Delete</button></form></div><?php endforeach?></div>
<?php elseif(isset($TY[$tab])):?><div class=box><h3>Add to <?=h($TY[$tab][0])?></h3><?php itemform($tab,null,$TY)?></div>
<?php $st=$pdo->prepare("SELECT * FROM items WHERE type=? ORDER BY sort,id");$st->execute([$tab]);foreach($st as $r):?><details class=box><summary><b><?=h($r['title'])?></b></summary><?php itemform($tab,$r,$TY)?><form method=post onsubmit="return confirm('Delete?')"><?=f('item_del',"<input type=hidden name=id value={$r['id']}>")?><button class=d>Delete</button></form></details><?php endforeach?>
<?php else:?><form class=box method=post><?=f('pw')?><h3>Change password</h3><input type=password name=pw minlength=10 placeholder="New password (10+ characters)" required><button>Update</button></form><?php endif?></main></body></html>
