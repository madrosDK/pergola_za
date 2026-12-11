<?php
class IPSModule {}
require __DIR__.'/../Pergola/module.php';
function check($b,$n){if(!$b)throw new Exception($n);echo "OK $n\n";}
$d=[];foreach(['1'=>'inside','2'=>'outside','3'=>'roof'] as $k=>$g)$d[$k]=['group'=>$g,'open'=>0,'closed'=>100,'summer'=>95,'binary'=>false,'thermal'=>$g==='outside','vent'=>$g!=='outside','timed'=>$g==='inside'];
$c=['inside'=>15,'outside'=>5,'vent'=>22,'close'=>32400,'open'=>72000,'winter'=>15,'summer'=>30];$p=[1=>0,2=>0,3=>0];$now=strtotime('2026-12-11 12:00');
[$t,$w,$s]=Pergola::Plan(1,10,0,false,$now,$p,$d,$c,[]);check($t==[1=>100,2=>100,3=>100],'Winter cold');
[$t,$w,$s]=Pergola::Plan(1,24,0,false,$now,$p,$d,$c,[]);check($t==[1=>0,2=>100,3=>0],'Winter ventilation');
[$t,$w,$s]=Pergola::Plan(2,24,10,false,$now,$p,$d,$c,[]);check($t==[1=>95],'Summer time');
[$t,$w,$s]=Pergola::Plan(2,24,10,true,$now,$p,$d,$c,[]);check(count($t)===3&&$s['lock'],'Rain closes summer');
[$t,$w,$s]=Pergola::Plan(2,24,10,false,$now+60,[1=>100,2=>100,3=>100],$d,$c,$s);check($s['lock'],'Dry starts');
[$t,$w,$s]=Pergola::Plan(2,24,10,false,$now+60+1799,[1=>100,2=>100,3=>100],$d,$c,$s);check($s['lock'],'Before release');
[$t,$w,$s]=Pergola::Plan(2,24,10,false,$now+60+1800,[1=>100,2=>100,3=>100],$d,$c,$s);check(!$s['lock']&&$t==$p,'Restore snapshot');
[$t,$w,$s]=Pergola::Plan(1,24,0,true,$now,$p,$d,$c,[]);check(count($t)===2&&!isset($t[2]),'Winter rain leaves outside');
[$t,$w,$s]=Pergola::Plan(1,24,0,false,$now+60,$p,$d,$c,$s);[$t,$w,$s]=Pergola::Plan(1,24,0,true,$now+120,$p,$d,$c,$s);check($s['dry']===0,'New rain resets delay');
