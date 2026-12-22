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
    ['_humPATHO', '_animHUM', '', 'pathology', '__enZB', '_cxN._NA , _AP , sUz', '_/ds'],
    ['_humDISORD', '_animHUM', '', 'disorder', '__enZB', '_cxN._NA , _APS , sUz', '_/ds'],
    ['_humSYMPT', '_animHUM', '', 'symptom', '__enZB', '_cxN._NA , _APS , sUz', '_/ds'],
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
    ['_pathoLith', '_humPATHO', '', 'Lithiasis', '__enZB', '_cxN._NA , _AQ , sHz', '_/ds'],
    ['_pathoDipress', '_humPATHO', '', 'Dipression - dipressive disorder', '__enZB', '_cxN._NA , _AA , sHz', '_/ds'],
    ['_pathoDefect', '_humPATHO', '', 'Defect', '__enZB', '_cxN._NA , _APS , sHz', '_/ds'],
    ['_pathoDeform', '_humPATHO', '', 'Deformation', '__enZB', '_cxN._NA , _APS , sHz', '_/ds'],
    ['_pathoInsuf', '_humPATHO', '', 'Insufficiency', '__enZB', '_cxN._NA , _AP , sHz', '_/ds'],
    ['_disordDislex', '_humPATHO', '', 'Dislexia - a form of neurodivergence', '__enZB', '_cxN._NA , _APS , sHz', '_/ds'],
    ['_disordDisgraph', '_humPATHO', '', 'Disgraphia - a form of neurodivergence', '__enZB', '_cxN._NA , _AO , sHz', '_/ds'],
    ['_urinR_nephr', '_hmbURIN', '_altRight', 'nephr', '__enZB', '_cxN._AA , _cxF._NS , sUs', '_/ds/_/dso:_AA'],
    ['_urinL_nephr', '_hmbURIN', '_altLeft', 'nephr', '__enZB', '_cxN._AA , _cxF._NS , sUs', '_/ds/_/dso:_AA'],
    ['_urinR_uter', '_hmbURIN', '_altRight', 'ureter', '__enZB', '_cxN._AA , _cxF._NS , sUs', '_/ds/_/dso:_AS:_IT'],
    ['_urinL_uter', '_hmbURIN', '_altLeft', 'ureter', '__enZB', '_cxN._AA , _cxF._NS , sUs', '_/ds/_/dso:_AS:_IT'],
    ['_urinBlad', '_hmbURIN', '', 'bladder', '__enZB', '_cxN._AA , _AQ , sHz', '_/ds'],
    ['_urinUret', '_hmbURIN', '', 'urethra', '__enZB', '_cxN._AA , _AQ , sHz', '_/ds'],
    ['_cardR_vent', '_hmbCARDI', '_altRight', 'ventricle', '__enZB', '_cxN._NQ , _cxF._NS , sUs', '_/ds/_/dso:_AQ'],
    ['_cardL_vent', '_hmbCARDI', '_altLeft', 'ventricle', '__enZB', '_cxN._NQ , _cxF._NS , sUs', '_/ds/_/dso:_AQ'],
    ['_cardR_atri', '_hmbCARDI', '_altRight', 'atrium', '__enZB', '_cxN._NQ , _cxF._NS , sUs', '_/ds/_/dso:_AQ'],
    ['_cardL_atri', '_hmbCARDI', '_altLeft', 'atrium', '__enZB', '_cxN._NQ , _cxF._NS , sUs', '_/ds/_/dso:_AQ'],
    ['_card_TV', '_hmbCARDI', '', 'tricuspid valve', '__enZB', '_cxN._NQ , _WR , sUs', '_/dsx/_/dsn'],
    ['_card_MV', '_hmbCARDI', '', 'mitral valve', '__enZB', '_cxN._NQ , _WR , sUs', '_/dsx/_/dsn'],
    ['_card_AV', '_hmbCARDI', '', 'aortic valve', '__enZB', '_cxN._NQ , _WR , sUs', '_/dsx/_/dsn'],
    ['_cardB_aort', '_hmbCARDI', '_altBig', 'aort', '__enZB', '_cxN._NQ , _cxF._NS , sUs', '_/ds/_/dso:_AA'],
    ['_cardB_vena', '_hmbCARDI', '_altBig', 'vena', '__enZB', '_cxN._NQ , _cxF._NS , sUs', '_/ds/_/dso:_AA'],
    ['_cardL_aort', '_hmbCARDI', '_altLit', 'aort', '__enZB', '_cxN._NQ , _cxF._NS , sUs', '_/ds/_/dso:_AA'],
    ['_cardL_vena', '_hmbCARDI', '_altLit', 'vena', '__enZB', '_cxN._NQ , _cxF._NS , sUs', '_/ds/_/dso:_AA'],
    ['_diges_mouth', '_hmbDIGES', '', 'mouth', '__enZB', '_cxN._NA , _AA , sUs', '_/dsx/_/dsn'],
    ['_diges_esoph', '_hmbDIGES', '', 'Esophagus', '__enZB', '_cxN._NA , _AP , sUs', '_/dsx/_/dsn'],
    ['_diges_liver', '_hmbDIGES', '', 'liver', '__enZB', '_cxN._NA , _AA , sUs', '_/dsx/_/dsn'],
    ['_diges_stom', '_hmbDIGES', '', 'Stomach', '__enZB', '_cxN._NA , _AA , sUs', '_/dsx/_/dsn'],
    ['_diges_gall', '_hmbDIGES', '', 'gallblader', '__enZB', '_cxN._NA , _AQ , sUs', '_/dsx/_/dsn'],
    ['_diges_pancr', '_hmbDIGES', '', 'pancreas', '__enZB', '_cxN._NA , _AP , sUs', '_/dsx/_/dsn'],
    ['_diges_intes', '_hmbDIGES', '', 'intestine', '__enZB', '_cxN._NA , _AP , sUs', '_/dsx/_/dsn'],
    ['_diges_cecum', '_hmbDIGES', '', 'cecum', '__enZB', '_cxN._NA , _AP , sUs', '_/dsx/_/dsn'],
    ['_diges_rectum', '_hmbDIGES', '', 'rectum', '__enZB', '_cxN._NA , _AP , sUs', '_/dsx/_/dsn'],
    ['_diges_anus', '_hmbDIGES', '', 'anus', '__enZB', '_cxN._NA , _AP , sUs', '_/dsx/_/dsn'],
    ['__tyURIN', '_raTY', '_hmbURIN', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_urinL_nephr_Lith', '__tyURIN', '_urinL_nephr + _pathoLith', '', '__enZB', '_cxFU._UA , _cxF.NA , _zHz', '_/dsx/_/dsn'],
    ['__tyPSIH', '_raTY', '_humPSIH', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_psih_nerv_Dipres', '__tyPSIH', '_hmbNERV + _pathoDipres', '', '__enZB', '_cxNT._NA , _cxF.NA , _ssH', '_/dsx/_/dsn/_/dso:_cxF._NA'],
    ['__tyNERV', '_raTY', '_hmbNERV', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_nerv_Dislex', '__tyNERV', '_disordDislex', '', '__enZB', '_cxNT._NA , _cxF._NA , _sHz', '_/dsx/_/dsn'],
    ['_nerv_Disgraph', '__tyNERV', '_disordDisgraph', '', '__enZB', '_cxNT._NA , _cxF._NA , _sHz', '_/dsx/_/dsn'],
    ['__tyCARD', '_raTY', '_hmbCARDI', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NQ , _sUz', '__/ds'],
    ['_cardL_vent_Deform', '__tyCARD', '_cardL_vent + _pathoDeform', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', '_/dsx/dsn'],
    ['_card_AV_Defect', '__tyCARD', '_card_AV + _pathoDefect', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', '_/dsx/_/dsn'],
    ['_card_MV_Insuf', '__tyCARD', '_card_MV + _pathoInsuf', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', '_/dsx/_/dsn'],
    ['_cardB_vena_Insuf', '__tyCARD', '_cardB_vena + _pathoInsuf', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', '_/dsx/_/dsn'],
    ['__tyDIGES', '_raTY', '_hmbDIGES', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_diges_gall_Lith', '__tyDIGES', '_diges_gall + _pathoLith', '', '__enZB', '_cxFU._UA , _cxF.NA , _zHz', '_/dsx/_/dsn'],
    
  ];
  $src__ar['_mtOBJ__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'val__tyFLD', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'ext__bvKB', 'fcc__svQB'],
    // _mtCore__arS
    ['_arS', '_mtCore__arS', '_hieV', 'secondary register functor', '__enZB', '_ZZ , _ZZ , _zzz', '_/dst', '__arS', 'NOT NULL', ''],
    ['cre__dsDB', '_mtCore__arS', '_hieV', 'create', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__dsDB', 'NOT NULL DEFAULT CURRENT_TIMESTAMP', ''],
    ['upd__dsDB', '_mtCore__arS', '_hieV', 'update', '__enZB', '_AT , _ZZ , _sUz', 'ds/__/dst', '__dsDB', 'NOT NULL DEFAULT CURRENT_TIMESTAMP', ''],
    ['PK_arS', '_mtCore__arS', '_arS', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    // _mtCore__arSD_DS
    ['cn__arS', '_mtCore__arSD_DS', '_cN:_hieV', 'reference to secondary register', '__enZB', '_cxF._AA , _ZZ , _ssz', 'ds/__/dst', '__arS', 'NOT NULL', ''],
    ['_arDS', '_mtCore__arSD_DS', '__arS:_hieV', ' -- secondary register ds functor', '__enZB', '_cxFT._XA , _cxNO._AA , _sUU', '_/ds', '__bvPQ', 'NOT NULL', ''],
    ['PK_cn__arS', '_mtCore__arSD_DS', 'cn__arS', '', '__enZB', '_ZZ , _cxFU._UA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    ['UK_arDS', '_mtCore__arSD_DS', '_arDS', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'UK_', '', ''],
    ['FU_mtCore__arSD_DS_cn', '_mtCore__arSD_DS', 'cn__arS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_mtCore__arS (_arS) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _mtBODY__arS_PER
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

    ['_mtCore__arS', '_arS', ''],
    ['_mtCore__arS', 'cre__dsDB', ''],
    ['_mtCore__arS', 'upd__dsDB', ''],
    ['_mtCore__arS', 'PK_arS', ''],

    ['_mtCore__arSD_DS', 'cn__arS', ''],
    ['_mtCore__arSD_DS', '_arDS', ''],
    ['_mtCore__arSD_DS', 'PK_cn__arS', ''],
    ['_mtCore__arSD_DS', 'UK_arDS', ''],
    ['_mtCore__arSD_DS', 'FU_mtCore__arSD_DS_cn', ''],

    ['_mtTY__arP', '_raTY__arP', ''],

    ['_mtOBJ__arP', '_raOBJ__arP', ''],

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

