<?php
// Prototype for _RA.v1.3.11 / _raDS.v1.4. Include after RA bootstrap.
// Generators and dry run unchanged; _raDS_testComby_db() registers and persists a run.

function __raDS_testComby_catalog(array $obj_arr, array $src_tkn_arr) { $pp = 'p004a-test-1';
  global $RA;
  $op_arr = $abr_arr = $rule_arr = $obj_all = [];
  foreach ($RA[RA_cn__DS] as $cn__DS => $cn_arr) {
    if (($cn_arr['cxN__DS'] ?? '') == '_tknNUM' && strpos($cn_arr['cxF__EXPR'], '_altFUNC') !== false) $op_arr[$cn__DS] = 1;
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

function __raDS_testComby_getOBJ($seed) {
  global $RA;
  mt_srand($seed);
  $table = __get_table('_raCore__arPD_DS');
  $max__arP = $RA[RA_cn__DS]['c0']['cn__arP'];
  $rows = db_query("SELECT _arDS from $table where cn__arP < $max__arP order by cn__arP")->fetchAll(\PDO::FETCH_COLUMN);
  $max__i = count($rows) - 1;
  $obj_arr = [];
  for ($i = 0; $i < DS_testComby_obj_cnt; $i++) $obj_arr[] = $rows[mt_rand(0, $max__i)];
  return $obj_arr;
}

function _raDS_testComby1($seed = 0, array $obj_arr = [], array $src_tkn_arr = []) { $pp = 'p004a-test-3';
  global $RA;
  if (!$seed) $seed = random_int(1, 2147483647);
  if (!$obj_arr) $obj_arr = __raDS_testComby_getOBJ($seed);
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
  if (!$obj_arr) $obj_arr = __raDS_testComby_getOBJ($seed);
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

function __raDS_testComby_trans(array $case, $testComby_ID = 0) { $pp = 'p004a-test-6';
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
  $log_arr = [];
  $log__enZB = 0;
  // One exception boundary per test. No exception handling in the elementary rules.
  set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) return false;
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
  }, E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE | E_RECOVERABLE_ERROR);
  try {
    $new__arDS = _raDS_trans($cn__DS, $testComby_ID);
  } catch (Throwable $e) {
    $log_msg = $e->getMessage();
    $log__enZB = ($e instanceof PDOException ? 3 : (get_class($e) == 'Exception' && strpos($log_msg, 'p003a-') === 0 ? 1 : 2));
    $log_arr = $RA[RA_log];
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
    'log__enZB' => $log__enZB,
  ];
  $case['assessed'] = false; // separate from log__enZB; do not insert into current schema
  $case['log_msg'] = $log_msg;
  $case['log_arr'] = $log_arr;
  return $case;
}

function _raDS_testComby_run(iterable $cases) { $pp = 'p004a-test-7';
  foreach ($cases as $case) yield __raDS_testComby_trans($case);
}

// Persistence layer. log__enZB: 4 = WAIT, 5 = RUN; 0..3 retain their original meanings.
// No use of RA SQL queues. The complete plan is persisted before the first translation.
function __raDS_testComby_sqlSTR($val) { $pp = 'p004a-db-1';
  return "X'" . bin2hex((string) $val) . "'";
}

function __raDS_testComby_sql($sql) { $pp = 'p004a-db-2';
  $ret = db_query($sql);
  if ($ret === false) throw new RuntimeException("$pp SQL returned false: $sql");
  return $ret;
}

function __raDS_testComby_insert($table, array $row, $id_fld = '_arID') { $pp = 'p004a-db-3';
  $flds = implode(', ', array_keys($row));
  $vals = [];
  foreach ($row as $val) $vals[] = ($val === null ? 'NULL' : (is_int($val) ? (string) $val : __raDS_testComby_sqlSTR($val)));
  $sql = "INSERT INTO $table ($flds) VALUES (" . implode(', ', $vals) . ")";
  if ($id_fld === '') {
    __raDS_testComby_sql($sql);
    return 0;
  }
  $stmt = __raDS_testComby_sql("$sql RETURNING $id_fld");
  $id = (int) $stmt->fetchColumn();
  $stmt->closeCursor();
  if (!$id) throw new RuntimeException("$pp Missing returned ID from $table");
  return $id;
}

function _raDS_testComby_version($major = 4294967295, $minor = 4294967295) { $pp = 'p004a-db-4';
  global $RA;  
  $table = __get_table('_logVER__arT');
  $ref = __raDS_testComby_sqlSTR($RA[RA_var]['ref'] . RA_sepALT . '_raDS');
  $stmt = __raDS_testComby_sql(
    "SELECT _arT FROM $table
      WHERE 1 = 1
        and ref__svPQ = $ref
        AND major__nuDB <= $major
        AND minor__nuDB <= $minor
      order by major__nuDB DESC, minor__nuDB DESC
      limit 1
  ");
  $cn__VER = (int) $stmt->fetchColumn();
  $stmt->closeCursor();
  if (!$cn__VER) throw new RuntimeException("$pp Register the local _raDS version $major.$minor first (duv)");
  return $cn__VER;
}

function __raDS_testComby_db_log($ret__arID, array $log_arr, $log_msg) { $pp = 'p004a-db-5';
  global $RA;
  // One watchdog parent per failed case. Reuse RA's descending tertiary key allocator.
  // Intended for the current single writer/debugging session, as in __format_SQL().
  $seg = '_logWDOG__arT';
  $table = __get_table($seg);
  $table_det = __get_table('_logWDOG__acTG');
  $parts = [];
  foreach (array_merge($log_arr, [$log_msg]) as $msg) {
    $msg = (string) $msg;
    if ($msg === '') continue;
    if (!preg_match('//u', $msg)) $msg = 'HEX: ' . bin2hex($msg);
    preg_match_all('/.{1,900}/us', $msg, $matches);
    foreach ($matches[0] as $part) $parts[] = $part;
  }
  if (!$parts) $parts[] = 'No diagnostic text';
  $stmt = __raDS_testComby_sql("SELECT COALESCE(MIN(_arT) - 1, 4294967295) FROM $table");
  $next = (int) $stmt->fetchColumn();
  $stmt->closeCursor();
  $cn__arT = min($next, $RA[RA_seg__DS][$seg][RA_seg__DS_next]);
  if ($cn__arT <= 0) throw new RuntimeException("$pp Watchdog segment exhausted");
  __raDS_testComby_insert($table, [
    '_arT' => $cn__arT, 'ref__svPQ' => $RA[RA_var]['ref'], 'fcc__svQB' => $pp,
    'expl__svKB' => "Comby srcRET($ret__arID): " . $parts[0], '_cnt__nuDB' => count($parts) + 1,
  ], '');
  $RA[RA_seg__DS][$seg][RA_seg__DS_next] = $cn__arT - 1;
  foreach ($parts as $i => $msg) {
    __raDS_testComby_insert($table_det, ['cn__arT' => $cn__arT, '_cnt__nuDB' => $i + 1, 'expl__svKQ' => $msg], '');
  }
  return $cn__arT;
}

function _raDS_testComby_db(iterable $cases, $cn__VER) { $pp = 'p004a-db-6';
  global $RA;
  $cn__VER = (int) $cn__VER;
  if (!$cn__VER) throw new InvalidArgumentException("$pp Missing cn__VER");
  if ($RA[RA_sql_stop] || !empty($RA[RA_sql]) || !empty($RA[RA_sq])) throw new RuntimeException("$pp SQL stopped or queued; finish bootstrap first");
  $stmt = __raDS_testComby_sql('SELECT @@autocommit AND NOT @@in_transaction');
  $is_autocommit = (int) $stmt->fetchColumn();
  $stmt->closeCursor();
  if (!$is_autocommit) throw new RuntimeException("$pp Run outside a transaction with autocommit=1");
  $table_test = __get_table('_logVER__acTG_test');
  $table_src = __get_table('_logVER__acTG_test_raDS_src');
  $table_ret = __get_table('_logVER__acTG_test_raDS_srcRET');
  $test__arID = 0;
  $jobs = $src_arr = [];
  // Phase 1: one test, one src per object, one srcRET per mutation. All committed.
  foreach ($cases as $case) {
    if (!$test__arID) {
      $ty = $case['ty'];
      $seed = (int) $case['seed__nuDB'];
      $test__arID = __raDS_testComby_insert($table_test, [
        'cn__VER' => $cn__VER, 'cn__tyTest' => (int) __get_cn__arP($ty), 'seed__nuDB' => $seed,
      ]);
    }
    if ($case['ty'] != $ty || (int) $case['seed__nuDB'] != $seed) throw new InvalidArgumentException("$pp Mixed type or seed in one run");
    $cn__DS = $case['src']['obj__arDS'];
    foreach ($case['src'] as $fld => $val) {
      if (strlen((string) $val) > ($fld == 'expl__bvKB' ? 1024 : 128)) throw new RuntimeException("$pp Source field too long: $cn__DS.$fld");
    }
    if (strlen($case['rule__arDS']) > 128 || strlen($case['te__arDS']) > 128) throw new RuntimeException("$pp Mutated rule/template too long: $cn__DS");
    if (!isset($src_arr[$cn__DS])) {
      $src__arID = __raDS_testComby_insert($table_src, ['test__arID' => $test__arID] + $case['src']);
      $src_arr[$cn__DS] = ['id' => $src__arID, 'src' => $case['src']];
    } elseif ($src_arr[$cn__DS]['src'] !== $case['src']) throw new InvalidArgumentException("$pp Changed source object($cn__DS)");
    $src__arID = $src_arr[$cn__DS]['id'];
    $ret__arID = __raDS_testComby_insert($table_ret, [
      'src__arID' => $src__arID, 'new__arDS' => '', 'rule__arDS' => $case['rule__arDS'], 'te__arDS' => $case['te__arDS'],
      'log__enZB' => 4, 'log__arT' => null,
    ]);
    $jobs[] = [$ret__arID, $src__arID, $case];
  }
  // Phase 2: each case already has a durable ID. A fatal stop leaves 5 for the current case, 4 for the rest.
  foreach ($jobs as list($ret__arID, $src__arID, $case)) {
    __raDS_testComby_sql("UPDATE $table_ret SET log__enZB = 5 WHERE _arID = $ret__arID");
    $rec = __raDS_testComby_trans($case, $ret__arID);
    $log__enZB = (int) $rec['ret']['log__enZB'];
    $new__arDS = __raDS_testComby_sqlSTR($rec['ret']['new__arDS']);
    $log__arT = null;
    // __check_err leaves RA_log for the adapter in test mode. PHP errors also arrive here.
    if ($log__enZB) $log__arT = __raDS_testComby_db_log($ret__arID, $rec['log_arr'], $rec['log_msg']);
    $log_sql = ($log__arT === null ? 'NULL' : $log__arT);
    try {
      if (strlen($rec['ret']['new__arDS']) > 128) throw new RuntimeException("$pp new__arDS exceeds VARBINARY(128)");
      __raDS_testComby_sql("UPDATE $table_ret SET new__arDS = $new__arDS, log__enZB = $log__enZB, log__arT = $log_sql WHERE _arID = $ret__arID");
    } catch (Throwable $e) {
      // For instance, generated designation exceeds the VARBINARY capacity. Retain it in diagnostics.
      $log__enZB = 3;
      $log__arT = __raDS_testComby_db_log($ret__arID, array_merge($rec['log_arr'], [$rec['log_msg'], 'new__arDS = ' . $rec['ret']['new__arDS']]), $e->getMessage());
      __raDS_testComby_sql("UPDATE $table_ret SET log__enZB = 3, log__arT = $log__arT WHERE _arID = $ret__arID");
      $rec['log_msg'] = $e->getMessage();
    }
    $rec['ret']['log__enZB'] = $log__enZB;
    $rec['ret']['log__arT'] = $log__arT;
    $rec['test__arID'] = $test__arID;
    $rec['src__arID'] = $src__arID;
    $rec['ret__arID'] = $ret__arID;
    yield $rec;
  }
}
