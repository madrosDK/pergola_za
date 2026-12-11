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
$c['hysteresis']=1.5;
[$t,$w,$s]=Pergola::Plan(1,14,4,false,$now,$p,$d,$c,['thermal'=>false,'vent'=>false]);check($s['thermal']===false,'Custom hysteresis holds function 1');
[$t,$w,$s]=Pergola::Plan(1,13.5,4,false,$now,$p,$d,$c,$s);check($s['thermal']===true,'Custom hysteresis closes function 1');
[$t,$w,$s]=Pergola::Plan(1,24,6,false,$now,$p,$d,$c,$s);check($s['thermal']===true&&$s['vent']===true,'Custom hysteresis outside holds, ventilation opens');
[$t,$w,$s]=Pergola::Plan(1,21,6.5,false,$now,$p,$d,$c,$s);check($s['thermal']===false&&$s['vent']===true,'Custom hysteresis releases function 1, holds function 2');
[$t,$w,$s]=Pergola::Plan(1,20.5,7,false,$now,$p,$d,$c,$s);check($s['vent']===false,'Custom hysteresis closes function 2');
check(Pergola::NormalizeDeviceRows([])===[],'Empty device list');
$r=Pergola::NormalizeDeviceRows([['name'=>'Nord','instance'=>12345,'vent'=>true,'open'=>null,'summer'=>0,'enabled'=>false],null]);
check(count($r)===1&&$r[0]['instance']===12345&&$r[0]['vent']===true&&$r[0]['open']===0&&$r[0]['summer']===0&&$r[0]['enabled']===false,'Device row normalization preserves values');
$form=json_decode(file_get_contents(__DIR__.'/../Pergola/form.json'),true);foreach($form['elements'] as $panel)foreach($panel['items']??[] as $item)if(($item['name']??'')==='Devices')$list=$item;
check($list['loadValuesFromConfiguration']===false&&$list['values']===[],'List uses explicit array');
check(count(array_diff(array_column($list['columns'],'name'),array_keys($r[0])))===0,'All device columns initialized');
check(Pergola::DecodeRain(0,null,false)===false && Pergola::DecodeRain(0,null,true)===false,'Unconfigured rain sensor disabled');
check(Pergola::DecodeRain(123,null,false)===null,'Configured missing sensor fault');
check(Pergola::DecodeRain(123,true,false)===true && Pergola::DecodeRain(123,true,true)===false,'Rain inversion');
$s=Pergola::ClearRainState(['lock'=>true,'dry'=>10,'snapshot'=>[1=>30],'restore'=>[1=>40],'thermal'=>true]);
check($s===['thermal'=>true],'Clear stale rain state without restoring invalid snapshot');
[$t,$w,$s,$status]=Pergola::Plan(2,24,10,null,$now,$p,$d,$c,[]);check($s['lock'] && str_contains($status,'nicht verfügbar'),'Sensor fault uses protective state');
[$t,$w,$s,$status]=Pergola::Plan(2,24,10,Pergola::DecodeRain(0,null,false),$now,$p,$d,$c,Pergola::ClearRainState($s));check(!$s['lock']&&$t==[1=>95],'No sensor does not block summer automation');
