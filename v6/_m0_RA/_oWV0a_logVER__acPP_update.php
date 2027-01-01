<?php
function _logVER_update() {
  $tab__arT = __get_table('_logVER__arT');
  $tab__acTG = __get_table('_logVER__acTG_build');
  $sql = //_wRA_LOG._oWV0a_logVER__arT
"SELECT 
    _arT, ref__svPQ, major__nuDB, minor__nuDB, expl__svKB, cre__dsDB,
    GREATEST(COALESCE(max_build__nuDB, 0), CAST(new_build__nuDB AS UNSIGNED)) AS clac_build__nuDB
  FROM (  
    SELECT * FROM ( VALUES  
      ('_arT','ref__svPQ','major__nuDB','minor__nuDB','new_build__nuDB','expl__svKB','cre__dsDB'),

	 (4294967246,'@gV / ASUS-960 / _MT',0,1,5,'_MT wind-up','2027-01-01 13:22:51.000'),
	 (4294967247,'@gV / webdev3.work.deeplace.md / _MT',0,1,4,'_MT wind-up','2026-12-30 13:53:04.000'),
	 (4294967248,'@gV / webdev3.work.deeplace.md / _MT',0,0,21,'_MT initial description','2026-12-29 12:04:54.000'),
	 (4294967249,'@gV / ASUS-960 / _MT',0,0,6,'_MT initial description','2026-12-28 20:24:09.000'),
	 (4294967250,'@gV / ASUS-960 / _RA',1,4,47,'_RA updates to _raRES__acPG_chat and __tyCHAT','2026-12-12 20:38:10.000'),
	 (4294967251,'@gV / webdev3.work.deeplace.md / _RA',1,4,46,'_RA updates to _raRES__acPG_chat and __tyCHAT','2026-12-11 17:04:24.000'),
	 (4294967252,'@gV / ASUS-960 / _raDS',1,4,180,'_raDS _raDS integral test _chatQUE','2026-12-08 01:38:44.000'),
	 (4294967253,'@gV / ASUS-960 / _RA',1,3,16,'_RA updates to _raRES__acPG_chat and __tyCHAT','2026-12-08 01:30:22.000'),
	 (4294967254,'@gV / webdev3.work.deeplace.md / _raDS',1,4,179,'_raDS _raDS integral test _chatQUE','2026-12-03 15:07:05.000'),

	    (4294967255,'@gV / webdev3.work.deeplace.md / _RA',1,3,18,'_RA updates to _raRES__acPG_chat and __tyCHAT','2026-12-03 14:10:52.000'),
      (4294967256,'@gV / webdev3.work.deeplace.md / _raDS',1,3,1,'_raDS new _raDS disign with modiviers as 4-th dimension of rules','2026-11-27 16:26:43.000'),
      (4294967257,'@gV / webdev3.work.deeplace.md / _raDS',1,2,189,'_raDS adjust dso template','2026-11-20 17:00:46.000'),
      (4294967258,'@gV / webdev3.work.deeplace.md / _RA',1,2,10,'_RA init _raLOC, _raCON, _raRES','2026-11-20 16:55:34.000'),
      (4294967260,'@gV / webdev3.work.deeplace.md / _RA',1,1,4,'_RA new _logVER_arTD_test data strub','2026-11-11 13:40:37.000'),
      (4294967261,'@gV / webdev3.work.deeplace.md / _raDS',1,1,11,'_raDS new __sepWORD','2026-10-24 14:51:13.000'),
      (4294967262,'@gV / webdev3.work.deeplace.md / _RA',1,0,2,'_RA class - squeak up','2026-10-21 12:51:25.000'),
      (4294967263,'@gV / webdev3.work.deeplace.md / _raDS',1,0,7,'_raDS test integral','2026-10-21 09:42:02.000'),
      (4294967264,'@gV / ASUS-960 / _raDS',1,0,0,'_raDS test integral','2026-10-20 23:21:04.000'),
      (4294967265,'@gV / ASUS-960 / _raDS',0,18,47,'_raDS test All - edit rule _IT - _mW_LOG','2026-10-20 19:24:49.000'),
      (4294967266,'@gV / webdev3.work.deeplace.md / _raDS',0,18,1,'_raDS test All - edit rule _IT - _mW_LOG','2026-10-20 18:04:48.000'),
      (4294967267,'@gV / webdev3.work.deeplace.md / _raDS',0,17,40,'_raDS test All - new _numR','2026-10-20 12:15:48.000'),
      (4294967268,'@gV / ASUS-960 / _raDS',0,16,11,'_raDS test All - new cxNT','2026-10-19 21:12:27.000'),
      (4294967269,'@gV / webdev3.work.deeplace.md / _raDS',0,15,48,'_raDS test All - new recursive - only for_numA','2026-10-19 10:36:50.000'),
      (4294967270,'@gV / ASUS-960 / _raDS',0,15,21,'_raDS test All - new recursive - only for_numA','2026-10-18 01:01:21.000'),
      (4294967271,'@gV / ASUS-960 / _raDS',0,14,36,'_raDS test All','2026-10-17 20:43:20.000'),
      (4294967272,'@gV / ASUS-960 / _raDS',0,13,17,'._raDS test All','2026-10-17 19:52:07.000'),
      (4294967274,'@gV / ASUS-960 / _raDS',0,12,17,'._raDS test All','2026-10-17 19:48:26.000'),
      (4294967276,'@gV / ASUS-960 / _raDS',0,11,2,'._raDS t2._raALT','2026-10-17 18:42:01.000'),
      (4294967278,'@gV / webdev3.work.deeplace.md / _raDS',0,11,10,'._raDS t2._raALT','2026-10-17 14:49:27.000'),
      (4294967279,'@gV / webdev3.work.deeplace.md / _raDS',0,10,1,'_raDS t2','2026-10-17 14:29:13.000'),
      (4294967280,'@gV / webdev3.work.deeplace.md / _raDS',0,9,28,'_raDS class - wind up','2026-10-17 12:39:28.000'),
      (4294967281,'@gV / webdev3.work.deeplace.md / _RA',0,9,0,'_RA class - wind up','2026-10-17 12:39:17.000'),
      (4294967282,'@gV / webdev3.work.deeplace.md / _raDS',0,6,0,'_raDS class - wind up','2026-10-17 12:30:50.000'),
      (4294967283,'@gV / webdev3.work.deeplace.md / _raDS',0,8,2,'_raDS class - wind up','2026-10-17 11:27:16.000'),
      (4294967286,'@gV / webdev3.work.deeplace.md / _RA',0,8,0,'_RA class - wind up','2026-10-17 11:22:51.000'),
      (4294967287,'@gV / webdev3.work.deeplace.md / _RA',0,6,1,'_RA class - wind up','2026-10-17 11:01:29.000'),
      (4294967288,'@gV / webdev3.work.deeplace.md / _raDS',0,7,4,'_raDS class - wind up','2026-10-17 10:58:51.000'),
      (4294967290,'@gV / webdev3.work.deeplace.md / _RA',0,4,0,'Creating DS class - init','2026-10-13 18:01:24.000'),
      (4294967291,'@gV / webdev3.work.deeplace.md / _RA',0,3,6,'Creating DB objects - populatte obj(hie/seg)','2026-10-13 15:40:36.000'),
      (4294967292,'@gV / webdev3.work.deeplace.md / _RA',0,2,3,'Creating DB objects - with log going backward','2026-10-13 13:38:40.000'),
      (4294967293,'@gV / webdev3.work.deeplace.md / _RA',0,1,2,'Creating DB objects - with separat log','2026-10-13 12:04:30.000'),
      (4294967295,'@gV / webdev3.work.deeplace.md / _RA',0,0,1,'Creating DB objects','2026-10-13 11:54:51.000')
    ) as t1
      left join (
        select cn__VER, max(build__nuDB) as max_build__nuDB
        from $tab__acTG
        group by cn__VER
      ) as t2 on t2.cn__VER = t1._arT
    where _arT <> '_arT'
  ) as b1"
  ;
  if (strpos($sql, ';') !== false) {
    dz("Error sql to update _oWV0a_logVER__arT : \n$sql\n");
  }  
  $sql =
"INSERT INTO $tab__arT
    (`_arT`, ref__svPQ, major__nuDB, minor__nuDB, expl__svKB, cre__dsDB, build__nuDB)
  $sql
  ON DUPLICATE KEY UPDATE
    ref__svPQ   = b1.ref__svPQ, 
    major__nuDB = b1.major__nuDB, 
    minor__nuDB = b1.minor__nuDB, 
    expl__svKB  = b1.expl__svKB,
    build__nuDB = GREATEST(
        COALESCE($tab__arT.build__nuDB, 0), 
        VALUES(build__nuDB)
    )
  ";
  //echo $sql;
  db_query($sql);
}

function _logVER_update_DB_RA_v1_4() {
  global $RA;
  $tab__acTG = __get_table('_logVER__acTG_test_raDS_srcRET');
  $sql =
    "ALTER TABLE $tab__acTG
	CHANGE log__nuZB log__enZB tinyint(3) unsigned DEFAULT 0 NOT NULL,
	CHANGE level__nuZB level__enZB tinyint(3) unsigned DEFAULT 0 NOT NULL
  ";
  db_query($sql);
}
