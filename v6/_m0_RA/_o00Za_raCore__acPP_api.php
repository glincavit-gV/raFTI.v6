<?php
include_once '_o002a_raCore__acPP_ini.php';
include_once '_o003a_raCore__acPP_raDS.php';
include_once '_oWV0a_logVER__acPP_update.php';
include_once '_o004a_raCore__acPP_raDS_testComby.php';
include_once dirname(__DIR__) . '/_m2_MT/_o202a_mtCore__acSP_ini.php';

function _raCore_api($step, $arg_val) { $pp = "p00Za-0a";
  global $RA;
  if (!in_array($step, ['v6_0', 'v6_m0'])) {
    _raCore_iniTables(1);
    _mtCore_iniTables(1);
  } 
  switch ($step) {
    case 'v6_0':
        _raCore_dropDB();
        _raCore_iniTables();
        break;
    case 'v6_1':
        //_raCore_dropDB();
        $_raDS_test = '0';//'vitalie.glinca@deeplace.md'; //'@glincavit';//'__niZB';//'_mW_LOG'; //'_cxN; //'_altCX_CN'; //'#chiFLOR-34_1'; //'__eraseInnOut'; //'#MD';
        // '_logVER__acTG_test_raDS_src'; //'069053162';// '_raRES__arP'; //'_liMIN'; //_altMIN
        $_raDS_num = "t5";
        $_raDS_name = "$_raDS_num.Simple test for _raDS_test($_raDS_test)";
        du($RA[RA_cn__DS][$_raDS_test]);
        $_raDS_ret = _raDS_trans($_raDS_test);
        if ($_raDS_test == $_raDS_ret) dul(["$_raDS_name - pased"], 1);
        else dul(["$_raDS_name - FAILED, _raDS_ret($_raDS_ret)"], 1);
        break;
    case 'v6_2':
        _raDS_test_all();
        break;
    case 'v6_3':
        _raDS_test_integral($arg_val);
        break;
    case 'v6_4':
        _raCore_createSQL();
        break;
    case 'v6_5':
        $seed = 12346;
        $cn__VER = _raDS_testComby_version();
        
        $test_arr = ($arg_val ? [$arg_val] : ['vitalie.glinca@deeplace.md', '_logVER__acTG_test_raDS_src', '#chiFLOR-34_1']); //['_RA', '_raDS'];
        foreach (_raDS_testComby_db(_raDS_testComby1($seed, $test_arr), $cn__VER) as $rec) {
          de("1-1-1", $rec['ret__arID'], $rec['ret']);
        }
        break;
    case 'v6_51':
        $table_srcRET = __get_table('_logVER__acTG_test_raDS_srcRET');
        $table_src = __get_table('_logVER__acTG_test_raDS_src');
        $_arID = 1065;
        $sql =
          "SELECT
            t1.src__arID, t1.new__arDS, t1.rule__arDS, t1.te__arDS, t2.obj__arDS
          FROM $table_srcRET as t1
            left join $table_src as t2 on t2._arID = t1.src__arID
          where t1._arID = 39867
        ";
        //echo "\n$sql\n";
        $row = db_query($sql)->fetchAll(\PDO::FETCH_ASSOC);
        extract($row[0]);
        $RA[RA_cn__DS][$obj__arDS]['rule__EXPR'] = $rule__arDS;
        $RA[RA_cn__DS][$obj__arDS]['te__EXPR'] = $te__arDS;//'ds'; //
        echo "\nTest for cn__DS($obj__arDS), rule__arDS($rule__arDS), te__arDS($te__arDS)\n";
        _raDS_test_one($obj__arDS);
        break;
    case 'v6_6':
        $seed = 12346;
        $cn__VER = _raDS_testComby_version();
        $test_arr = ($arg_val ? [$arg_val] : ['_RA']);
        foreach (_raDS_testComby_db(_raDS_testComby2($seed, $test_arr, 1000), $cn__VER) as $rec) {
          de("1-1-2", $rec['ret__arID'], $rec['ret']);
        }
        break;
    case 'v6_u1':
        _logVER_update();
        break;
    case 'v6_u2':
        _logVER_update_DB_RA_v1_4();
        break;
    case 'v6_d1':
        __explore_EXPR(' + ', RA_sepOPTION, 'c27:_raDS_v1_4_Review.с30');
        break;

    case 'v6_m0':

        //echo "\n" . __DIR__ . "\n";
        //echo dirname(__DIR__) . "\n";
        _raCore_iniTables(1);
        _mtCore_iniTables();
        break;
  }
}