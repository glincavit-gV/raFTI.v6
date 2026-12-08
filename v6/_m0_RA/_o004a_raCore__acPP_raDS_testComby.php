<?php
// Prototype for _RA.v1.3.11 / _raDS.v1.4. Include after RA bootstrap.
// No DB writes. The caller owns run IDs, persistence, and review of results.

function __raDS_testComby_catalog(array $obj_arr, array $src_tkn_arr) { $pp = 'p004a-test-1';
  global $RA;
  $op_arr = $abr_arr = $rule_arr = $obj_all = [];
  foreach ($RA[RA_cn__DS] as $cn__DS => $cn_arr) {
    if (($cn_arr['cxN__DS'] ?? '') == '_tknNUM') $op_arr[$cn__DS] = 1;
    if (($cn_arr['cxN__DS'] ?? '') == '_dsABR') $abr_arr[$cn__DS] = 1;
    if (1 == 1
        && isset($cn_arr['rule__EXPR'], $cn_arr['te__EXPR'])
        && count(explode(RA_sepLIST, $cn_arr['rule__EXPR'])) == RA_rule__EXPR_cnt
        && $cn_arr['te__EXPR'] !== ''
    ) $obj_all[$cn__DS] = $cn_arr;
  }
  $rule_arr = $op_arr;
  // Already used compound rules are a better initial corpus than all _altTKN.
  foreach ($obj_all as $cn_arr) {
    $re_arr = explode(RA_sepLIST, $cn_arr['rule__EXPR']);
    $parts = array_merge(explode(RA_sepOPTION, $re_arr[RA_rule__EXPR_dsx]), explode(RA_sepOPTION, $re_arr[RA_rule__EXPR_dsn]));
    foreach (explode(RA_sepPART, $cn_arr['te__EXPR']) as $te_el) {
      $te_opt = explode(RA_sepOPTION, $te_el);
      if ($te_opt[0] == 'dso') $parts = array_merge($parts, array_slice($te_opt, 1));
    }
    foreach ($parts as $rule_el) {
      $sub = explode(RA_sepSTRUC, $rule_el);
      if (1 == 1
          && count($sub) == 2
          && isset($op_arr[$sub[1]])
          && in_array($RA[RA_cn__DS][$sub[0]]['cxN__DS'] ?? '', ['_altTKN', '_tknNUM'], true)
      ) $rule_arr[$rule_el] = 1;
    }
  }
  // Only explicitly requested additional source qualifiers. The caller selects them.
  foreach ($src_tkn_arr as $src_tkn) {
    if (($RA[RA_cn__DS][$src_tkn]['cxN__DS'] ?? '') != '_altTKN') throw new InvalidArgumentException("$pp Bad source($src_tkn)");
    $src_fld = explode(RA_sepOPTION, $RA[RA_cn__DS][$src_tkn]['cxF__EXPR'] ?? '')[0];
    if (!in_array($src_fld, ['main__bvPQ', 'val__bvPQ', 'cxN__DS', 'cxF__EXPR'], true)) {
      throw new InvalidArgumentException("$pp Not a source field($src_tkn): $src_fld");
    }
    foreach ($op_arr as $op => $dummy) $rule_arr[$src_tkn . RA_sepSTRUC . $op] = 1;
  }
  if ($obj_arr) {
    $objs = [];
    foreach ($obj_arr as $cn__DS) {
      if (!isset($obj_all[$cn__DS])) throw new InvalidArgumentException("$pp Bad test object($cn__DS)");
      $objs[$cn__DS] = $obj_all[$cn__DS];
    }
  } else $objs = $obj_all;
  ksort($objs, SORT_STRING);
  $rules = array_keys($rule_arr);
  $abrs = array_keys($abr_arr);
  sort($rules, SORT_STRING);
  sort($abrs, SORT_STRING);
  return [$objs, $rules, $abrs];
}

function __raDS_testComby_case($ty, $seed, $cn__DS, array $cn_arr, array $re_arr, $slot, $new_rule) { $pp = 'p004a-test-2';
  $re_arr[$slot] = $new_rule;
  return [
    'ty' => $ty, 'seed__nuDB' => $seed, 'slot' => $slot,
    'src' => [
      'obj__arDS' => $cn__DS,
      'cxN__arDS' => $cn_arr['cxN__DS'] ?? '',
      'cxF__arDS' => $cn_arr['cxF__EXPR'] ?? '',
      'expl__bvKB' => $cn_arr['expl__bvKB'] ?? '',
      'rule__arDS' => $cn_arr['rule__EXPR'],
      'te__arDS' => $cn_arr['te__EXPR'],
      'val__bvPQ' => $cn_arr['val__bvPQ'] ?? '',
    ],
    'rule__arDS' => implode(RA_sepLIST, $re_arr),
    'te__arDS' => $cn_arr['te__EXPR'],
    '_obj' => $cn_arr,
  ];
}

function _raDS_testComby1($seed = 0, array $obj_arr = [], array $src_tkn_arr = []) { $pp = 'p004a-test-3';
  if (!$seed) $seed = random_int(1, 2147483647);
  list($objs, $rules, $abrs) = __raDS_testComby_catalog($obj_arr, $src_tkn_arr);
  foreach ($objs as $cn__DS => $cn_arr) {
    $re_arr = explode(RA_sepLIST, $cn_arr['rule__EXPR']);
    foreach ([RA_rule__EXPR_dsx, RA_rule__EXPR_dsn, RA_rule__EXPR_dsABR] as $slot) {
      $variants = ($slot == RA_rule__EXPR_dsABR ? $abrs : $rules);
      foreach ($variants as $rule_el) {
        if ($re_arr[$slot] === $rule_el) continue; // baseline is tested separately
        yield __raDS_testComby_case('_testComby1', $seed, $cn__DS, $cn_arr, $re_arr, $slot, $rule_el);
      }
    }
  }
}

function __raDS_testComby_indexes($cnt, $limit, $seed, $scope) { $pp = 'p004a-test-4';
  if ($limit < 0) throw new InvalidArgumentException("$pp Negative limit");
  if (!$limit || $limit >= $cnt) {
    for ($i = 0; $i < $cnt; $i++) yield $i;
  } else {
    // Floyd selection, without materializing the pair space or touching mt_rand().
    // Hash-derived draws are deterministic engineering samples, not a statistical claim.
    $used = [];
    for ($i = $cnt - $limit; $i < $cnt; $i++) {
      $rnd = (int) hexdec(substr(hash('sha256', "$seed:$scope:$i"), 0, 7));
      $j = $rnd % ($i + 1);
      $j = (isset($used[$j]) ? $i : $j);
      $used[$j] = 1;
      yield $j;
    }
  }
}

function _raDS_testComby2($seed = 0, array $obj_arr = [], $limit = 32, array $src_tkn_arr = []) { $pp = 'p004a-test-5';
  if ($limit < 0) throw new InvalidArgumentException("$pp Negative limit");
  if (!$seed) $seed = random_int(1, 2147483647);
  list($objs, $rules, $abrs) = __raDS_testComby_catalog($obj_arr, $src_tkn_arr);
  $cnt = count($rules);
  if (!$cnt) return;
  foreach ($objs as $cn__DS => $cn_arr) {
    $re_arr = explode(RA_sepLIST, $cn_arr['rule__EXPR']);
    foreach ([RA_rule__EXPR_dsx, RA_rule__EXPR_dsn] as $slot) {
      foreach (__raDS_testComby_indexes($cnt * $cnt, $limit, $seed, "$cn__DS:$slot") as $i) {
        $rule_el = $rules[intdiv($i, $cnt)] . RA_sepOPTION . $rules[$i % $cnt];
        if ($re_arr[$slot] === $rule_el) continue;
        yield __raDS_testComby_case('_testComby2', $seed, $cn__DS, $cn_arr, $re_arr, $slot, $rule_el);
      }
    }
  }
}

function __raDS_testComby_trans(array $case) { $pp = 'p004a-test-6';
  global $RA;
  $cn__DS = $case['src']['obj__arDS'];
  if (!isset($RA[RA_cn__DS][$cn__DS])) throw new InvalidArgumentException("$pp Missing object($cn__DS)");
  $obj_old = $RA[RA_cn__DS][$cn__DS];
  $keys = [RA_DS, RA_log, RA_sql_stop, RA_ver_stop, RA_sql, RA_sq, RA_seg__DS, RA_du_src, RA_du_sepNLINE];
  $saved = [];
  foreach ($keys as $key) if (array_key_exists($key, $RA)) $saved[$key] = $RA[$key];
  $RA[RA_cn__DS][$cn__DS] = $case['_obj'];
  $RA[RA_cn__DS][$cn__DS]['rule__EXPR'] = $case['rule__arDS'];
  $RA[RA_cn__DS][$cn__DS]['te__EXPR'] = $case['te__arDS'];
  $RA[RA_sql_stop] = $RA[RA_ver_stop] = 1;
  $RA[RA_log] = $RA[RA_sql] = $RA[RA_sq] = [];
  $new__arDS = $log_msg = '';
  $log__nuZB = 0;
  // One exception boundary per test. No exception handling in the elementary rules.
  set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) return false;
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
  }, E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE | E_RECOVERABLE_ERROR);
  try {
    $new__arDS = _raDS_trans($cn__DS);
  } catch (Throwable $e) {
    $log_msg = $e->getMessage();
    $log__nuZB = (get_class($e) == 'Exception' && strpos($log_msg, 'p004a-') === 0 ? 1 : 2);
    $log_msg .= "\n" . $e->getFile() . ':' . $e->getLine();
  } finally {
    restore_error_handler();
    $RA[RA_cn__DS][$cn__DS] = $obj_old;
    foreach ($keys as $key) {
      if (array_key_exists($key, $saved)) $RA[$key] = $saved[$key];
      else unset($RA[$key]);
    }
  }
  unset($case['_obj']);
  $case['ret'] = [
    'new__arDS' => $new__arDS,
    'rule__arDS' => $case['rule__arDS'],
    'te__arDS' => $case['te__arDS'],
    'log__arT' => null, // DB adapter links watchdog record if it persists a message
    'log__nuZB' => $log__nuZB,
  ];
  $case['assessed'] = false; // separate from log__nuZB; do not insert into current schema
  $case['log_msg'] = $log_msg;
  return $case;
}

function _raDS_testComby_run(iterable $cases) { $pp = 'p004a-test-7';
  foreach ($cases as $case) yield __raDS_testComby_trans($case);
}
