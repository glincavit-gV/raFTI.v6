<?php
$vals = ["В p002a-0h, preg_replace — тест ( str1 - asd'd asdads''as \\f asad\'sdsfs\n str2 - sfs'dfs)", "a''b", "a\\b", "a\\'b", "a\\\\b", "O'Brien", "a'", "a\\"];
foreach($vals as $cn_VAL){
 $s = "'". preg_replace("/([\\\\])(?!['\\\\])/", "\\\\\\\\" , preg_replace("/(?<![\\'])(['])(?!['])/", "''", $cn_VAL)) . "'";
 $s2=strtr($s, ["\\" => "\\\\"]);
 echo json_encode([$cn_VAL,$s,$s2],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),"\n";
}
