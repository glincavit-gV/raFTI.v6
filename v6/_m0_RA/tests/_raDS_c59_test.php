<?php
// c59:c54 — run after normal RA initialization, with p003a loaded.
// Usage: require_once '/path/_raDS_c59_test.php'; _raDS_test_c59();
// No DB registration, no persistent change in the RA register.
function _raDS_test_c59() { $pp = 'c59-test';
  global $RA;
  $cn__DS = '_raRES__acPD';
  $RA_prev = $RA;
  $src = $RA[RA_cn__DS][$cn__DS];
  $cases = [
    // id, cxF__EXPR, rule__EXPR, expected return, expected error prefix
    ['original', '_aR_RES', '_cxNO._AA , _cxFO._AA , _sUz', '_raRES__acPD', ''],
    ['3536/4253', '_aR_RES', '_cxF._AS , _cxFO._AA , _sUz', '_aRES__acPD', ''],
    ['same-src', '_aR_RES', '_cxF._AS , _cxF._AA , _sUz', '_aRRES__acPD', ''],
    ['reverse', '_aR_RES', '_cxFO._AS , _cxF._AA , _sUz', '_rARRES__acPD', ''],
    ['cxN-to-cxNO', '_aR_RES', '_cxN._AS , _cxNO._AA , _sUz', '_mRA__acPD', ''],
    ['cxF-to-cxFT', '_aR__RES', '_cxF._AS , _cxFT._AA , _sUz', '_aRES__acPD', ''],
    ['skip', '_aR_RES', '_cxF._AS , _ZS:_cxF._AA , _sUz', '_aRES__acPD', ''],
    ['reset', '_aR_RES', '_cxF._AS , _ZZ:_cxF._AA , _sUz', '_aARRES__acPD', ''],
    ['exhausted', '_aR_RES', '_cxFO._AA , _cxF._AA , _sUz', '', 'p003a-4a-e2'],
  ];
  $errs = 0;
  try {
    foreach ($cases as $case) {
      list($id, $cxF, $rule, $expected, $expected_err) = $case;
      $RA[RA_cn__DS][$cn__DS] = $src;
      $RA[RA_cn__DS][$cn__DS]['cxN__DS'] = '_m0_RA';
      $RA[RA_cn__DS][$cn__DS]['cxF__EXPR'] = $cxF;
      $RA[RA_cn__DS][$cn__DS]['rule__EXPR'] = $rule;
      $RA[RA_cn__DS][$cn__DS]['te__EXPR'] = '_/ds/__/dst';
      $RA[RA_cn__DS][$cn__DS]['cn__TY'] = '__acPD';
      $RA[RA_log] = [];
      $RA[RA_ver_stop] = 1;
      $ret = $err = '';
      try {
        $ret = _raDS_trans($cn__DS, 1);
      } catch (Throwable $e) {
        $err = $e->getMessage();
        $err_cls = get_class($e);
        if ($err_cls !== 'Exception') $err = $err_cls . ': ' . $err;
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
