<?php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'okela_stem');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
function db(){static $p;if(!$p){$dsn='mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4';$p=new PDO($dsn,DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);ensure($p);}return $p;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function content(){static $c;if($c===null){$c=db()->query("SELECT k,v FROM content")->fetchAll(PDO::FETCH_KEY_PAIR);}return $c;}

function ensure($p){
 $p->exec("CREATE TABLE IF NOT EXISTS items(id INT AUTO_INCREMENT PRIMARY KEY,type VARCHAR(20),title VARCHAR(255),subtitle VARCHAR(255),body TEXT,link VARCHAR(255),image VARCHAR(255),duration VARCHAR(120) NOT NULL DEFAULT '',sort INT DEFAULT 0,KEY(type))");
 if(!$p->query("SHOW COLUMNS FROM items LIKE 'duration'")->fetch())$p->exec("ALTER TABLE items ADD COLUMN duration VARCHAR(120) NOT NULL DEFAULT '' AFTER image");
 $p->exec("CREATE TABLE IF NOT EXISTS content(k VARCHAR(60) PRIMARY KEY, v TEXT NOT NULL)");
 foreach(['news(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(255),body TEXT,image VARCHAR(255),published TINYINT DEFAULT 1,created DATETIME DEFAULT CURRENT_TIMESTAMP)','gallery(id INT AUTO_INCREMENT PRIMARY KEY,file VARCHAR(255),caption VARCHAR(255),type VARCHAR(10) DEFAULT \'image\',sort INT DEFAULT 0)','facilities(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120),description TEXT,icon VARCHAR(10),sort INT DEFAULT 0)','messages(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120),email VARCHAR(160),message TEXT,created DATETIME DEFAULT CURRENT_TIMESTAMP,is_read TINYINT DEFAULT 0)','admins(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(60) UNIQUE,pass VARCHAR(255))'] as $t)$p->exec("CREATE TABLE IF NOT EXISTS ".$t);
 // Optional first admin: set ADMIN_USER and ADMIN_PASS; only used while the admins table is empty.
 if(getenv('ADMIN_PASS')&&!$p->query("SELECT COUNT(*) FROM admins")->fetchColumn())$p->prepare("INSERT INTO admins(username,pass) VALUES(?,?)")->execute([getenv('ADMIN_USER')?:'admin',password_hash(getenv('ADMIN_PASS'),PASSWORD_DEFAULT)]);
 $d=$p->prepare("INSERT IGNORE INTO content(k,v) VALUES(?,?)"); // default contact details; Admin edits override them
 foreach(['address'=>'Okela Primary School, Rarieda, Siaya County, Kenya','phone'=>'+254 700 000 000','email'=>'info@okelastem.org'] as $k=>$v)$d->execute([$k,$v]);
 $p->exec("INSERT IGNORE INTO content(k,v) VALUES('video_file','uploads/okela-story.mp4')"); // default homepage video; Admin upload overrides it
 if($p->query("SELECT COUNT(*) FROM content WHERE k='items_seeded'")->fetchColumn())return;
 $S=[
 ['team','Full Name','Centre Director','Short bio goes here. Edit in Admin > Leadership.'],['team','Full Name','Head of Science Programs','Short bio goes here.'],['team','Full Name','Teacher Development Lead','Short bio goes here.'],['team','Full Name','ICT & Innovation Lead','Short bio goes here.'],
 ['timeline','Launch of the Okela STEM Centre','Launch','The centre is launched at Okela Primary School in Rarieda, Siaya County.'],['timeline','Laboratories come online','Planned','Chemistry, biology, physics and IT laboratories open to learners.'],['timeline','Reaching neighbouring schools','Planned','Learners from nearby schools gain access to practical learning facilities.'],
 ['programs','STEM Learning Programme','Education','Practical experiments in biology, chemistry, physics and IT for learners from neighbouring schools.'],['programs','Teacher Development','Teachers','Equipping teachers to inspire and grow interest in science subjects.'],['programs','Health Innovation Pathways','Careers','Exposing learners to careers in medicine, nursing, pharmacy, laboratory sciences and health technology.'],
 ['partners','Partner name 1','',''],['partners','Partner name 2','',''],['partners','Partner name 3','',''],
 ['schools','Okela Primary School','Host','Launch site of the centre, Rarieda'],['schools','Neighbouring school 1','Planned','Edit details in Admin > Impact'],['schools','Neighbouring school 2','Planned','Edit details in Admin > Impact'],
 ['stories','Learner or parent name','Role','Sample story or quote. Edit in Admin > Stories.'],
 ['press','Media outlet','Date','Headline or quote about the centre.'],
 ['values','Hands-on learning','','Practical experimentation, not just theory.'],['values','Community access','','Open to learners from neighbouring schools.'],['values','Teacher development','','Equipping educators to inspire science interest.'],['values','Innovation','','Nurturing problem-solvers for tomorrow.']];
 $q=$p->prepare("INSERT INTO items(type,title,subtitle,body,sort) VALUES(?,?,?,?,?)");foreach($S as $i=>$r)$q->execute([$r[0],$r[1],$r[2],$r[3],$i]);
 $p->exec("INSERT INTO content VALUES('items_seeded','1')");
}
