<?php
// Standalone test with stub RA, not actual raDS. Run: php _raDS_testComby_smoke.php
const RA_cn__DS = 0, RA_DS = 1, RA_log = 2, RA_sql_stop = 3, RA_ver_stop = 4, RA_sql = 5, RA_sq = 6, RA_seg__DS = 7, RA_du_src = 8, RA_du_sepNLINE = 9;
const RA_sepLIST = ' , ', RA_sepOPTION = ':', RA_sepPART = '/', RA_sepSTRUC = '.';
const RA_rule__EXPR_cnt = 3, RA_rule__EXPR_dsx = 0, RA_rule__EXPR_dsn = 1, RA_rule__EXPR_dsABR = 2;
require_once __DIR__ . '/_raDS_testComby.php';
$RA = [RA_cn__DS => [
  '_AA' => ['cxN__DS' => '_tknNUM'], '_ZZ' => ['cxN__DS' => '_tknNUM'],
  '_cxF' => ['cxN__DS' => '_altTKN', 'cxF__EXPR' => 'cxF__EXPR:_altFUNC:__eraseInnOut'],
  '_zzz' => ['cxN__DS' => '_dsABR'], '_sUU' => ['cxN__DS' => '_dsABR'],
  '_RA' => ['cxN__DS' => '_OM', 'cxF__EXPR' => 'x', 'expl__bvKB' => 'Relate Assemblis', 'rule__EXPR' => '_AA , _cxF._AA , _zzz', 'te__EXPR' => 'ds'],
], RA_sql_stop => 0, RA_ver_stop => 0, RA_log => ['old log'], RA_sql => ['old sql'], RA_sq => ['old queue'], RA_seg__DS => ['old segment']];
function _raDS_trans($cn__DS) {
  global $RA;
  $RA[RA_DS] = ['mutated']; $RA[RA_log] = []; $RA[RA_sq] = []; $RA[RA_seg__DS] = [];
  $rule = $RA[RA_cn__DS][$cn__DS]['rule__EXPR'];
  if (strpos($rule, '_ZZ ,') === 0) throw new Exception('p003a-4a-e2 simulated raDS error');
  if (strpos($rule, '_ZZ:_ZZ') !== false) trigger_error('simulated warning', E_USER_WARNING);
  return $rule;
}
function chk($ok, $msg) { if (!$ok) throw new RuntimeException($msg); }
$old = $RA;
$a = iterator_to_array(_raDS_testComby1(123, ['_RA']));
chk(count($a) === 5, 'Comby1 count'); // 3 rules x 2 slots minus 2 originals, plus 1 ABR
foreach ($a as $case) {
  $old_re = explode(RA_sepLIST, $case['src']['rule__arDS']);
  $new_re = explode(RA_sepLIST, $case['rule__arDS']);
  chk(count(array_diff_assoc($old_re, $new_re)) === 1, 'exactly one component changes');
  chk($case['te__arDS'] === $case['src']['te__arDS'], 'template unchanged');
}
$b = iterator_to_array(_raDS_testComby2(123, ['_RA'], 0));
chk(count($b) === 18, 'ordered pairs including equal pairs');
chk(count(array_unique(array_column($b, 'rule__arDS'))) === 18, 'pairs distinct');
chk(in_array('_AA:_ZZ , _cxF._AA , _zzz', array_column($b, 'rule__arDS'), true), 'A:B');
chk(in_array('_ZZ:_AA , _cxF._AA , _zzz', array_column($b, 'rule__arDS'), true), 'B:A');
$s1 = iterator_to_array(_raDS_testComby2(123, ['_RA'], 4));
$s2 = iterator_to_array(_raDS_testComby2(123, ['_RA'], 4));
chk($s1 === $s2 && count($s1) === 8, 'seeded sample');
chk(count(array_unique(array_column($s1, 'rule__arDS'))) === 8, 'sample distinct');
$extra = iterator_to_array(_raDS_testComby1(123, ['_RA'], ['_cxF']));
chk(count($extra) === 7, 'extra source');
$out = iterator_to_array(_raDS_testComby_run($a));
chk(in_array(1, array_column(array_column($out, 'ret'), 'log__enZB'), true), 'raDS error captured');
chk($RA === $old, 'state restored after success and exception');
$out2 = iterator_to_array(_raDS_testComby_run($b));
chk(in_array(2, array_column(array_column($out2, 'ret'), 'log__enZB'), true), 'PHP warning captured');
chk($RA === $old, 'state restored after warning');
echo "PASS: Comby1=5, Comby2=18, sample=8, extra source=7; one-field mutation, ordered pairs, seed and state isolation.\n";
