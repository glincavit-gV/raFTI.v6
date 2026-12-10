<?php
include_once '_o002a_raCore__acPP_ini.php';
include_once '_o003a_raCore__acPP_raDS.php';
include_once '_oWV0a_logVER__acPP_update.php';

function _raCore_api($step, $arg_val) { $pp = "p00Za-0a";
  global $RA;
  switch ($step) {
    case 'v6_0':
        _raCore_dropDB();
        _raCore_iniTables();
        break;
    case 'v6_1':
        //_raCore_dropDB();
        $RA[RA_sql_stop] = 1;
        _raCore_iniTables();
        $RA[RA_sql_stop] = 0;
        $_raDS_test = '_mW_LOG'; //'_cxN'; //'vitalie.glinca@deeplace.md'; //'@glincavit'; //'_altCX_CN'; //'#chiFLOR-34_1'; //'__eraseInnOut'; //'#MD';
        // '_logVER__acTG_test_raDS_src'; //'069053162';// '_raRES__arP'; //'_liMIN'; //_altMIN
        $_raDS_num = "t5";
        $_raDS_name = "$_raDS_num.Simple test for _raDS_test($_raDS_test)";
        du($RA[RA_cn__DS][$_raDS_test]);
        $_raDS_ret = _raDS_trans($_raDS_test);
        if ($_raDS_test == $_raDS_ret) dul(["$_raDS_name - passed"], 1);
        else dul(["$_raDS_name - FAILED, _raDS_ret($_raDS_ret)"], 1);
        break;
    case 'v6_2':
        _raDS_test_all();
        break;
    case 'v6_3':
        _raDS_test_integral();
        break;
    case 'v6_4':
        _raCore_createSQL();
        break;
    case 'v6_5':
        $RA[RA_sql_stop] = 1;
        _raCore_iniTables();
        $RA[RA_sql_stop] = 0;
        // $cn = '_tknD + _numB:_altNUM'; dz($RA[RA_cn__DS][$cn], $RA[RA_cn__DS][key($RA[RA_cn__DS][$cn]['exprARR'])]);
        require_once __DIR__ . '/_o004a_raCore__acPP_raDS_testComby.php';
        //db_query("DELETE from _wRA_LOG._oWV2a_logVER__acTG_test");
        $seed = 12345;
        $cn__VER = _raDS_testComby_version(1, 4);
        foreach (_raDS_testComby_db(_raDS_testComby1($seed, ['_RA', '_raDS']), $cn__VER) as $rec) {
          de("1-1-1", $rec['ret__arID'], $rec['ret']);
        }
        // foreach (_raDS_testComby_run(_raDS_testComby2($seed, ['_RA'], 32)) as $rec) print_r($rec['ret']);
        break;
    case 'v6_51':
        $RA[RA_sql_stop] = 1;
        _raCore_iniTables();
        $RA[RA_sql_stop] = 0;
        $table_srcRET = __get_table('_logVER__acTG_test_raDS_srcRET');
        $table_src = __get_table('_logVER__acTG_test_raDS_src');
        $_arID = 1065;
        $sql =
          "SELECT
            t1.src__arID, t1.new__arDS, t1.rule__arDS, t1.te__arDS, t2.obj__arDS
          FROM $table_srcRET as t1
            left join $table_src as t2 on t2._arID = t1.src__arID
          where t1._arID = 1399
        ";
        //echo "\n$sql\n";
        $row = db_query($sql)->fetchAll(\PDO::FETCH_ASSOC);
        extract($row[0]);
        $RA[RA_cn__DS][$obj__arDS]['rule__EXPR'] = $rule__arDS;
        $RA[RA_cn__DS][$obj__arDS]['te__EXPR'] = $te__arDS;//'ds'; //
        echo "\nTest for cn__DS($obj__arDS), rule__arDS($rule__arDS), te__arDS($te__arDS)\n";
        _raDS_test_one($obj__arDS);
        break;
    case 'v6_u1':
        _logVER_update();
        break;
    case 'v6_d1':
        __explore_EXPR(' + ', RA_sepOPTION, 'c27:_raDS_v1_4_Review.с30');
        break;
  }
}