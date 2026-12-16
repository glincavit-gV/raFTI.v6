<?php
// c62/c64 — run after normal RA initialization, with p003a loaded.
// require_once 'tests/_raDS_c62_test.php'; _raDS_test_c62();
// Does not register tests in the DB.
function _raDS_test_c62() { $pp = 'c62-test';
  global $RA;
  $cn__DS = '_raRES__acPD';
  $RA_prev = $RA;
  $src = $RA[RA_cn__DS][$cn__DS];
  $te = '_/ds/__/dst';
  $err_mix = 'p003a-4a-e3';
  $cases = [
    // id, main__bvPQ, rule__EXPR, te__EXPR, expected return, expected error prefix
    ['implicit', 'abcdef ghij', '_AS , _AD , _sUz', $te, '_aBC__acPD', ''],
    ['explicit', 'abcdef ghij', '_exM._AS , _exM._AD , _sUz', $te, '_aBC__acPD', ''],
    ['implicit-explicit', 'abcdef ghij', '_AA , _exM._AD , _sUz', $te, '', $err_mix],
    ['explicit-implicit', 'abcdef ghij', '_exM._AA , _AD , _sUz', $te, '', $err_mix],
    ['same-component', 'abcdef ghij', '_AS:_exM._AD , _ZZ , _sUz', $te, '', $err_mix],
    ['different-field', 'abcdef ghij', '_cxF._AS , _AD , _sUz', $te, '_aAB__acPD', ''],
    ['main-val', 'abcdef ghij', '_AS , _exV._AA , _sUz', $te, '_aVALUE__acPD', ''],
    ['dso-mixed', 'abcdef ghij', '_AS , _cxFO._AA , _sUz', $te . '/_/dso:_exM._AA', '', $err_mix],
    ['dso-explicit', 'abcdef ghij', '_exM._AS , _cxFO._AA , _sUz', $te . '/_/dso:_exM._AA', '_aRES__acPD_abcdef', ''],
    ['after-other-field', 'abcdef ghij', '_exM._AS:_cxF._AS , _AD , _sUz', $te, '', $err_mix],
    ['skip-explicit', 'abcdef ghij', '_exM._AS , _ZS:_exM._AD , _sUz', $te, '_aCD__acPD', ''],
    ['next-explicit', 'abcdef ghij', '_exM._AS , _ZA:_exM._AD , _sUz', $te, '_aGH__acPD', ''],
    ['initial-reset', 'abcdef ghij', '_ZZ , _exM._AD , _sUz', $te, '_AB__acPD', ''],
    ['reset-explicit', 'abcdef ghij', '_exM._AS , _ZZ:_exM._AD , _sUz', $te, '_aAB__acPD', ''],
    ['reset-mixed', 'abcdef ghij', '_AS , _ZZ:_exM._AD , _sUz', $te, '', $err_mix],
    ['reference', 'c62ref', '_exMM._AA , _exM._AA , _ssz', $te, '_firstsecond__acPD', ''],
    ['inverse-1', 'abcdef', '_ZZ , _IS , _zzz', $te, '_f__acPD', ''],
    ['inverse-2', 'abcdef', '_ZZ , _ID , _zzz', $te, '_ef__acPD', ''],
    ['inverse-3', 'abcdef', '_ZZ , _IT , _zzz', $te, '_def__acPD', ''],
    ['inverse-4', 'abcdef', '_ZZ , _IQ , _zzz', $te, '_cdef__acPD', ''],
  ];
  $errs = 0;
  try {
    $RA[RA_cn__DS]['c62ref'] = ['main__bvPQ' => 'First Second'];
    foreach ($cases as $case) {
      list($id, $main, $rule, $te__EXPR, $expected, $expected_err) = $case;
      $RA[RA_cn__DS][$cn__DS] = $src;
      $RA[RA_cn__DS][$cn__DS]['main__bvPQ'] = $main;
      $RA[RA_cn__DS][$cn__DS]['val__bvPQ'] = 'value';
      $RA[RA_cn__DS][$cn__DS]['cxN__DS'] = '_m0_RA';
      $RA[RA_cn__DS][$cn__DS]['cxF__EXPR'] = '_aR_RES';
      $RA[RA_cn__DS][$cn__DS]['rule__EXPR'] = $rule;
      $RA[RA_cn__DS][$cn__DS]['te__EXPR'] = $te__EXPR;
      $RA[RA_cn__DS][$cn__DS]['cn__TY'] = '__acPD';
      $RA[RA_log] = [];
      $RA[RA_ver_stop] = 1;
      $ret = $err = '';
      try {
        $ret = _raDS_trans($cn__DS, 1);
      } catch (Throwable $e) {
        $err = $e->getMessage();
        if (get_class($e) !== 'Exception') $err = get_class($e) . ': ' . $err;
      }
      $ok = (1 == 1
        && $ret === $expected
        && ($expected_err === '' ? $err === '' : strpos($err, $expected_err) === 0)
      );
      if (!$ok) $errs++;
      echo "$pp " . ($ok ? 'PASS' : 'FAIL') . " $id ret($ret) expected($expected) err($err)\n";
    }
  } finally {
    $RA = $RA_prev;
  }
  echo "$pp failed($errs) from(" . count($cases) . ")\n";
  return $errs;
}
