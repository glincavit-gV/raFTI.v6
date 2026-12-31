<?php
$ParentDIR = dirname(__DIR__);
include_once "$ParentDIR/_m0_RA/_o001a_raCore__acPP_meta.php";
include_once "$ParentDIR/_m0_RA/_o0R2a_raRES__acPP_ini.php";

function _mtCore_iniTables($stop_SQL = 0) { $pp = 'p202a-0a';
  global $RA;
  $RA[RA_sql_stop] = $stop_SQL;
  $_MT_ref = "_MT";
  $_MT_ver = "0.1.$_MT_ref wind-up";
  if (!$stop_SQL) {
    //du($_OM_ver, $_OM_ref, $pp);
    duv($_MT_ver, $_MT_ref, $pp);
  }
  $src__ar['_mtTY__arP'] = [
 //  NOT NULL ==== NOT NULL === NULL ======= NOT NULL ==== NOT NULL ==== NOT NULL ==== NOT NULL
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'val__tyFLD', 'rule__EXPR', 'te__EXPR'],
    ['_atOM', '_OM', '', 'at -- one of the basic universe entity -- some more important then _OM in real context but not in virtual one', '__enZB', '_AA , _cxN._NA , _sUz', '_/ds'],
    ['_atMOL', '_atOM', '', 'molecule -- combynations of _atOM', '__enZB', '_cxN._XA , _AT , _sUz', '_/ds'],
    ['_molMAT', '_atMOL', '', 'matter -- some compositions of _atMOL', '__enZB', '_cxN._NA , _AT , _sUz', '_/ds'],
    ['_matBIO', '_molMAT', '', 'biotic matter', '__enZB', '_cxN._NA , _AT , _sUz', '_/ds'],
    ['_matABIO', '_molMAT', '', 'abiotic matter', '__enZB', '_cxN._NA , _AQ , _sUz', '_/ds'],
    ['_bioPLANT', '_matBIO', '', 'plant', '__enZB', '_cxN._NA , _AA , _sUz', '_/ds'],
    ['_bioANIM', '_matBIO', '', 'animal', '__enZB', '_cxN._NA , _AQ , _sUz', '_/ds'],
    ['_bioFUNGI', '_matBIO', '', 'fungi', '__enZB', '_cxN._NA , _AA , _sUz', '_/ds'],
    ['_bioBACT', '_matBIO', '', 'bacteria', '__enZB', '_cxN._NA , _AQ , _sUz', '_/ds'],
    ['_bioVIRUS', '_matBIO', '', 'virus', '__enZB', '_cxN._NA , _AA , _sUz', '_/ds'],
    ['_animHUM', '_bioANIM', '', 'human', '__enZB', '_cxN._NA , _AT , _sUz', '_/ds'],
    ['_animDOG', '_bioANIM', '', 'dog', '__enZB', '_cxN._NA , _AA , _sUz', '_/ds'],
    ['_humBODY', '_animHUM', '', 'body', '__enZB', '_cxN._NA , _AQ , _sUz', '_/ds'],
    ['_humPSIH', '_animHUM', '', 'psiho', '__enZB', '_cxN._NA , _AQ , _sUz', '_/ds'],
    ['__humPATHO', '_animHUM', '', 'pathology', '__enZB', '_cxN._NA , _AP , _sUz', '__/ds'],
    ['_humDISORD', '_animHUM', '', 'disorder', '__enZB', '_cxN._NA , _APS , _sUz', '_/ds'],
    ['_humSYMPT', '_animHUM', '', 'symptom', '__enZB', '_cxN._NA , _AP , _sUz', '_/ds'],
    ['__humSTATE', '_animHUM', '', 'statet', '__enZB', '_cxN._NA , _AP , _sUz', '__/ds'],
    ['_dogBODY', '_animDOG', '', 'body', '__enZB', '_cxN._NA , _AQ , _sUz', '_/ds'],
    ['_hmbINTE', '_humBODY', '', 'Integumentary system', '__enZB', '_cxN._CT , _AQ , _sUz', '_/ds'],
    ['_hmbSCEL', '_humBODY', '', 'Sceletal system', '__enZB', '_cxN._CT , _AQ , _sUz', '_/ds'],
    ['_hmbMUSC', '_humBODY', '', 'Muscular system', '__enZB', '_cxN._CT , _AQ , _sUz', '_/ds'],
    ['_hmbNERV', '_humBODY', '', 'Nervous system', '__enZB', '_cxN._CT , _AQ , _sUz', '_/ds'],
    ['_hmbENDO', '_humBODY', '', 'Endocrine system', '__enZB', '_cxN._CT , _AQ , _sUz', '_/ds'],
    ['_hmbCARDI', '_humBODY', '', 'Cardiovascular system', '__enZB', '_cxN._CT , _AP , _sUz', '_/ds'],
    ['_hmbLYMPH', '_humBODY', '', 'Lymphatic system', '__enZB', '_cxN._CT , _AP , _sUz', '_/ds'],
    ['_hmbRASPI', '_humBODY', '', 'Raspiratory system', '__enZB', '_cxN._CT , _AP , _sUz', '_/ds'],
    ['_hmbDIGES', '_humBODY', '', 'Digestive system', '__enZB', '_cxN._CT , _AP , _sUz', '_/ds'],
    ['_hmbURIN', '_humBODY', '', 'Urinary system', '__enZB', '_cxN._CT , _AQ , _sUz', '_/ds'],
    ['_hmbMASC', '_humBODY', '', 'Masculin reproductive system', '__enZB', '_cxN._CT , _AQ , _sUz', '_/ds'],
    ['_hmbFEMI', '_humBODY', '', 'Feminin reproductive system', '__enZB', '_cxN._CT , _AQ , _sUz', '_/ds'],
    ['_pathoLith', '__humPATHO', '', 'Lithiasis', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_pathoDipres', '__humPATHO', '', 'Dipression - dipressive disorder', '__enZB', '_cxNT._NA , _APS , _sHz', '_/ds'],
    ['_pathoDefect', '__humPATHO', '', 'Defect', '__enZB', '_cxNT._NA , _APS , _sHz', '_/ds'],
    ['_pathoDeform', '__humPATHO', '', 'Deformation', '__enZB', '_cxNT._NA , _APS , _sHz', '_/ds'],
    ['_pathoInsuf', '__humPATHO', '', 'Insufficiency', '__enZB', '_cxNT._NA , _AP , _sHz', '_/ds'],
    ['_disordDislex', '__humPATHO', '_humDISORD', 'Dislexia - a form of neurodivergence', '__enZB', '_cxF._NA , _APS , _sHz', '_/ds'],
    ['_disordDisgraph', '__humPATHO', '_humDISORD', 'Disgraphia - a form of neurodivergence', '__enZB', '_cxF._NA , _AO , _sHz', '_/ds'],
    ['_urinR_nephr', '_hmbURIN', '_altRight', 'nephr', '__enZB', '_cxN._NA , _cxF._NS , _sUs', '_/ds/_/dso:_AA'],
    ['_urinL_nephr', '_hmbURIN', '_altLeft', 'nephr', '__enZB', '_cxN._NA , _cxF._NS , _sUs', '_/ds/_/dso:_AA'],
    ['_urinR_uter', '_hmbURIN', '_altRight', 'ureter', '__enZB', '_cxN._NA , _cxF._NS , _sUs', '_/ds/_/dso:_AS:_IT'],
    ['_urinL_uter', '_hmbURIN', '_altLeft', 'ureter', '__enZB', '_cxN._NA , _cxF._NS , _sUs', '_/ds/_/dso:_AS:_IT'],
    ['_urinBlad', '_hmbURIN', '', 'bladder', '__enZB', '_cxN._NA , _AQ , _sHz', '_/ds'],
    ['_urinUret', '_hmbURIN', '', 'urethra', '__enZB', '_cxN._NA , _AQ , _sHz', '_/ds'],
    ['_cardR_vent', '_hmbCARDI', '_altRight', 'ventricle', '__enZB', '_cxN._NQ , _cxF._NS , _sUs', '_/ds/_/dso:_AQ'],
    ['_cardL_vent', '_hmbCARDI', '_altLeft', 'ventricle', '__enZB', '_cxN._NQ , _cxF._NS , _sUs', '_/ds/_/dso:_AQ'],
    ['_cardR_atri', '_hmbCARDI', '_altRight', 'atrium', '__enZB', '_cxN._NQ , _cxF._NS , _sUs', '_/ds/_/dso:_AQ'],
    ['_cardL_atri', '_hmbCARDI', '_altLeft', 'atrium', '__enZB', '_cxN._NQ , _cxF._NS , _sUs', '_/ds/_/dso:_AQ'],
    ['_card_TV', '_hmbCARDI', '', 'tricuspid valve', '__enZB', '_cxN._NQ , _WR , _sUs', '_/dsx/_/dsn'],
    ['_card_MV', '_hmbCARDI', '', 'mitral valve', '__enZB', '_cxN._NQ , _WR , _sUs', '_/dsx/_/dsn'],
    ['_card_AV', '_hmbCARDI', '', 'aortic valve', '__enZB', '_cxN._NQ , _WR , _sUs', '_/dsx/_/dsn'],
    ['_cardB_aort', '_hmbCARDI', '_altBig', 'aort', '__enZB', '_cxN._NQ , _cxF._NS , _sUs', '_/ds/_/dso:_AA'],
    ['_cardB_vena', '_hmbCARDI', '_altBig', 'vena', '__enZB', '_cxN._NQ , _cxF._NS , _sUs', '_/ds/_/dso:_AA'],
    ['_cardL_aort', '_hmbCARDI', '_altLit', 'aort', '__enZB', '_cxN._NQ , _cxF._NS , _sUs', '_/ds/_/dso:_AA'],
    ['_cardL_vena', '_hmbCARDI', '_altLit', 'vena', '__enZB', '_cxN._NQ , _cxF._NS , _sUs', '_/ds/_/dso:_AA'],
    ['_diges_mouth', '_hmbDIGES', '', 'mouth', '__enZB', '_cxN._NA , _AA , _sss', '_/dsx/_/dsn'],
    ['_diges_esoph', '_hmbDIGES', '', 'Esophagus', '__enZB', '_cxN._NA , _AP , _sss', '_/dsx/_/dsn'],
    ['_diges_liver', '_hmbDIGES', '', 'liver', '__enZB', '_cxN._NA , _AA , _sss', '_/dsx/_/dsn'],
    ['_diges_stom', '_hmbDIGES', '', 'Stomach', '__enZB', '_cxN._NA , _AQ , _sss', '_/dsx/_/dsn'],
    ['_diges_gall', '_hmbDIGES', '', 'gallblader', '__enZB', '_cxN._NA , _AQ , _sss', '_/dsx/_/dsn'],
    ['_diges_pancr', '_hmbDIGES', '', 'pancreas', '__enZB', '_cxN._NA , _AP , _sss', '_/dsx/_/dsn'],
    ['_diges_intes', '_hmbDIGES', '', 'intestine', '__enZB', '_cxN._NA , _AP , _sss', '_/dsx/_/dsn'],
    ['_diges_cecum', '_hmbDIGES', '', 'cecum', '__enZB', '_cxN._NA , _AP , _sss', '_/dsx/_/dsn'],
    ['_diges_rectum', '_hmbDIGES', '', 'rectum', '__enZB', '_cxN._NA , _APS , _sss', '_/dsx/_/dsn'],
    ['_diges_anus', '_hmbDIGES', '', 'anus', '__enZB', '_cxN._NA , _AP , _sss', '_/dsx/_/dsn'],
    ['__tyURIN', '_raTY', '_hmbURIN', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_urinL_nephr_Lith', '__tyURIN', '_urinL_nephr + _pathoLith', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', 'dsx/_/dsn'],
    ['__tyPSIH', '_raTY', '_humPSIH', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_psih_nerv_Dipres', '__tyPSIH', '_hmbNERV + _pathoDipres', '', '__enZB', '_cxNT._NA , _cxF._NA , _ssH', '_/dsx/_/dsn/_/dso:_cxF._NA'],
    ['__tyNERV', '_raTY', '_hmbNERV', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_nerv_Dislex', '__tyNERV', '_disordDislex', '', '__enZB', '_cxNT._NA , _cxF._NA , _sHz', '_/dsx/_/dsn'],
    ['_nerv_Disgraph', '__tyNERV', '_disordDisgraph', '', '__enZB', '_cxNT._NA , _cxF._NA , _sHz', '_/dsx/_/dsn'],
    ['__tyCARD', '_raTY', '_hmbCARDI', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NQ , _sUz', '__/ds'],
    ['_cardL_vent_Deform', '__tyCARD', '_cardL_vent + _pathoDeform', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', 'dsx/_/dsn'],
    ['_card_AV_Defect', '__tyCARD', '_card_AV + _pathoDefect', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', 'dsx/_/dsn'],
    ['_card_MV_Insuf', '__tyCARD', '_card_MV + _pathoInsuf', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', 'dsx/_/dsn'],
    ['_cardB_vena_Insuf', '__tyCARD', '_cardB_vena + _pathoInsuf', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', 'dsx/_/dsn'],
    ['__tyDIGES', '_raTY', '_hmbDIGES', ' -- types name : __enZB', '__evQB', '_cxN._NA , _cxF._NA , _sUz', '__/ds'],
    ['_diges_gall_Lith', '__tyDIGES', '_diges_gall + _pathoLith', '', '__enZB', '_cxFU._UA , _cxF._NA , _zHz', 'dsx/_/dsn'],
    ['__tyPIMT', '_raTY', '_m2_MT', 'person in  -- state - phisic/juridic/registered name : __arP', '__evQB', '_cxN._NA , _WR:_cxFO._AA , _sUU', '__/ds'],
    ['_pimtPatient', '__tyPIMT', '', 'patient', '__enZB', '_cxNT._NA , _AA , _sHz', '_/ds'],
    ['_pimtMedic', '__tyPIMT', '', 'medic', '__enZB', '_cxNT._NA , _AA , _sHz', '_/ds'],
    ['_humsNorm', '__humSTATE', '', 'normal', '__enZB', '_cxNT._AQ , _AQ , _sHz', '_/ds'],
    ['_humsMini', '__humSTATE', '', 'mini pathology', '__enZB', '_cxNT._AQ , _AQ , _sHz', '_/ds'],
    ['_humsMidi', '__humSTATE', '', 'midi pathology', '__enZB', '_cxNT._AQ , _AQ , _sHz', '_/ds'],
    ['_humsMaxi', '__humSTATE', '', 'maxi pathology', '__enZB', '_cxNT._AQ , _AQ , _sHz', '_/ds'],
    ['_humsDelet', '__humSTATE', '', 'delete chirurgicaly', '__enZB', '_cxNT._AQ , _AP , _sHz', '_/ds'],
    ['_humsRestor', '__humSTATE', '', 'restored', '__enZB', '_cxNT._AQ , _APS , _sHz', '_/ds'],
    ['_humsAdopt', '__humSTATE', '', 'adoptation', '__enZB', '_cxNT._AQ , _AP , _sHz', '_/ds'],
    
  ];
  $src__ar['_mtOBJ__arP'] = [
    // if the __tyAR like object is agg register wich spaning other agg registaer space then it's cxF__EXPR must refer to it
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'val__tyFLD', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'ext__bvKB', 'fcc__svQB'],
    ['_mtCore__arS', '_m2_MT', '_a0_Core', ' -- main aggregate unic number register for this module', '__enZB', '_cxNO._AA , _cxFO._AA , _szz',
      '_/ds/__/dst', '__arS', 'COMMENT onA_MOD _mod__arS', 'o200a'],
    ['_mtCore__arSD_DS', '_m2_MT', '_a0_Core', 'Designation Shortest -- main aggregate detalisation', '__enZB', '_cxNO._AA , _cxFO._AA , _szz',
      '_/ds/__/dst/_/dso:_WR', '__arSD', 'COMMENT onB_MOD _mod__DS', 'o200b'],
    //_mtTY__arP is spaning _raTY__arP
    ['_mtTY__arP', '_m2_MT', '_raTY__arP', '', '__enZB', '_cxNO._AA , _cxF._NA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o220a'],
    ['_mtOBJ__arP', '_m2_MT', '_raOBJ__arP', '', '__enZB', '_cxNO._AA , _cxF._NA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o230a'],
    ['_mtEXPR__arS', '_m2_MT', '_aX_EXPR', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o2X0a'],
    ['_mtEXPR__acSG', '_m2_MT', '_aX_EXPR', 'grid of references', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__acSG', '', 'o2X1a'],
    ['_mtPER__arP', '_m2_MT', '_raPER__arP', '', '__enZB', '_cxNO._AA , _cxF._NA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o250a'],
    ['_mtCON__arP', '_m2_MT', '_raCON__arP', '', '__enZB', '_cxNO._AA , _cxF._NA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o260a'],
    ['_mtRES__arP', '_m2_MT', '_raRES__arP', '', '__enZB', '_cxNO._AA , _cxF._NA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o2R0a'],
    ['_mtRES__acPG_chat', '_m2_MT', '_raRES__arP', 'chat like file.md in _mtRES__arP', '__enZB', '_cxNO._AA , _cxF._NA , _sUz', '_/ds/__/dst/_/dso:_AA',
      '__acPG', 'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o2R2a'],
    ['_mtBODY__arS', '_m2_MT', '_a7_BODY', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o270a'],
    ['_mtUROL__arS', '_m2_MT', '_a8_UROL', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o280a'],
    ['_mtPSIH__arS', '_m2_MT', '_a9_PSIH', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o290a'],
    ['_mtCHIR__arS', '_m2_MT', '_aA_CHIR', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o2A0a'],
    ['_mtCARD__arS', '_m2_MT', '_aB_CARD', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o2B0a'],
    ['_mtNEUR__arS', '_m2_MT', '_aC_NEUR', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o2C0a'],
     // _mtCore__arS
    ['_arS', '_mtCore__arS', '_hieV', 'secondary register functor', '__enZB', '_ZZ , _ZZ , _zzz', '_/dst', '__arS', 'NOT NULL', ''],
    ['PK_arS', '_mtCore__arS', '_arS', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    // _mtCore__arSD_DS
    ['cn__arS', '_mtCore__arSD_DS', '_cN:_hieV', 'reference to secondary register', '__enZB', '_cxF._AA , _ZZ , _ssz', 'ds/__/dst', '__arS', 'NOT NULL', ''],
    ['_arSDS', '_mtCore__arSD_DS', '__arS:_hieV', ' -- secondary register ds functor', '__enZB', '_cxFT._AA , _cxNO._AA , _zzz', '_/ds', '__bvPQ', 'NOT NULL', ''],
    ['PK_cn__arS', '_mtCore__arSD_DS', 'cn__arS', '', '__enZB', '_ZZ , _cxFU._UA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    ['UK_arSDS', '_mtCore__arSD_DS', '_arSDS', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'UK_', '', ''],
    ['FU_mtCore__arSD_DS_cn', '_mtCore__arSD_DS', 'cn__arS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_mtCore__arS (_arS) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _mtEXPR__arS
    ['FU_mtEXPR__arS_cn', '_mtEXPR__arS', 'cn__arS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_mtCore__arSD_DS (cn__arS) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_mtEXPR__arS_tySEP', '_mtEXPR__arS', 'cn__tySEP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxFT._AA', 'FK_', '_raTY__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _mtEXPR__acSG
    ['par__arS', '_mtEXPR__acSG', '_hieV', 'parent', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__arS', 'NOT NULL', ''],
    ['chi__arS', '_mtEXPR__acSG', '_hieV', 'child', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__arS', 'NOT NULL', ''],
    ['PKM_mtEXPR__acSG_par', '_mtEXPR__acSG', 'par__arS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz', 'dst/ds/_/dso:_cxF._AA', 'PKM_', '', ''],
    ['FU_mtEXPR__acSG_par', '_mtEXPR__acSG', 'par__arS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_mtEXPR__arS (cn__arS) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_mtEXPR__acSG_chi', '_mtEXPR__acSG', 'chi__arS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_mtCore__arSD_DS (cn__arS) ON UPDATE CASCADE', ''],

  ];

  $src__obj['_raOBJ__acPG_hie'] = [
    ['par__OBJ', 'chi__OBJ', 'multi__OBJ'],

    ['_mtCore__arS', '_arS', ''],
    ['_mtCore__arS', 'cre__dsDB', ''],
    ['_mtCore__arS', 'upd__dsDB', ''],
    ['_mtCore__arS', 'PK_arS', ''],

    ['_mtCore__arSD_DS', 'cn__arS', ''],
    ['_mtCore__arSD_DS', '_arSDS', ''],
    ['_mtCore__arSD_DS', 'PK_cn__arS', ''],
    ['_mtCore__arSD_DS', 'UK_arSDS', ''],
    ['_mtCore__arSD_DS', 'FU_mtCore__arSD_DS_cn', ''],

    ['_mtTY__arP', '_raTY__arP', ''],

    ['_mtOBJ__arP', '_raOBJ__arP', ''],

    ['_mtPER__arP', '_raPER__arP', ''],

    ['_mtCON__arP', '_raCON__arP', ''],

    ['_mtRES__arP', '_raRES__arP', ''],
    ['_mtRES__acPG_chat', '_raRES__acPG_chat', ''],

    ['_mtEXPR__arS', 'cn__arS', ''],
    ['_mtEXPR__arS', '_cnt__nuZB', ''],
    ['_mtEXPR__arS', 'cn__tySEP', ''],
    ['_mtEXPR__arS', 'PK_cn__arS', ''],
    ['_mtEXPR__arS', 'FU_mtEXPR__arS_cn', ''],
    ['_mtEXPR__arS', 'FK_mtEXPR__arS_tySEP', ''],

    ['_mtEXPR__acSG', 'par__arS', ''],
    ['_mtEXPR__acSG', 'row__nuZB', ''],
    ['_mtEXPR__acSG', 'chi__arS', ''],
    ['_mtEXPR__acSG', 'PKM_mtEXPR__acSG_par', 'row__nuZB'],
    ['_mtEXPR__acSG', 'FU_mtEXPR__acSG_par', ''],
    ['_mtEXPR__acSG', 'FK_mtEXPR__acSG_chi', ''],

  ];
  $src__obj['_raOBJ__arPD_seg'] = [
    ['cn__arS'],
    ['_mtCore__arS'], ['_mtEXPR__arS'], 
  ];

  $src__ar['_mtPER__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD', 'ym__nuDB'],
    ['@moreitatiana', '_OM', '', 'Morei Tatiana', '_AA , _AA , _sss', '@/ds', '_pijPhis', '__enZB', 0],
    
  ];

  $src__ar['_mtCON__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    ['moreitatiana@yahoo.com', '@moreitatiana', 'yahoo.com', '', '_cxN._AA , _cxFU._UA , _zzz', 'dsx/@/dsn', '_cpMail', '__enZB'],
    ['078063076', '@moreitatiana', '', '(+373) 78063076', '_ZZ , _ZA:_AA , _zzz', '0/dsn', '_cpGSM', '__enZB'],
    
  ];

  $_src__ar['_mtDIAG__arS'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD', 'cn__humSTATE', 'ym__nuDB'],
    ['_AD_midi_disordDis__NERV', '_AD', '_disordDislex + _disordDisgraph', 'duplex disorder', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMidi', 0],
    ['@gV_AD_midi_disordDis', '@gV', '_AD_midi_disordDis__NERV', 'school teachers and meself began treatment me for this', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMidi', 196709],
    ['_AS_mini_pathoDipres__NERV', '_AS', '_pathoDipres', 'singlet pathology', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMini', 0],
    ['@gV_AS_mini_pathoDipres', '@gV', '_AS_mini_pathoDipres__NERV', '1-st after complex project "Grapphic System for NTV"', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMini', 199010],
    ['_AS_midi_pathoDipres__NERV', '_AS', '_pathoDipres', 'singlet pathology', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMidi', 0],
    ['@gV_AS_midi_pathoDipres', '@gV', '_AS_midi_pathoDipres__NERV', '2-nd after complex project "Training system for MO"', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMidi', 199611],
    ['_AD_maxi_pathoDipres__NERV', '_AD', '_pathoDipres', 'duplex pathology + dental', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMaxi', 0],
    ['@gV_AD_maxi_pathoDipres', '@gV', '_AD_maxi_pathoDipres__NERV', '3-rd after mother die', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMaxi', 201602],
    ['_AS_maxi_pathoDipres__NERV', '_AS', '_pathoDipres', 'singlet pathology', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMaxi', 0],
    ['@gV_AS_maxi_pathoDipres', '@gV', '_AS_maxi_pathoDipres__NERV', '4-th during pandemia', '_AA , _AA , _sss', '@/ds', '__tyNERV', '__enZB','_humsMaxi', 201906],
    
  ];

  $_src__ac['_mtDIAG__acSG_anamnes'] = [
    ['cn__DIAG', 'row__nuSB', 'cn__humSTATE', 'patho__EXPR', 'expl__svKB', 'ym__nuDB', 'res__LINK'],
    ['_AD_midi_disordDis__NERV', 0, '_humsMini', '_disordDislex', 'послоговый способ чтения', 0, ''],
    ['_AD_midi_disordDis__NERV', 1, '_humsMini', '_disordDislex', 'чтение «по догадке»', 0, ''],
    ['_AD_midi_disordDis__NERV', 2, '_humsMini', '_disordDislex', 'испытывает трудности при пересказе', 0, ''],
    ['_AD_midi_disordDis__NERV', 3, '_humsMaxi', '_disordDisgraph', 'заменяет слоги или буквы схожими по звучанию', 0, ''],
    ['_AD_midi_disordDis__NERV', 4, '_humsMaxi', '_disordDisgraph', 'Не дописывает или пишет лишние буквы, переставляет их местами', 0, ''],
    ['_AD_midi_disordDis__NERV', 5, '_humsMaxi', '_disordDisgraph', 'Заменяет буквы по оптическому сходству', 0, ''],
    ['_AD_midi_disordDis__NERV', 6, '_humsMaxi', '_disordDisgraph', 'пропускает слова, слитно пишет предлоги или слова', 0, ''],
    ['_AD_midi_disordDis__NERV', 7, '_humsMaxi', '_disordDisgraph', 'неправильно определяет конец предложения, не ставит точки и знаки препинания.', 0, ''],
    ['@gV_AD_midi_disordDis', 0, '_humsAdopt', '_AD_midi_disordDis__NERV', 'Учителя в школе стали меньше наказывать за память, а задавать подготовку рефератов', 197609, ''],
    ['@gV_AS_mini_pathoDipres', 0, '_humsMini', '_pathoDipres', 'тоска, чувство внутренней пустоты, апатия, раздражительность, тревога.', 199010, ''],
    ['@gV_AS_mini_pathoDipres', 1, '_humsMini', '_pathoDipres', 'исчезает радость от хобби, встреч', 199104, ''],
    ['@gV_AS_mini_pathoDipres', 2, '_humsRestor', '_pathoDipres', 'прошла после устройства в новую организацию - AFN SRL', 199110, ''],
    ['@gV_AS_midi_pathoDipres', 0, '_humsMidi', '_pathoDipres', 'тоска, чувство внутренней пустоты, апатия, раздражительность, тревога, исчезает радость от хобби, встреч', 199611, ''],
    ['@gV_AS_midi_pathoDipres', 1, '_humsRestor', '_pathoDipres', 'прошла после начала нового проеета - IMCO SRL', 199707, ''],
    ['@gV_AD_maxi_pathoDipres', 0, '_humsMaxi', '_pathoDipres', 'тоска, чувство внутренней пустоты, апатия, раздражительность, тревога, исчезает радость от хобби, встреч', 201602, ''],
    ['@gV_AD_maxi_pathoDipres', 1, '_humsMaxi', '_pathoDipres', 'чувство вины, ощущение собственной никчемности, пессимизм насчет будущего, трудности с концентрацией и решениями', 201604, ''],
    ['@gV_AD_maxi_pathoDipres', 2, '_humsRestor', '_pathoDipres', 'прошла после устройства в новую организацию - AMTAP', 201609, ''],
    ['@gV_AS_maxi_pathoDipres', 0, '_humsMaxi', '_pathoDipres', 'раздражительность, тревога, исчезает радость от хобби, встреч', 201905, ''],
    ['@gV_AS_maxi_pathoDipres', 1, '_humsMaxi', '_pathoDipres', 'чувство вины, ощущение собственной никчемности, пессимизм насчет будущего, трудности с концентрацией и решениями', 201906, ''],
    ['@gV_AS_maxi_pathoDipres', 2, '_humsMaxi', '_pathoDipres', 'постоянная усталость и упадок сил, бессонница или сонливость', 201907, ''],
    ['@gV_AS_maxi_pathoDipres', 3, '_humsRestor', '_pathoDipres', 'прошла после прослушивания и понимания мехнизмов депрессии Р.Сапольский и окончании карантина', 201907,
      'https://ru.scribd.com/document/909290890/Robert-Sapolsky-the-Biology-and-Psychology-of-Depression'],

  ];
  
  _raCore_loadTables($src__ar, [], $src__obj);
  $RA[RA_sql_stop] = 0;

}

