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
        $_raDS_test = '_cxN'; //'vitalie.glinca@deeplace.md'; //'@glincavit'; //'_altCX_CN'; //'#chiFLOR-34_1'; //'__eraseInnOut'; //'#MD';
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
        require_once '_o0R1a_raRES__acPD/code/_raDS_testComby.php'; // путь относительно каталога review
        $seed = 12345;
        foreach (_raDS_testComby_run(_raDS_testComby1($seed, ['_RA', '_raDS'])) as $rec) {
        de("1-1-1", $rec['ret']);
        }
        // foreach (_raDS_testComby_run(_raDS_testComby2($seed, ['_RA'], 32)) as $rec) print_r($rec['ret']);
        break;
    case 'v6_u1':
        _logVER_update();
        break;
    case 'v6_d1':
        __explore_EXPR(' + ', RA_sepOPTION, 'c27:_raDS_v1_4_Review.с30');
        break;
  }
}