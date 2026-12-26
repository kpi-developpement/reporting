<?php
// Peuple l'application (copie locale) en passant par SES vrais contrôleurs, avec des fichiers inventés.
$APP=getenv('DEMO_APP'); $DATA=getenv('DEMO_DATA'); chdir($APP); require $APP.'/vendor/autoload.php';
$app = require $APP.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\User; use Illuminate\Http\Request; use Illuminate\Http\UploadedFile; use Illuminate\Support\Facades\DB; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Carbon;
$step=$argv[1];
$pw=bin2hex(random_bytes(12));
if ($step==='users') {
  DB::table('users')->delete();
  $U=[['Camille','admin',1,1,1],['Nora','viewer',1,1,1],['Idris','viewer',1,0,1],['Salomé','viewer',0,1,1],['Marius','viewer',1,1,0],['Yanis','viewer',1,0,1]];
  foreach($U as $i=>$u) User::create(['name'=>$u[0],'email'=>'demo'.$i.'@exemple.invalid','password'=>$pw,'role'=>$u[1],'can_kyntus'=>$u[2],'can_tesseo'=>$u[3],'is_active'=>$u[4]]);
  echo User::count()," users\n"; exit;
}
Auth::login(User::where('role','admin')->first());
function req($p,$f=null){ $r=Request::create('/x','POST',$p,[],$f?['file'=>new UploadedFile($f,basename($f),null,null,true)]:[]); $r->setLaravelSession(app('session')->driver()); app()->instance('request',$r); return $r; }
function msg($res){ $s=app('session')->driver(); echo ($s->get('success') ?? json_encode($s->get('errors')?->all(),256)),"\n"; $s->forget(['success','errors']); }
if ($step==='exports') {
  DB::table('export_rows')->delete(); DB::table('export_batches')->delete();
  foreach ([['tesseo','BETA','PRESTA','2026-12-22 09:12'],['tesseo','BETA','SAV','2026-12-22 09:31'],['tesseo','BETA','RACC','2026-12-22 09:48'],['kyntus','ALPHA','PRESTA','2026-12-23 08:40'],['kyntus','ALPHA','SAV','2026-12-23 08:52'],['kyntus','ALPHA','RACC','2026-12-23 09:05']] as [$k,$n,$t,$at]) {
    $c=app(App\Http\Controllers\ExportController::class);
    $tmp=sys_get_temp_dir()."/{$t}_{$n}_2026.xlsx"; copy("$DATA/{$t}_{$n}_2026.xlsx",$tmp);
    msg($c->store(req(['societe'=>$k,'type'=>$t],$tmp)));
    $b=App\Models\ExportBatch::latest('id')->first(); DB::table('export_batches')->where('id',$b->id)->update(['created_at'=>$at,'updated_at'=>$at]);
  }
}
if ($step==='calc') {
  mt_srand(5);
  $c=app(App\Http\Controllers\ExportController::class);
  foreach (App\Models\ExportBatch::all() as $b) {
    $pt=is_array($b->period_totals)?$b->period_totals:json_decode($b->period_totals,true); $sum=0; $last=null;
    foreach ($pt as $k=>$v) { if(!preg_match('/M(\d+)/',$k,$m)) continue; $mo=(int)$m[1];
      $cq=$b->type==='PRESTA'?100:[96.5,97,98,98.5,99,101,102][mt_rand(0,6)];
      $ap=$b->type==='RACC'?(($v['total']-$v['materiel'])*$cq/100+$v['materiel']):$v['total']*$cq/100;
      $f=round($ap*(0.965+mt_rand(0,30)/1000),2); $sum+=$f;
      if($mo<=11) $c->saveCalc(req(['cq'=>str_replace('.',',',$cq),'mt_facture'=>number_format($f,2,',',''),'period_key'=>"M-2026-$mo"]),$b->fresh());
    }
    $gcq=['RACC'=>98.4,'SAV'=>97.6,'PRESTA'=>100][$b->type];
    $b=$b->fresh(); $ap=$b->type==='RACC'?(($b->total-$b->materiel)*$gcq/100+$b->materiel):$b->total*$gcq/100;
    $c->saveCalc(req(['cq'=>$gcq,'mt_facture'=>number_format($ap*0.973,2,',','')]),$b);
    app('session')->driver()->forget(['success','errors']);
    $b=$b->fresh(); echo "$b->type $b->total cq=$b->cq mt=$b->mt_facture\n";
  }
}
if ($step==='suivi') {
  DB::table('suivi_mensuels')->delete(); DB::table('suivi_etapes')->delete(); DB::table('suivi_doublons_valides')->delete(); mt_srand(9);
  $c=app(App\Http\Controllers\SuiviController::class); $ref=1040;
  foreach (['kyntus'=>['RACC','SAV','PRESTA','B2B SAV','B2B RACC'],'tesseo'=>['RACC','SAV','PRESTA','B2B RACC']] as $soc=>$types) foreach ($types as $t) foreach ([2025,2026] as $y) {
    $b=App\Models\ExportBatch::where(['societe'=>$soc,'type'=>$t])->first(); $rows=[];
    $pt=$b?(is_array($b->period_totals)?$b->period_totals:json_decode($b->period_totals,true)):null;
    for($m=1;$m<=12;$m++){ $ref+=mt_rand(3,17); $k=sprintf('2026-M%02d',$m); $f=$y==2025?0.88+0.01*mt_rand(0,5):1;
      if($m>11&&$y==2026){$rows[$m]=[];continue;}
      if($pt){ $att=round(($pt[$k]['total']??0)*$f,2); $r90=round($att*0.9,2); $dv=round($att*(0.055+mt_rand(0,35)/1000),2);
        $clos=$y==2025||$m<=9; $rows[$m]=['mt_attachement'=>$att,'montant_facture'=>$r90,'delta_vf'=>$clos?$dv:'','cq'=>number_format(96+mt_rand(0,50)/10,1,',','').' %','pct_validation'=>$clos?number_format(($r90+$dv)/$att*100,1,',','').' %':'','mt90_compta'=>'OUI','ref_facture_90'=>"FA-$y-$ref",'mt_delta_facture'=>$clos?'OUI':'EN ATTENTE','ref_facture_delta'=>$clos?'FD-'.$y.'-'.($ref+mt_rand(2000,2900)):'','numero_commande'=>'CMD-'.mt_rand(40000,79999)]; }
      else { $a=mt_rand(38000,92000); $rows[$m]=['mt_attachement'=>$a,'montant_facture'=>round($a*.9,2),'delta_lie'=>round($a*.62,2),'delta_wsf'=>$m<=10||$y==2025?round($a*.33,2):'','mt_delta_facture'=>'OUI','ref_facture_delta'=>'FL-'.$y.'-'.($ref+5000),'mt_delta_wsf_facture'=>'OUI','ref_facture_delta_wsf'=>'FW-'.$y.'-'.($ref+7000),'numero_commande'=>'CMD-'.mt_rand(40000,79999),'numero_commande_wsf'=>'CMD-'.mt_rand(40000,79999)]; }
    }
    $c->save(req(['societe'=>$soc,'type'=>$t,'annee'=>$y,'rows'=>$rows])); app('session')->driver()->forget(['success','errors']);
  }
  foreach(DB::table('suivi_mensuels')->select('ref_facture_delta')->whereNotNull('ref_facture_delta')->groupBy('ref_facture_delta')->havingRaw('count(*)>1')->pluck('ref_facture_delta') as $d) DB::table('suivi_mensuels')->where('ref_facture_delta',$d)->limit(1)->orderBy('id')->update(['ref_facture_delta'=>$d.'7']);
  // un doublon volontaire : même fin de référence sur deux lignes
  DB::table('suivi_mensuels')->where(['societe'=>'kyntus','type'=>'RACC','annee'=>2026,'mois'=>8])->update(['ref_facture_90'=>'FA-2026-4821']);
  DB::table('suivi_mensuels')->where(['societe'=>'kyntus','type'=>'SAV','annee'=>2026,'mois'=>10])->update(['ref_facture_90'=>'FA-2026-4821']);
  $E=App\Http\Controllers\SuiviEtapeController::ETAPES; $ins=function($t,$m,$e,$d)use($E){DB::table('suivi_etapes')->insert(['societe'=>'kyntus','type'=>$t,'annee'=>2026,'mois'=>$m,'etape'=>$E[$e],'changed_at'=>$d.' 09:00:00','user_name'=>'Camille','created_at'=>now(),'updated_at'=>now()]);};
  foreach(['RACC','SAV','PRESTA'] as $t) for($m=1;$m<=9;$m++){ $n=$m+1; $ins($t,$m,0,sprintf('2026-%02d-04',$n)); $ins($t,$m,1,sprintf('2026-%02d-09',$n)); if($n<11) $ins($t,$m,2,sprintf('2026-%02d-21',$n)); else $ins($t,$m,2,'2026-10-21'); }
  $ins('RACC',10,0,'2026-11-05'); $ins('RACC',10,1,'2026-12-11'); $ins('RACC',11,0,'2026-12-21');
  $ins('SAV',10,0,'2026-11-05'); $ins('SAV',10,1,'2026-12-20'); $ins('SAV',11,0,'2026-12-21'); $ins('PRESTA',10,0,'2026-11-05'); $ins('PRESTA',10,1,'2026-12-19'); $ins('PRESTA',11,0,'2026-12-22');
  echo DB::table('suivi_mensuels')->count(),' lignes, alertes ',json_encode(App\Http\Controllers\SuiviEtapeController::alerts('kyntus'),256),"\n";
  $r=Request::create('/x','GET',['societe'=>'kyntus']); app()->instance('request',$r); $d=app(App\Http\Controllers\SuiviSearchController::class)->doublons($r)->getData(true); echo 'doublons ',$d['count'],' ',json_encode(array_map(fn($x)=>$x['ref'],$d['duplicates']),256),"\n";
}
if ($step==='ptt') {
  DB::table('ptt_rows')->delete(); DB::table('ptt_batches')->delete();
  for($m=1;$m<=12;$m++){ $f=sprintf('PTT_M%02d_2026.xlsx',$m); copy("$DATA/$f","/tmp/$f"); msg(app(App\Http\Controllers\PttController::class)->store(req(['mois'=>sprintf('2026-%02d',$m),'montant_col'=>['TOTAL','NET ACTUEL','TOTAL V1'][($m-1)%3]],"/tmp/$f"))); }
}
if ($step==='pen') {
  DB::table('penalite_rows')->delete(); DB::table('penalite_batches')->delete(); DB::table('penalite_annual_entries')->delete(); mt_srand(4);
  $c=app(App\Http\Controllers\PenaliteController::class);
  foreach(['10','11'] as $m){ $f="Penalites_ALPHA_2026_$m.xlsx"; copy("$DATA/$f","/tmp/$f"); msg($c->store(req(['entreprise'=>'kyntus'],"/tmp/$f"))); }
  $bid=DB::table('penalite_batches')->where('mois','2026-11')->value('id'); $items=[]; $N=['Photo jointe : conforme','Client rétabli le jour même','Boîtier déjà en mauvais état','Changement de boîtier planifié','Voisin non raccordé'];
  foreach(DB::table('penalite_rows')->where('batch_id',$bid)->get() as $r){ $x=mt_rand(0,9); if($x<4) $items[]=['id'=>$r->id,'statut'=>'contestable','note'=>$N[mt_rand(0,4)],'etat_final'=>$x<2?'accepte':null]; elseif($x<8) $items[]=['id'=>$r->id,'statut'=>'valide','note'=>'']; }
  $res=$c->bulkComment(req(['entreprise'=>'kyntus','items'=>$items])); echo substr($res->getContent(),0,400),"\n";
  foreach(array_keys(App\Http\Controllers\PenaliteController::SHEETS) as $s) for($m=1;$m<=11;$m++) DB::table('penalite_annual_entries')->insert(['entreprise'=>'kyntus','annee'=>2026,'mois'=>sprintf('%02d',$m),'fichier'=>$s,'montant'=>mt_rand(900,5200),'statut'=>$m<=9?'validee':'en_traitement','created_at'=>now(),'updated_at'=>now()]);
}
if ($step==='avant-import') { // pour la scène d'import : le fichier RACC n'est pas encore là
  $b=DB::table('export_batches')->where(['societe'=>'kyntus','type'=>'RACC'])->pluck('id'); DB::table('export_rows')->whereIn('export_batch_id',$b)->delete(); DB::table('export_batches')->whereIn('id',$b)->delete();
}
