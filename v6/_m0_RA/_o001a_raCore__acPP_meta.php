<?php
global $RA;
const RA_cn__DS = 0;
const RA_sql = 1;
const RA_sql_stop = 2;
const RA_sq = 3;
const RA_db = 4;
const RA_curDB = 5;
const RA_seg__arP = 6;
const RA_seg__DS = 7;
const RA_EXPR__arP = 8;
const RA_tables = 9;
const RA__tySEP = 10;
const RA_var = 11;
const RA_log = 12;
const RA_DS = 13;
const RA_ver_stop = 14;
const RA_du_sepNLINE = 15;
const RA_du_src = 16;
const RA_en_val = 17;
const RA_dst = 18;

const RA_table_fields = 19;
const RA_fields_desc = 20;
const RA_fields_constraints = 21;
const RA_c_keys = 22;
const RA_fields_keys = 23;
const RA_fields_keys_M = 24;

$RA[RA_sql_stop] = 0;
$RA[RA_ver_stop] = 0;

const DS_arr = 0;
const DS_arr_cnt = 1;
const DS_ini_cnt = 2;
const DS_arr_i = 3;
const DS_tkn_cnt = 4;
const DS_tkn_i = 5;
const DS_tkn_add = 6;
const DS_cn__DS = 7;
const DS_ruleFLD = 8;
const DS_FLD = 9;
const DS_TKN_arr = 10;
const DS_TKN_FLD = 11;
const DS_testComby_ID = 12;
const DS_main_src_explicit = 13;

const DS_testComby_obj_cnt = 200;
const DS_testComby_rule_cnt = 200;

const DS_ret_dst = 0;
const DS_ret_dso = 1;
const DS_ret_dson = 2;
const DS_ret_sep = 3;
const DS_ret_dsx = 4;
const DS_ret_dsn = 5;
const DS_ret_fcc = 6;

const RA_rule__EXPR_cnt = 3;
const RA_rule__EXPR_dsx = 0;
const RA_rule__EXPR_dsn = 1;
const RA_rule__EXPR_dsABR = 2;

const RA_dsABR_dsx = 0;
const RA_dsABR_dsn = 1;
const RA_dsABR_rest = 2;

const RA_seg__DS_start = 0;
const RA_seg__DS_next = 1;
const RA_seg__DS_arP = 2;

const RA_tables_hieSHE = 0;
const RA_tables_flds_str = 1;
const RA_tables_flds_desc = 2;
const RA_desc__isKR = 0;
const RA_desc__isSTR = 1;
const RA_desc__isNULL = 2;
const RA_desc__isEXPR = 3;
const RA_desc__srcName = 4;

const RA_sql_cnt = 0;
const RA_sql_str = 1;
const RA_ref_max = 10;
const RA_col_max = 100;
const RA_sql_max = 1000;

const RA_sepCN = "_";
const RA_sepTY = "__";
const RA_sepADD = " + ";
const RA_sepADD_Q = " \\+ ";
const RA_sepMINUS = " - ";
const RA_sepFIXE = "-";
const RA_sepMULT = " * ";
const RA_sepMULT_Q = " \\* ";
const RA_sepVALUE = " : ";
const RA_sepOPTION = ":";
const RA_sepBACK = " :: ";
const RA_sepLIST = " , ";
const RA_sepLIST_T = ",";
const RA_sepALT = " / ";
const RA_sepALT_Q = " \\/ ";
const RA_sepPART = "/";
const RA_sepPART_Q = "\\/";
const RA_sepREM = " -- ";
const RA_sepPER = "@";
const RA_sepLOC = "#";
const RA_sepCO = "&";
const RA_sepWORD = "\\W+";
const RA_sepSPACE = "\\s+";
const RA_sepSTRUC = ".";
const RA_sepSTRUC_Q = "\\.";
const RA_sepPHP = "\$";
const RA_sepNLINE = "\n";
const RA_sepNONE = "###";
const RA_sep0 = "0";

$RA[RA__tySEP]['RA_sepCN'] = RA_sepCN;
$RA[RA__tySEP]['RA_sepTY'] = RA_sepTY;
$RA[RA__tySEP]['RA_sepADD'] = RA_sepADD;
$RA[RA__tySEP]['RA_sepADD_Q'] = RA_sepADD_Q;
$RA[RA__tySEP]['RA_sepMINUS'] = RA_sepMINUS;
$RA[RA__tySEP]['RA_sepFIXE'] = RA_sepFIXE;
$RA[RA__tySEP]['RA_sepMULT'] = RA_sepMULT;
$RA[RA__tySEP]['RA_sepMULT_Q'] = RA_sepMULT_Q;
$RA[RA__tySEP]['RA_sepVALUE'] = RA_sepVALUE;
$RA[RA__tySEP]['RA_sepOPTION'] = RA_sepOPTION;
$RA[RA__tySEP]['RA_sepBACK'] = RA_sepBACK;
$RA[RA__tySEP]['RA_sepLIST'] = RA_sepLIST;
$RA[RA__tySEP]['RA_sepALT'] = RA_sepALT;
$RA[RA__tySEP]['RA_sepALT_Q'] = RA_sepALT_Q;
$RA[RA__tySEP]['RA_sepPART'] = RA_sepPART;
$RA[RA__tySEP]['RA_sepPART_Q'] = RA_sepPART_Q;
$RA[RA__tySEP]['RA_sepREM'] = RA_sepREM;
$RA[RA__tySEP]['RA_sepPER'] = RA_sepPER;
$RA[RA__tySEP]['RA_sepLOC'] = RA_sepLOC;
$RA[RA__tySEP]['RA_sepCO'] = RA_sepCO;
$RA[RA__tySEP]['RA_sepWORD'] = RA_sepWORD;
$RA[RA__tySEP]['RA_sepSPACE'] = RA_sepSPACE;
$RA[RA__tySEP]['RA_sepSTRUC'] = RA_sepSTRUC;
$RA[RA__tySEP]['RA_sepSTRUC_Q'] = RA_sepSTRUC_Q;
$RA[RA__tySEP]['RA_sepPHP'] = RA_sepPHP;
$RA[RA__tySEP]['RA_sepNLINE'] = RA_sepNLINE;
$RA[RA__tySEP]['RA_sep0'] = RA_sep0;

$RA[RA_du_sepNLINE] = RA_sepNLINE;
$RA[RA_du_src] = 0;


//dz($_SERVER);
if (isset($_SERVER['DB_HOST'] )) $client_machine_name = $_SERVER['DB_HOST'];
else $client_machine_name = $_SERVER['COMPUTERNAME'];
$RA[RA_var]['login'] = '@gV';
$RA[RA_var]['host'] = $client_machine_name;
$RA[RA_var]['ref'] = $RA[RA_var]['login'] . RA_sepALT . $RA[RA_var]['host'];
$RA[RA_log] = [];

function dz(...$vars) { $pp = "p001a-0a";
  global $RA;
  $trace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 1)[0];
  $file = file($trace['file']);
  $RA[RA_du_src] = $file[$trace['line'] - 1]; // Получаем строку кода, где вызвана функция
  du(...$vars);
  exit(1);
}

function du(...$vars) { $pp = "p001a-1a";
  global $RA;
  $do__sepNLINE = $RA[RA_du_sepNLINE];
  echo "\n";
  if (!$RA[RA_du_src]) {
    $trace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 1)[0];
    $file = file($trace['file']);
    $line = $file[$trace['line'] - 1]; // Получаем строку кода, где вызвана функция
  } else {
    $line = $RA[RA_du_src];
  }

  // С помощью регулярного выражения извлекаем то, что было внутри скобок func_name(...)
  preg_match('/(?<=\bdu|dz|de)\((.*?)\)/', $line, $matches);
  $vnames = [];
  if (isset($matches[1])) {
    foreach (explode(RA_sepLIST_T, $matches[1]) as $vname) {
      $vnames[] = $vname;
    }
  } else {
    print_r($matches);
    echo "\nErrors in call du() parameters ($line)\n";
    exit(1);
  }
  // Orange/Brown for structural brackets
  $orange = "\e[38;5;208m"; 
  $reset  = "\e[0m";
  foreach ($vars as $vars_i => $v) {
    if (is_array($v)) {
      $count = count($v);
      //var_dump($vnames, $matches, $vars_i);
      echo "\e[34m^\e[0m \e[36marray:(" . ($vnames[$vars_i] ?? (is_array($vars[$vars_i]) ? $matches[$vars_i] : $vars[$vars_i])) . ")\e[0m {$orange}[{$reset}$do__sepNLINE";
      formatTerminalArray($v, 2);
      echo "{$orange}]{$reset}" . $do__sepNLINE;
    } else {
      echo "\e[34m^\e[0m (" . ($vnames[$vars_i] ?? $vars[$vars_i]) . ") " . formatTerminalValue($v, 0) . $do__sepNLINE;
    }
  }
}

function formatTerminalArray($array, $indent = 2) { $pp = "p001a-2a";
  global $RA;
  $do__sepNLINE = $RA[RA_du_sepNLINE];
  $spaces = str_repeat(" ", $indent);
  $orange = "\e[38;5;208m";
  $reset  = "\e[0m";
  foreach ($array as $key => $val) {
    // Key Name remains regular weight. Surrounding quotes colored orange.
    $formattedKey = is_string($key) ? "{$orange}\"{$reset}{$key}{$orange}\"{$reset}" : "\e[36m$key\e[0m";
    if (is_array($val)) {
      $count = count($val);
      echo $spaces . $formattedKey . " {$orange}=>{$reset} \e[36marray:$count\e[0m {$orange}[{$reset}" . $do__sepNLINE;
      formatTerminalArray($val, $indent + 2);
      echo $spaces . "{$orange}]{$reset}" . $do__sepNLINE;
    } else {
      // Arrows are colored orange
      echo $spaces . $formattedKey . " {$orange}=>{$reset} " . formatTerminalValue($val, $indent) . $do__sepNLINE;
    }
  }
}

function formatTerminalValue($val, $indent = 0) { $pp = "p001a-3a";
  $orange = "\e[38;5;208m";
  $reset  = "\e[0m";
  $bold   = "\e[1m"; // ANSI Bold Modifier
  if (is_string($val)) {
    if (strpos($val, "\n") !== false) {
      $spaces = str_repeat(" ", $indent + 2);
      $indentedString = str_replace("\n", "\n" . $spaces, $val);
      // Quotes are orange, string text inside is BOLD green (\e[1;32m)
      return "{$orange}\"{$reset}\e[1;32m\n{$spaces}" . $indentedString . "{$reset}{$orange}\n\"{$reset}";
    }
    return "{$orange}\"{$reset}\e[1;32m{$val}{$reset}{$orange}\"{$reset}";
  }
  // Bold numbers (\e[1;33m), Bold magenta booleans (\e[1;35m), Bold gray nulls (\e[1;90m)
  if (is_numeric($val)) return "\e[1;36m{$val}{$reset}";
  if (is_bool($val))    return "\e[1;35m" . ($val ? 'true' : 'false') . "{$reset}"; 
  if (is_null($val))    return "\e[1;90mnull{$reset}";

  return $val;
}

function __format_SQL($flds_str, $seg__arPV = '_logWDOG__arT', $cn__arP = 0) { $pp = 'p001a-4a';
  global $RA;
  if (is_numeric($seg__arPV)) {
    $seg__DS = $RA[RA_seg__arP][$seg__arPV];
  } else {
    $seg__DS = $seg__arPV;
  }
  if (!($is_set = isset($RA[RA_sql][$seg__DS])) || $RA[RA_sql][$seg__DS][RA_sql_cnt] > RA_sql_max) {
    $seg_tab = __get_table($seg__DS);
    if ($is_set) {
      $RA[RA_sq][] = rtrim($RA[RA_sql][$seg__DS][RA_sql_str], ',');
    }
    $RA[RA_sql][$seg__DS][RA_sql_cnt] = 0;
    $RA[RA_sql][$seg__DS][RA_sql_str] = "INSERT into $seg_tab (" . $RA[RA_tables][$seg__DS][RA_tables_flds_str] . ") values ";
  }
  if (!$cn__arP && isset($RA[RA_seg__DS][$seg__DS])) {
    if ($RA[RA_cn__DS][$seg__DS]['cn__TY'] === '__arT') {
      $cn__arP = $RA[RA_seg__DS][$seg__DS][RA_seg__DS_next]--;
    } else {
      $cn__arP = $RA[RA_seg__DS][$seg__DS][RA_seg__DS_next]++;
    }
    $flds_str = "$cn__arP,$flds_str";
  }
  $RA[RA_sql][$seg__DS][RA_sql_str] .= "\n  ($flds_str),";
  $RA[RA_sql][$seg__DS][RA_sql_cnt]++;
  return $cn__arP;
}

function __seg_agg_INT($seg_agg__val) { $pp = 'p001a-5a';
  global $RA;
  try {
    $_ateSEG = (int) $RA[RA_cn__DS]['_ateSEG']['val__bvPQ'];
    return (is_numeric($seg_agg__val) ? (int) $seg_agg__val : (10 + ord($seg_agg__val) - ord('A'))) << $_ateSEG;
  } catch (Exception $e) {

    $ep = "$pp-e1";
    $msg = "$ep Error PHP: seg_agg__val($seg_agg__val)\nMSG:\n" . $e->getMessage();
    $err = [$msg];
    $err[] = "\nTrace:\n" . $e->getTraceAsString();
    $msg .= $err[1];
    du($err);
    throw new Exception($msg);
  }
}

function __get_hieSCH($table_name) { $pp = 'p001a-6a';
  global $RA;
  return $RA[RA_cn__DS][$RA[RA_cn__DS][$table_name]['cxN__DS']]['cxN__DS'];
}

function __get_cn__arX($cn__DS) { $pp = 'p001a-7a';
  global $RA;
  try {
    $seg__DS = $RA[RA_cn__DS][$cn__DS]['src_tab'];
    $seg__start = $RA[RA_seg__DS][$seg__DS][RA_seg__DS_start] ?? $RA[RA_seg__DS][$RA[RA_cn__DS][$seg__DS]['cxF__EXPR']][RA_seg__DS_next];
    return $seg__start + $RA[RA_cn__DS][$cn__DS]['src_arr_i'];
  } catch (Exception $e) {

    $ep = "$pp-e1";
    $msg = "$ep Error PHP: cn__DS($cn__DS)\nMSG:\n" . $e->getMessage();
    $err = [$msg];
    $err[] = "\nTrace:\n" . $e->getTraceAsString();
    $msg .= $err[1];
    du($err);
    throw new Exception($msg);
  }
}

function __exec_SQL($echo_it = 0) { $pp = 'p001a-8a';
  global $RA;
  if (!$RA[RA_sql_stop]) {
    foreach ($RA[RA_sql] as $seg__DS => $seg_arr) {
      $RA[RA_sq][] = rtrim($seg_arr[RA_sql_str], ',');
    }
    //dz($RA[RA_sq][30]);
    if ($echo_it) "\nInserting data ...\n";
    try {
      foreach ($RA[RA_sq] as $sql_i => $sql) {
        if ($echo_it) echo "\r$sql_i - " . str_pad(explode(' values ', $sql)[0], 160);
        $sql = strtr($sql, ["\\" => "\\\\"]);
        db_query($sql);
      }
    } catch (Exception $e) {

      $ep = "$pp-e1";
      $msg = "$ep Error SQL:\n" . $e->getMessage();
      $err = [$msg];
      $err[] = "\nTrace:\n" . $e->getTraceAsString();
      $msg .= $err[1];
      $err[] = "\nSQL:\n$sql\n";
      du($err);
      throw new Exception($msg);
    }
  }
  $RA[RA_sq] = $RA[RA_sql] = [];
}

function __get_table($name) { $pp = "p001a-9a";
  global $RA;
  if (isset($RA[RA_cn__DS][$name])) {
    $_hieSCH = $RA[RA_cn__DS][$RA[RA_cn__DS][$name]['cxN__DS']]['cxN__DS'];
    $fcc = $RA[RA_cn__DS][$name]['fcc__svQB'];
    return "{$_hieSCH}._{$fcc}{$name}";
  }
  return false;
}

function duv($ver, $ref_obj, $pp = 0) { $pp = ($pp ? $pp : "p001a-10a");
  global $RA;
  $vers = explode(RA_sepSTRUC, $ver, 3);
  extract($vers, EXTR_PREFIX_ALL, 'vers');
  $expl = ltrim(explode("$vers_0".RA_sepSTRUC."$vers_1", $ver)[1], RA_sepSTRUC);
  if (($tname = __get_table('_logVER__arT'))) {
    $ref_obj = RA_sepALT . $ref_obj;
    $ref = $RA[RA_var]['ref'] . $ref_obj;
    $mami = "major__nuDB = $vers_0 and minor__nuDB = $vers_1";
    $where_s = "ref__svPQ = '$ref' and $mami";
    $vers_2 = db_query("SELECT max(build__nuDB) + 1 from $tname where ref__svPQ like '%$ref_obj' and $mami")->fetchColumn() ?? 0;
    $cn__arT = db_query("SELECT _arT as cn__arT from $tname where $where_s")->fetchColumn() ?? 0;
    if ($cn__arT) {
      $RA[RA_sq][] = "UPDATE $tname set build__nuDB = $vers_2 where _arT = $cn__arT";
    } else {
      $cn__arT = __format_SQL("'$ref', $vers_0, $vers_1, $vers_2, '$expl'", '_logVER__arT');
    }
    __format_SQL("$cn__arT, $vers_2", '_logVER__acTG_build', 1);
    __exec_SQL();
    dul(["\n$pp Set verssion: $ver, build: $vers_2\n"], 1);
    return true;
  }
  return false;
}

function dul(array $log, $echo_it = 0) { $pp = "p001a-11a";
  global $RA;
  if (!$log) $log = $RA[RA_log];
  if (__get_table('_logWDOG__acTG')) {
    foreach ($log as $log_i => $log_s) {
      if ($echo_it) echo "\n$log_i - $log_s\n";
      if (($is_fcc = preg_match("/p\w\w\w\w-/", $log_s)) || !$log_i) {
        if ($is_fcc) {
          $fcc = explode(' ', $log_s)[0];
          $msg = explode($fcc, $log_s)[1];
        } else {
          $fcc = '';
          $msg = $log_s;
        }
        $ref = $RA[RA_var]['ref'];
        $cn__arT = __format_SQL("'$ref', '$fcc', '$msg', " . count($log));
      } else {
        __format_SQL("$cn__arT, $log_i, '$log_s'", '_logWDOG__acTG', 1);
      }
    }
    __exec_SQL();
  } else {
    du($RA[RA_log]);
  }
  $RA[RA_log] = [];
  return $cn__arT;
}

function duz(array $log, $ref = 'NULL') { $pp = "p001a-12a";
  dul($log, $ref);
  exit(1);
}

function de(...$vars) { $pp = "p001a-13a";
  global $RA;
  //return;
  if (($sep_de = (int) explode(RA_sepFIXE, $vars[0])[1] ?? 0)) $RA[RA_du_sepNLINE] = '';
  $trace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 1)[0];
  $file = file($trace['file']);
  $RA[RA_du_src] = $file[$trace['line'] - 1]; // Получаем строку кода, где вызвана функция
  //echo "\n file=" . $trace['file'] . "\n line=" . $RA[RA_du_src];
  du(...$vars);
  $RA[RA_du_sepNLINE] = RA_sepNLINE;
  $RA[RA_du_src] = 0;
}
