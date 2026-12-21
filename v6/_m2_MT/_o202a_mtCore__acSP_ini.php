<?php
include_once '_o001a_raCore__acPP_meta.php';
include_once '_o0R2a_raRES__acPP_ini.php';

function _mtUROL_iniTables() { $pp = 'p002a-0a';
  global $RA;
  $_MT_ref = "_MT";
  $_MT_ver = "0.0.$_MT_ref initial description";
  $src__ar['_mtTY__arP'] = [
 //  NOT NULL ==== NOT NULL === NULL ======= NOT NULL ==== NOT NULL ==== NOT NULL ==== NOT NULL
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'val__tyFLD', 'rule__EXPR', 'te__EXPR'],
    ['_atOM', '_OM', '', 'at -- basic universe entety -- some more important then _OM in real context but not in virtual one', '__enZB', '_AA , _cxN._NA , sUz', '_/ds'],
    ['_atMOL', '_atOM', '', 'molecule -- combynations of _atOM', '__enZB', '_cxN._NA , _AT , sUz', '_/ds'],
    ['_molMAT', '_atMOL', '', 'matter -- some compositions of _atMOL', '__enZB', '_cxN._NA , _AT , sUz', '_/ds'],
    ['_matBIO', '_molMAT', '', 'biotic matter', '__enZB', '_cxN._NA , _AT , sUz', '_/ds'],
    ['_matABIO', '_molMAT', '', 'abiotic matter', '__enZB', '_cxN._NA , _AQ , sUz', '_/ds'],
    ['_bioPLANT', '_matBIO', '', 'plant', '__enZB', '_cxN._NA , _AA , sUz', '_/ds'],
    ['_bioANIM', '_matBIO', '', 'animal', '__enZB', '_cxN._NA , _AQ , sUz', '_/ds'],
    ['_bioFUNGI', '_matBIO', '', 'fungi', '__enZB', '_cxN._NA , _AA , sUz', '_/ds'],
    ['_bioBACT', '_matBIO', '', 'bacteria', '__enZB', '_cxN._NA , _AT , sUz', '_/ds'],
    ['_bioVIRUS', '_matBIO', '', 'virus', '__enZB', '_cxN._NA , _AA , sUz', '_/ds'],
    ['_animHUM', '_bioANIM', '', 'human', '__enZB', '_cxN._NA , _AT , sUz', '_/ds'],
    ['_animDOG', '_bioANIM', '', 'dog', '__enZB', '_cxN._NA , _AA , sUz', '_/ds'],
    ['_humBODY', '_animHUM', '', 'body', '__enZB', '_cxN._NA , _AQ , sUz', '_/ds'],
    ['_humPSIH', '_animHUM', '', 'psiho', '__enZB', '_cxN._NA , _AQ , sUz', '_/ds'],
    ['_humPATO', '_animHUM', '', 'psiho', '__enZB', '_cxN._NA , _AQ , sUz', '_/ds'],
    ['_dogBODY', '_animDOG', '', 'body', '__enZB', '_cxN._NA , _AQ , sUz', '_/ds'],
    ['_hmbINTE', '_humBODY', '', 'Integumentary system', '__enZB', '_cxN._CT , _AQ , sUz', '_/ds'],
    ['_hmbSKEL', '_humBODY', '', 'Sceletal system', '__enZB', '_cxN._CT , _AQ , sUz', '_/ds'],
    ['_hmbMUSC', '_humBODY', '', 'Muscular system', '__enZB', '_cxN._CT , _AQ , sUz', '_/ds'],
    ['_hmbNERV', '_humBODY', '', 'Nervous system', '__enZB', '_cxN._CT , _AQ , sUz', '_/ds'],
    ['_hmbENDO', '_humBODY', '', 'Endocrine system', '__enZB', '_cxN._CT , _AQ , sUz', '_/ds'],
    ['_hmbCARDI', '_humBODY', '', 'Cardiovascular system', '__enZB', '_cxN._CT , _AQ , sUz', '_/ds'],
    ['_hmbLYMPH', '_humBODY', '', 'Lymphatic system', '__enZB', '_cxN._CT , _AP , sUz', '_/ds'],
    ['_hmbRASPI', '_humBODY', '', 'Raspiratory system', '__enZB', '_cxN._CT , _AP , sUz', '_/ds'],
    ['_hmbDIGES', '_humBODY', '', 'Digestive system', '__enZB', '_cxN._CT , _AP , sUz', '_/ds'],
    ['_hmbURIN', '_humBODY', '', 'Urinary system', '__enZB', '_cxN._CT , _AQ , sUz', '_/ds'],
    ['_hmbMASC', '_humBODY', '', 'Masculin reproductive system', '__enZB', '_cxN._CT , _AP , sUz', '_/ds'],
    ['_hmbFEMI', '_humBODY', '', 'Feminin reproductive system', '__enZB', '_cxN._CT , _AP , sUz', '_/ds'],
    ['_patoLithiasis', '_humPATO', '', 'Lithiasis', '__enZB', '_cxN._CT , _AP , sUz', '_/ds'],
    ['_urinR_nephr', '_hmbURIN', '_altRight', 'nephr', '__enZB', '_cxN._AA , _cxF._NS , sUs', '_/ds/_/dso:_AA'],
    ['_urinL_nephr', '_hmbURIN', '_altLeft', 'nephr', '__enZB', '_cxN._AA , _cxF._NS , sUs', '_/ds/_/dso:_AA'],
    ['_urinR_uter', '_hmbURIN', '_altRight', 'ureter', '__enZB', '_cxN._AA , _cxF._NS , sUs', '_/ds/_/dso:_AS:_IT'],
    ['_urinL_uter', '_hmbURIN', '_altLeft', 'ureter', '__enZB', '_cxN._AA , _cxF._NS , sUs', '_/ds/_/dso:_AS:_IT'],
    ['_urinBlad', '_hmbURIN', '', 'bladder', '__enZB', '_cxN._AA , _AQ , sHz', '_/ds'],
    ['_urinUret', '_hmbURIN', '', 'urethra', '__enZB', '_cxN._AA , _AQ , sHz', '_/ds'],
    ['__tyUROL', '_raTY', '_mtUROL__arS', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_uroL_nephroLithiasis', '__tyUROL', '_urinL_nephr + _patoLithiasis', '', '__enZB', '_cxNT._NT , _cxF.NA , _sUH', '_/ds/_/o/dso:_cxF._NA'],
    ['_eDS_ERR', '__tyERR', '_raDS', 'errors', '__enZB', '_cxNT._NS , _cxF._NA , _sUU', '_/dsx/dsn/_/dso:_AT'],
    ['_ePHP_ERR', '__tyERR', '_filePHP', 'errors', '__enZB', '_cxNT._NS , _cxF._NA , _sUU', '_/dsx/dsn/_/dso:_AT'],
    ['_eSQL_ERR', '__tyERR', '_fileSQL', 'errors', '__enZB', '_cxNT._NS , _cxF._NA , _sUU', '_/dsx/dsn/_/dso:_AT'],
    ['_eWAIT', '__tyERR', '', 'wait', '__enZB', '_cxNT._NS , _AA , _sUU', '_/dsx/dsn'],
    ['_eRUN', '__tyERR', '', 'run', '__enZB', '_cxNT._NS , _AA , _sUU', '_/dsx/dsn'],
    ['_stWarn', '_stLevel', '', 'warning -- level state : __enZB', '__evQB', '_cxN._XA , _AQ , _sHz', '_/ds'],
    ['_stDang', '_stLevel', '', 'danger -- level state : __enZB', '__evQB', '_cxN._XA , _AQ , _sHz', '_/ds'],
    ['_stSolv', '_stLevel', '', 'solved -- level state : __enZB', '__evQB', '_cxN._XA , _AQ , _sHz', '_/ds'],
    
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
    ['FU_mtCore__arPD_DS_cn', '_mtCore__arPD_DS', 'cn__arS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_mtCore__arS (_arS) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _mtBODY__arS
    ['cn__tyBODY', '_mtBODY__arS', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyBODY', 'NULL DEFAULT NULL', ''],
    ['FK_mtBODY__arS_TY', '_mtBODY__arS', 'cn__tyBODY', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._XA', 'FK_', '_raTY__arP (cn__arP) ON DELETE SET NULL ON UPDATE CASCADE', ''],
    // _mtUROL__arS
    ['cn__tyUROL', '_mtUROL__arS', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyUROL', 'NULL DEFAULT NULL', ''],
    ['FK_mtUROL__arS_TY', '_mtUROL__arS', 'cn__tyUROL', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._XA', 'FK_', '_raTY__arP (cn__arP) ON DELETE SET NULL ON UPDATE CASCADE', ''],
    // _mtPSIH__arS
    ['cn__tyPSYH', '_mtPSIH__arS', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyPSYH', 'NULL DEFAULT NULL', ''],
    ['FK_mtPSIH__arS_TY', '_mtPSIH__arS', 'cn__tyPSYH', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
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

  $src__ar['_mtBODY__arS'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    ['', 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    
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

