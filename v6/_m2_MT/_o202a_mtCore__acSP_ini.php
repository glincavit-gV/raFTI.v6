<?php
include_once '_o001a_raCore__acPP_meta.php';
include_once '_o0R2a_raRES__acPP_ini.php';

function _mtUROL_iniTables() { $pp = 'p002a-0a';
  global $RA;
  $_MT_ref = "_MT";
  $_MT_ver = "0.0.$_MT_ref initial description";
  $src__ar['_raTY__arP'] = [
 //  NOT NULL ==== NOT NULL === NULL ======= NOT NULL ==== NOT NULL ==== NOT NULL ==== NOT NULL
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'val__tyFLD', 'rule__EXPR', 'te__EXPR'],
    
  ];
  $src__ar['_raOBJ__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'val__tyFLD', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'ext__bvKB', 'fcc__svQB'],
    // _mtCore__arS
    ['_arS', '_mtCore__arS', '_hieV', 'secondary register functor', '__enZB', '_ZZ , _ZZ , _zzz', '_/dst', '__arS', 'NOT NULL', ''],
    ['cre__dsDB', '_mtCore__arS', '_hieV', 'create', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__dsDB', 'NOT NULL DEFAULT CURRENT_TIMESTAMP', ''],
    ['upd__dsDB', '_mtCore__arS', '_hieV', 'update', '__enZB', '_AT , _ZZ , _sUz', 'ds/__/dst', '__dsDB', 'NOT NULL DEFAULT CURRENT_TIMESTAMP', ''],
    ['PK_arS', '_mtCore__arS', '_arS', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    // _mtCore__arPD_DS
    ['cn__arS', '_mtCore__arPD_DS', '_cN:_hieV', 'reference to secondary register', '__enZB', '_cxF._AA , _ZZ , _ssz', 'ds/__/dst', '__arS', 'NOT NULL', ''],
    ['_arDS', '_mtCore__arPD_DS', '__arS:_hieV', ' -- secondary register ds functor', '__enZB', '_cxFT._XA , _cxNO._AA , _sUU', '_/ds', '__bvPQ', 'NOT NULL', ''],
    ['PK_cn__arS', '_mtCore__arPD_DS', 'cn__arS', '', '__enZB', '_ZZ , _cxFU._UA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    ['UK_arDS', '_mtCore__arPD_DS', '_arDS', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'UK_', '', ''],
    ['FU__mtCore__arPD_DS_cn', '_mtCore__arPD_DS', 'cn__arS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_mtCore__arS (_arS) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _mtTY__arP
    ['cxN__DS', '_mtTY__arP', '_cX:_hieV', 'near -- reference to secondary register', '__enZB', '_cxF._AA , _AS , _sUz', 'dsx/dsn/__/dst', '__DS', 'NOT NULL', ''],
    ['val__bvPQ', '_mtTY__arP', 'val__tyFLD:expl__bvKB:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__bvPQ', "NOT NULL DEFAULT ''", ''],
    ['FU_mtTY__arP_cn', '_mtTY__arP', 'cn__arP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_raCore__arPD_DS (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK__mtTY__arP_cxN', '_mtTY__arP', 'cxN__DS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _mtUROL__arS
    ['cn__tyOBJ', '_raOBJ__arP', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyOBJ', 'NULL DEFAULT NULL', ''],
    ['ext__bvKB', '_raOBJ__arP', '_hieV', 'extended -- parameters of field', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst',
      '__bvKB', "NOT NULL DEFAULT ''", ''],
    ['fcc__svQB', '_raOBJ__arP', 'fcc:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _zzz', 'ds/__/dst',
      '__svQB', 'CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL DEFAULT NULL', ''],
    ['UK_fcc', '_raOBJ__arP', 'fcc__svQB', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'UK_', '', ''],
    ['FK_raOBJ__arP_TY', '_raOBJ__arP', 'cn__tyOBJ', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._XA', 'FK_', '_raTY__arP (cn__arP) ON DELETE SET NULL ON UPDATE CASCADE', ''],

  ];

  $src__obj['_raOBJ__acPG_hie'] = [
    ['par__OBJ', 'chi__OBJ', 'multi__OBJ'],

  ];
  $src__obj['_raOBJ__arPD_seg'] = [
    ['cn__arP'],
    ['_raCore__arP'], ['_raDOC__arP'], ['_raTY__arP'], ['_raOBJ__arP'], ['_raLOC__arP'], ['_raPER__arP'], ['_raCON__arP'], ['_raRES__arP'],
    ['_raEXPR__arP'], ['_raYBUG__arP'], ['_logVER__arT'], ['_logWDOG__arT'], 
  ];

  $src__ar['_raLOC__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    
  ];

  $src__ar['_raPER__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD', 'ym__nuDB'],
    
  ];

  $src__ac['_raPER__acPG_hie'] = [
    ['par__DS', 'ym__nuDB', 'chi__DS', 'chi__TY', 'chi__raST'],
    
  ];

  $src__ar['_raCON__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    
  ];
  
  $src__ar['_raRES__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    
  ];
  
  __iniTables ($src__ar, $src__ac, $src__obj);

  if (!$RA[RA_sql_stop]) {
    //du($_OM_ver, $_OM_ref, $pp);
    duv($_MT_ver, $_MT_ref, $pp);
  }
}

