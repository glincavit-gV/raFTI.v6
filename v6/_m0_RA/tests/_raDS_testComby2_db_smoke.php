<?php
// Standalone integration test of the real generator/adapter, with fake DB and raDS.
// Place in v6/_m0_RA/tests or pass the absolute path to the current adapter as argv[1].
const RA_cn__DS = 0, RA_var = 1, RA_sql_stop = 2, RA_ver_stop = 3, RA_DS = 4, RA_log = 5;
const RA_sql = 6, RA_sq = 7, RA_seg__DS = 8, RA_du_src = 9, RA_du_sepNLINE = 10;
const RA_seg__DS_next = 1, DS_testComby_ID = 11, RA_sepALT = ' / ', RA_sepLIST = ' , ';
const RA_sepSTRUC = '.', RA_sepPART = '/', RA_sepOPTION = ':';
const RA_rule__EXPR_cnt = 3, RA_rule__EXPR_dsx = 0, RA_rule__EXPR_dsn = 1, RA_rule__EXPR_dsABR = 2;
$RA = [RA_cn__DS => ['_RA'=> ['cxN__DS'=>'_OM','rule__EXPR'=>'_ZZ , _AA , _UUU','te__EXPR'=>'_/dsn'], '_UUU'=>['cxN__DS'=>'_dsABR']], RA_var=>['ref'=>'@gV / test'], RA_sql_stop=>0, RA_ver_stop=>0, RA_DS=>['old'], RA_log=>[], RA_sql=>[], RA_sq=>[], RA_seg__DS=>['_logWDOG__arT'=>[0,4294967295]]];
foreach (['_AA','_AS','_ZZ'] as $op) $RA[RA_cn__DS][$op] = ['cxN__DS'=>'_tknNUM','cxF__EXPR'=>'_tknA + _numA:_altFUNC'];
function chk($ok,$msg) { if (!$ok) throw new RuntimeException($msg); }
class FakeStmt {
  private $v;
  function __construct($v) {$this->v=$v;}
  function fetchColumn(){return $this->v;}
  function closeCursor(){return true;}
}
function __get_table($t){return $t;}
function __get_cn__arP($t){chk($t === '_testComby2','Comby2 type'); return 222;}
$sqls=[]; $ids=[]; $n=0; $calls=0; $ret_ids=[]; $expected_cnt=18;
function db_query($s) {
  global $sqls,$ids,$n,$ret_ids;
  $sqls[]=$s;
  if (strpos($s,'SELECT @@autocommit')===0) return new FakeStmt(1);
  if (strpos($s,'SELECT _arT FROM')===0) return new FakeStmt(4294967294);
  if (strpos($s,'SELECT COALESCE')===0) return new FakeStmt(4294967295);
  if (preg_match('/^INSERT INTO (\w+) /',$s,$m)) {
    $ids[$m[1]]=($ids[$m[1]]??0)+1;
    if (strpos($s,' RETURNING ')!==false) {
      ++$n;
      if ($m[1]==='_logVER__acTG_test_raDS_srcRET') $ret_ids[]=$n;
      if ($m[1]==='_logVER__acTG_test') chk(strpos($s,'4294967294, 222, 12346')!==false,'type/seed saved');
      return new FakeStmt($n);
    }
  }
  return new FakeStmt(true);
}
function _raDS_trans($cn__DS,$testComby_ID=0) {
  global $RA,$calls,$ids,$sqls,$ret_ids,$expected_cnt;
  chk($ids['_logVER__acTG_test']===1,'one run');
  chk($ids['_logVER__acTG_test_raDS_src']===1,'one src');
  chk($ids['_logVER__acTG_test_raDS_srcRET']===$expected_cnt,'all ret before translation');
  chk($testComby_ID===$ret_ids[$calls],'correct ret ID');
  chk(strpos(end($sqls),'log__enZB = 5 WHERE _arID = '.$testComby_ID)!==false,'RUN before translation');
  $RA[RA_DS]=[DS_testComby_ID=>$testComby_ID];
  $calls++;
  if ($calls===2) { $RA[RA_log]=['p003a-4a-e2 token failed']; throw new Exception(end($RA[RA_log])); }
  if ($calls===3) trigger_error('PHP test warning', E_USER_WARNING);
  return "x'\\y";
}
require $argv[1] ?? dirname(__DIR__).'/_o004a_raCore__acPP_raDS_testComby.php';
$old=$RA[RA_cn__DS];
$sample=iterator_to_array(_raDS_testComby2(12346, ['_RA'], 3),false);
chk(count($sample)===6,'sample limit per slot');
chk($sample===iterator_to_array(_raDS_testComby2(12346, ['_RA'], 3),false),'seed replay');
$rec=iterator_to_array(_raDS_testComby_db(_raDS_testComby2(12346, ['_RA'], 0),_raDS_testComby_version()),false);
chk(count($rec)===18 && $calls===18,'full ordered pairs');
chk(array_column(array_column($rec,'ret'),'log__enZB')===array_merge([0,1,2],array_fill(0,15,0)),'statuses');
chk($rec[1]['ret']['log__arT']===4294967295 && $rec[2]['ret']['log__arT']===4294967294,'distinct WDOG IDs');
$pair_arr=[[],[]];
foreach ($rec as $r) {
  chk($r['ty']==='_testComby2' && $r['src__arID']===2 && $r['test__arID']===1,'metadata');
  $re=explode(RA_sepLIST,$r['ret']['rule__arDS']);
  chk($re[2]==='_UUU' && $r['ret']['te__arDS']==='_/dsn','no change abr/te');
  chk($re[1-$r['slot']]===($r['slot']===0?'_AA':'_ZZ'),'only one slot');
  $pair_arr[$r['slot']][]=$re[$r['slot']];
}
foreach ($pair_arr as $pairs) {
  chk(count(array_unique($pairs))===9,'unique ordered pairs');
  foreach (['_AA:_ZZ','_ZZ:_AA','_AA:_AA'] as $pair) chk(in_array($pair,$pairs,true),'order and repetition');
}
chk($RA[RA_cn__DS]===$old && $RA[RA_DS]===['old'] && $RA[RA_log]===[] && $RA[RA_sql_stop]===0,'state restored');
chk(strpos(implode("\n",$sqls),"X'78275c79'")!==false,'hex bytes');
echo "PASS: Comby2 18 ordered pairs, sample 6/replay, type/seed, pre-registration, ret IDs, statuses, WDOG, state.\n";
