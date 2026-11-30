<?php
// Run once in the browser, then DELETE this file.
require 'config.php';
$pdo=db(); foreach(array_filter(array_map('trim',explode(';',file_get_contents('schema.sql')))) as $q)$pdo->exec($q);
$c=[
'hero_title'=>'Innovate · Create · Transform',
'hero_sub'=>'The Okela STEM Centre in Rarieda, Siaya County, brings practical science, technology, engineering and mathematics to rural learners.',
'about'=>"The establishment of the Okela Science, Technology, Engineering and Mathematics (STEM) Centre in Rarieda, Siaya County, is expected to strengthen the foundation for future healthcare innovation and development by exposing learners in rural communities to scientific knowledge, practical experimentation and technology.\n\nThe centre will serve learners from neighbouring schools, providing access to practical learning facilities that many institutions currently lack.",
'vision'=>"Developing a generation with strong foundations in science, technology and critical thinking, prepared to respond to emerging healthcare and development challenges.",
'pathways'=>"Through exposure to practical science, biology, chemistry, physics and information technology, learners can develop interests that lead to medicine, nursing, pharmacy, medical laboratory sciences, biomedical engineering and health technology.",
'innovation'=>"Strengthening STEM education also nurtures innovators able to contribute solutions in disease diagnosis, medical equipment development, health information systems and the application of artificial intelligence in healthcare.",
'teachers'=>"Educators play a central role in shaping learners' interests, ambitions and abilities in science. Developing teachers is a key part of the centre's mission.",
'stat1_n'=>'4','stat1_l'=>'Laboratories planned','stat2_n'=>'3','stat2_l'=>'Physics learners at the school today','stat3_n'=>'Many','stat3_l'=>'Neighbouring schools to be served',
'address'=>'Okela Primary School, Rarieda, Siaya County, Kenya','email'=>'info@okelastem.org','phone'=>'+254 700 000 000',
'video_file'=>'uploads/okela-story.mp4','hero_image'=>'uploads/launch-1.jpg'];
$s=$pdo->prepare("REPLACE INTO content VALUES(?,?)"); foreach($c as $k=>$v)$s->execute([$k,$v]);
if(!$pdo->query("SELECT COUNT(*) FROM facilities")->fetchColumn()){
 $f=$pdo->prepare("INSERT INTO facilities(name,description,icon,sort) VALUES(?,?,?,?)");
 foreach([['Chemistry Laboratory','Hands-on experiments that bring chemistry to life.','⚗️'],['Biology Laboratory','Practical exploration of living systems and health science.','🧬'],['Physics Laboratory','Experiments in energy, motion and electricity, where uptake is currently low.','⚛️'],['IT Laboratory','Computing, coding and digital skills for tomorrow\'s innovators.','💻']] as $i=>$r)$f->execute([$r[0],$r[1],$r[2],$i]);
 $pdo->prepare("INSERT INTO news(title,body,image) VALUES(?,?,?)")->execute(['Okela STEM Centre launched in Rarieda',"The centre was launched at Okela Primary School. Principal Secretary for Medical Services Dr Ouma Oluga underscored the importance of investing in science and technology education to nurture the next generation of doctors, engineers, scientists and technology innovators.\n\nDr Oluga expressed concern over low uptake of science subjects at the school, noting that only three students were taking Physics, and challenged the community to embrace science education as a pathway to expanding opportunities for young people.",'uploads/launch-1.jpg']);
 $g=$pdo->prepare("INSERT INTO gallery(file,caption,type,sort) VALUES(?,?,?,?)");
 for($i=2;$i<=14;$i++)$g->execute(["uploads/launch-$i.jpg",'Launch day at Okela Primary School','image',$i]);
 $g->execute(['uploads/launch-clip.mp4','Launch day clip','video',99]);
}
$u=$pdo->prepare("INSERT IGNORE INTO admins(username,pass) VALUES(?,?)");$u->execute(['admin',password_hash('ChangeMe123!',PASSWORD_DEFAULT)]);
echo 'Installed. Login at /admin with admin / ChangeMe123! (change it immediately). Now delete install.php.';
