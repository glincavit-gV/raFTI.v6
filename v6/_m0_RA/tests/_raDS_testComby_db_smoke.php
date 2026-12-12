<?php
// Standalone fake DB/interpreter; does NOT exercise MariaDB or real raDS.
const RA_cn__DS = 0, RA_var = 1, RA_sql_stop = 2, RA_ver_stop = 3, RA_DS = 4, RA_log = 5;
const RA_sql = 6, RA_sq = 7, RA_seg__DS = 8, RA_du_src = 9, RA_du_sepNLINE = 10;
const RA_seg__DS_next = 1, DS_testComby_ID = 11, RA_sepALT = ' / ', RA_sepLIST = ' , ';
const RA_sepSTRUC = '.', RA_sepPART = '/', RA_sepOPTION = ':';
const RA_rule__EXPR_cnt = 3, RA_rule__EXPR_dsx = 0, RA_rule__EXPR_dsn = 1, RA_rule__EXPR_dsABR = 2;
$RA = [RA_cn__DS => ['_RA'=> ['rule__EXPR'=>'_AA , _AA , _zzz','te__EXPR'=>'ds'], '_testComby1'=>[]], RA_var=>['ref'=>'@gV / test'], RA_sql_stop=>0, RA_ver_stop=>0, RA_DS=>['old'], RA_log=>[], RA_sql=>[], RA_sq=>[], RA_seg__DS=>['_logWDOG__arT'=>[0,4294967295]]];
function chk($ok,$msg) { if (!$ok) throw new RuntimeException($msg); }
class FakeStmt {
  private $v;
  function __construct($v) {$this->v=$v;}
  function fetchColumn(){return $this->v;}
  function closeCursor(){return true;}
}
function __get_table($t){return $t;}
function __get_cn__arP($t){return 123;}
$sqls=[]; $ids=[]; $n=0; $calls=0;
function db_query($s) {
  global $sqls,$ids,$n,$calls;
  $sqls[]=$s;
  if (strpos($s,'SELECT @@autocommit')===0) return new FakeStmt(1);
  if (strpos($s,'SELECT _arT FROM')===0) return new FakeStmt(4294967294);
  if (strpos($s,'SELECT COALESCE')===0) return new FakeStmt(4294967295);
  if (preg_match('/^INSERT INTO (\w+) /',$s,$m)) {
    $ids[$m[1]]=($ids[$m[1]]??0)+1;
    if (strpos($s,' RETURNING ')!==false) return new FakeStmt(++$n);
  }
  return new FakeStmt(true);
}
function _raDS_trans($cn__DS,$testComby_ID=0) {
  global $RA,$calls,$ids,$sqls;
  chk($ids['_logVER__acTG_test']===1,'run before translation');
  chk($ids['_logVER__acTG_test_raDS_src']===1,'one src per object');
  chk($ids['_logVER__acTG_test_raDS_srcRET']===3,'all ret before translation');
  chk($testComby_ID===3+$calls,'expected ret ID');
  chk(strpos(end($sqls),'log__enZB = 5 WHERE _arID = '.$testComby_ID)!==false,'RUN before translation');
  $RA[RA_DS]=[DS_testComby_ID=>$testComby_ID];
  $calls++;
  if ($calls===2) { $RA[RA_log]=['p003a-4a-e2 token failed']; throw new Exception(end($RA[RA_log])); }
  if ($calls===3) trigger_error('PHP test warning', E_USER_WARNING);
  return "x'\\y";
}
require dirname(__DIR__).'/_o004a_raCore__acPP_raDS_testComby.php';
$base=['ty'=>'_testComby1','seed__nuDB'=>123,'src'=>['obj__arDS'=>'_RA','cxN__arDS'=>'_OM','cxF__arDS'=>'','expl__bvKB'=>'RA','rule__arDS'=>'_AA , _AA , _zzz','te__arDS'=>'ds','val__bvPQ'=>''],'_obj'=>$RA[RA_cn__DS]['_RA'],'te__arDS'=>'ds'];
$cases=[]; foreach (['_AT','_CD','_AS'] as $op) {$cases[]=$base+['rule__arDS'=>"$op , _AA , _zzz"];}
$old=$RA[RA_cn__DS];
$rec=iterator_to_array(_raDS_testComby_db($cases,_raDS_testComby_version()),false);
chk(array_column(array_column($rec,'ret'),'log__enZB')===[0,1,2],'success and both errors classified');
chk($rec[1]['ret']['log__arT']===4294967295 && $rec[2]['ret']['log__arT']===4294967294,'distinct WDOG IDs');
chk($RA[RA_cn__DS]===$old && $RA[RA_DS]===['old'] && $RA[RA_log]===[] && $RA[RA_sql_stop]===0,'restore state');
chk($RA[RA_seg__DS]['_logWDOG__arT'][RA_seg__DS_next]===4294967293,'persisted counter not rolled back');
chk(strpos(implode("\n",$sqls),"X'78275c79'")!==false,'raw bytes represented by hex');
chk($calls===3,'all cases executed');
echo "PASS: pre-registration, source sharing, ID, status, WDOG, error classification, byte escaping, state.\n";
