<?php
include_once '_o001a_raCore__acPP_meta.php';
include_once '_o0R2a_raRES__acPP_ini.php';

const RA_raTY__DS_cn__DS = 0;
const RA_raTY__DS_cxN__DS = 1;
const RA_raOBJ__acPG_hie_par__OBJ = 0;
const RA_raOBJ__acPG_hie_chi__OBJ = 1;
const RA_raOBJ__acPG_hie_multi__OBJ = 2;

function _raCore_iniTables($stop_SQL = 0) { $pp = 'p002a-0a';
  global $RA;
  $RA[RA_sql_stop] = $stop_SQL;
  $_OM_ref = "_RA";
  $_OM_ver = "1.4.$_OM_ref updates to _raRES__acPG_chat and __tyCHAT";
  $cons = 'bcdfghjklmnpqrstvwxyz';
  $son = 'aeiou';
  $src__ar['_raTY__arP'] = [
 //  NOT NULL ==== NOT NULL === NULL ======= NOT NULL ==== NOT NULL ==== NOT NULL ==== NOT NULL
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'val__tyFLD', 'rule__EXPR', 'te__EXPR'],

//                                                   === rule__EXPR ===, te__EXPR
//                                                   'dsx , dsn , dsABR'
    ['_OM', '_OM', '', 'Object Model -- ', '__enZB', '_ZZ , _WR , _UUU', '_/dsn'], // the only one and 1-st cn__DS can be used in its cxN
                                                    //_ZA - nothing for dsx part
                                                          //_WR - use all words 1-st symbol in main part of expl__bvKB (befor ( -- )) - abreviation like rule
                                                                //_UUU - convert all result part of ds to (upper case)
                                                                        //_/ds - put separator (_) in front of ds result, (/) - the template parts separator

    ['_RA', '_OM', '', 'Relate Assemblis -- global context', '__enZB', '_ZZ , _WR , _UUU', '_/dsn'],
    ['_raALT', '_RA', '', 'alternatives -- meta type', '__enZB', '_cxN._AA , _AT , _sUU', '_/ds'],
                                                                //_cxN._NA - use from (cxN - field) its (_NA - all dsn part)
                                                                          //_AT - use from (_A - any vocals/consonants) its 1-st 3 symbols
                                                                                //_sUU - convert dsx part to (lower case) all other parts to (upper case)

 //   _raDS(te__EXPR, rule__EXPR, expl__bvKB, cxN__DS, cxF__EXPR, cn__TY) - the function to generate cn__DS on template in te__EXPR by its parameters
    ['_raDS', '_RA', '', 'designation -- all type of desegnation by rules abrised in template', '__enZB', '_cxN._AA , _CD , _sUU', '_/ds'],

    ['_raTE', '_RA', '', 'template -- sub context for temlate description vs content', '__enZB', '_cxN._AA , _AD , _sUU', '_/ds'],
    ['_raTY', '_RA', '', 'types', '__enZB', '_cxN._AA , _AD , _sUU', '_/ds'],
    ['__raST', '_RA', '', 'states : __arP', '__evQB', '_cxN._AA , _AD , _sUU', '__/ds'],
    ['_raLI', '_RA', '', 'list', '__enZB', '_cxN._AA , _AD , _sUU', '_/ds'],
    ['_raHIE', '_RA', '', 'hierachy', '__enZB', '_cxN._AA , _AT , _sUU', '_/ds'],
    ['_hieSCH', '_raHIE', '_raTE', 'schema', '__enZB', '_cxN._NA , _AT , _sUU', '_/ds'],
    ['_hieI', '_raHIE', '_hieSCH', 'initiatives', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_hieM', '_raHIE', '_hieI', 'modules', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_hieA', '_raHIE', '_hieM', 'aggregates', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_hieC', '_raHIE', '_hieA', 'components', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_hieO', '_raHIE', '_hieC', 'objects', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_hieV', '_raHIE', '_hieC', 'variables -- or fields', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],

    ['_altCX_CN', '_raALT', '', 'Context/Content', '__enZB', '_cxN._NA , _LE , _sUU', '_/ds/_/dso:_LE'],
                                                                          //_LE - use (_LE - ligature by functor edge) from 1-st expl__bvKB word
                                                                          // dso:_LE - put here (dso - ds optional part) by rule(_LE) from 2-nd word

    ['_cX', '_altCX_CN', '', 'context -- ', '__enZB', '_AS , _LL , _sUU', '_/ds'],
    ['_cN', '_altCX_CN', '', 'content -- ', '__enZB', '_AS , _LL , _sUU', '_/ds'],
    ['_altMM', '_raALT', '', 'min/max -- ', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_altMIN', '_altMM', '', 'min -- ', '__enZB', '_cxN._XA , _AA , _sUU', '_/ds'],
    ['_altMAX', '_altMM', '', 'max -- ', '__enZB', '_cxN._XA , _AA , _sUU', '_/ds'],
    ['_altLR', '_raALT', '', 'left/right -- ', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_altLeft', '_altLR', '', 'left -- ', '__enZB', '_cxN._XA , _AA , _sHU', '_/ds'],
    ['_altRight', '_altLR', '', 'right -- ', '__enZB', '_cxN._XA , _AA , _sHU', '_/ds'],
    ['_altTB', '_raALT', '', 'top/bottom -- ', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_altTop', '_altLR', '', 'top -- ', '__enZB', '_cxN._XA , _AT , _sHU', '_/ds'],
    ['_altBot', '_altLR', '', 'bottom -- ', '__enZB', '_cxN._XA , _AT , _sHU', '_/ds'],
    ['_altBL', '_raALT', '', 'big/little -- ', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_altBig', '_altBL', '', 'big -- ', '__enZB', '_cxN._XA , _AT , _sHU', '_/ds'],
    ['_altLit', '_altBL', '', 'little -- ', '__enZB', '_cxN._XA , _AT , _sHU', '_/ds'],
    ['_altLI', '_raALT', '_raLI', ' -- named list of consecutive values', '__enZB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],

    //_liMIN - 26 (english letters number) as alternatives number
    ['_liMIN', '_altLI', '_altMIN', '/^[a-z]$/ -- regexp like range of values : 26', '__evZB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],

    //_liMAX 36 = 10 + 26 (digit letters number) + (english letters number) as alternatives number
    ['_liMAX', '_altLI', '_altMAX', '/^[0-9A-Z]$/ -- --//-- : 36', '__evZB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],

    ['_hieATE', '_hieA', '_raTE', 'the main aggergate like __arP templae(structure) descriptor bits number: 32', '__evZB', '_cxN._AA , _cxF._NA , _zUU', '_/ds'],

    //_ateOFF - agg. element order number
    ['_ateOFF', '_hieATE', '', 'offset -- of agg index bits start : 0', '__evZB', '_cxN._NA , _AT , _sUU', '_/ds'],

    //_ateALT - agg. alternatives like (dsa - synonyms for main ds) or (dsf - ds with fcc code)
    ['_ateALT', '_hieATE', '', 'alternatives -- of agg index bit start : 24', '__evZB', '_cxN._NA , _AT , _sUU', '_/ds'],

    //_ateSEG - the agg. fcc code
    ['_ateSEG', '_hieATE', '', 'segment -- of agg index bit start  : 26', '__evZB', '_cxN._NA , _AT , _sUU', '_/ds'],

    ['_altFUNC', '_raALT', '', 'functor for _altNUM/_altTKN -- insted of exact number is used', '__enZB', '_cxN._NA , _AQ , _sUU', '_/ds'],
    ['__eraseInn', '_altFUNC', '', 'Erase inner -- some number of symbols and return rest', '__enZB', '_AA , _AT , _sHH', '__/dsx/dsn'],
    ['__eraseInnOut', '_altFUNC', '', 'Erase innerr/outer -- some number of symbols and return rest', '__enZB', '_AA , _AT , _sHH', '__/dsx/dsn/dso:_ZA:_AT'],
    ['__extractMain', '_altFUNC', 'main__bvPQ', 'Extract reference -- return the main__bvPQ as token', '__enZB', '_AA , _cxF._AA , _sHH', '__/dsx/dsn'],
    ['__extractVal', '_altFUNC', 'val__bvPQ', 'Extract reference -- return the val__bvPQ as token', '__enZB', '_AA , _cxF._AA , _sHH', '__/dsx/dsn'],
    ['__unTuch', '_altFUNC', '', 'untuch token', '__enZB', '_AD , _AA , _sHH', '__/dsx/dsn'],

    ['_altNUM', '_raALT', '', 'numbers - human readable numbers ds', '__enZB', '_cxN._NA , _AT , _sUU', '_/ds'],
    ['_numZ', '_altNUM', '_altNUM', 'zero : 0', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numS', '_altNUM', '_altNUM', 'singlet : 1', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numB', '_altNUM', '_altNUM', 'byte -- size as in _numS : 1', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numD', '_altNUM', '_altNUM', 'duplet : 2', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numT', '_altNUM', '_altNUM', 'triplet : 3', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numQ', '_altNUM', '_altNUM', 'quadlet : 4', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numP', '_altNUM', '_altNUM', 'pintet : 5', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numPS', '_altNUM', '_numP + _numS:_altNUM', ' : 6', '__evDB', '_cxN._NA , _cxF._NR , _sUU', '_/ds'],
    ['_numPD', '_altNUM', '_numP + _numD:_altNUM', ' : 7', '__evDB', '_cxN._NA , _cxF._NR , _sUU', '_/ds'],
    ['_numO', '_altNUM', '_altNUM', 'octet : 8', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numOS', '_altNUM', '_numO + _numS:_altNUM', ' : 9', '__evDB', '_cxN._NA , _cxF._NR , _sUU', '_/ds'],
    ['_numOD', '_altNUM', '_numO + _numD:_altNUM', ' : 10', '__evDB', '_cxN._NA , _cxF._NR , _sUU', '_/ds'],
    ['_numOT', '_altNUM', '_numO + _numT:_altNUM', ' : 11', '__evDB', '_cxN._NA , _cxF._NR , _sUU', '_/ds'],
    ['_numOQ', '_altNUM', '_numO + _numQ:_altNUM', ' : 12', '__evDB', '_cxN._NA , _cxF._NR , _sUU', '_/ds'],
    ['_numOP', '_altNUM', '_numO + _numP:_altNUM', ' : 13', '__evDB', '_cxN._NA , _cxF._NR , _sUU', '_/ds'],
    ['_numH', '_altNUM', '_altNUM', 'hextet : 16', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
                                                                                          // exclude all bat last symbol
    ['_numL', '_altNUM', '__eraseInn:_altFUNC', 'last -- use last token - size as in _numS : /.(?!\b)/', '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
                                                                                          // exclude all but 1-st and last (edge)
    ['_numE', '_altNUM', '__eraseInn:_altFUNC', 'edge -- use 1-st and last tokens - size as in _numD : /.\K.*(?=.\b)/', '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
                                                                                                          // exclude nothing
    ['_numA', '_altNUM', '__eraseInn:_altFUNC', 'all -- with exception of types and options part of fields : /###/', '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_numR', '_altNUM', '__eraseInn:_altFUNC', 'recursive all -- with exception of types and options part of fields : /###/', '__evPQ', '_cxN._NA , _WS , _sUU', '_/ds'],

    ['_altTKN', '_raALT', '', 'token -- source type of expl__bvKB or exact field to use for ds', '__enZB', '_cxN._NA , _CT , _sUU', '_/ds'],
    ['_tknS', '_altTKN', '_numS:_altNUM', ' -- number - 2 ^ _numS : 2', '__evDB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['_tknD', '_altTKN', '_numD:_altNUM', ' -- number - 2 ^ _numD : 4', '__evDB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['_tknT', '_altTKN', '_numT:_altNUM', ' -- number - 2 ^ _numT : 8', '__evDB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['_tknQ', '_altTKN', '_numQ:_altNUM', ' -- number - 2 ^ _numQ : 16', '__evDB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['_tknP', '_altTKN', '_numP:_altNUM', ' -- number - 2 ^ _numP : 32', '__evDB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['_tknO', '_altTKN', '_numO:_altNUM', ' -- number - 2 ^ _numO : 256', '__evDB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['_tknH', '_altTKN', '_numH:_altNUM', ' -- number - 2 ^ _numH : 65536', '__evDB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['_tknK', '_altTKN', '_altNUM', 'kilo -- number - 2 ^ 10 : 1024', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknM', '_altTKN', '_altNUM', 'mega -- number - 2 ^ 20 : 1048576', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknG', '_altTKN', '_altNUM', 'giga -- number - 2 ^ 30 : 1073741824', '__evDB', '_cxN._NA , _WR , _sUU', '_/ds'],
                                                                      // (?<=__).* - erase all after type prefix(__)
    ['_tknZ', '_altTKN', 'main__bvPQ:_altFUNC:_altNUM:__unTuch' // /###/ - leave all symbols
      , 'zero -- skip current part of ds (dsx or dsn) or number - 2 ^ _numZ = 1 when is used as __tyFLD : /.*/', '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknA', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut' // exclude all after type prefix - types and options
      , 'any -- use vocals or consonants symbols : /(?<=__).*|[[:punct:]]/', '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknI', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut'
      , 'inverse order any -- suffix selection, original symbol order : /(?<=__).*|[[:punct:]]/', '__evPQ', '_cxN._NA , _WS , _sUU', '_/ds'],
    ['_tknC', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut' // exclude all after type prefix and all vocal symbols
      , "consonant -- use consonants symbols : /(?<=__).*|[$son]|[[:punct:]]/i", '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknV', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut' // exclude all after type prefix and all consonants
      , "vocal -- use vocals symbols : /(?<=__).*|[$cons]|[[:punct:]]/i", '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknL', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut' // exclude all after type prefix and leave only 1-st symbols from ligartures
      , "ligature -- sequence of consonants symbols : /(?<=__).*|(?<=[$cons])[$cons]|[$son]|[[:punct:]]/i", '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknW', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut' // exclude all after type prefix and leave only 1-st symbol of word
      , 'word -- use 1-st symbols from each word of expl__bvKB : /(?<=__).*|(?!\b[a-z])[a-z]|[[:punct:]]/i', '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknF', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut' // exclude all after type prefix and leave only 1-st symbol of fixie
      , 'fixe -- words represented in mor-phe-me to use as legature : /(?<=__).*|(?!\b[a-z])[a-z]|[[:punct:]]/i', '__evPQ', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_tknN', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut' // exclude all after type prefix and leave all after 1-st upper case
      , '_cN -- use symbols from part _cN : /\A(?:(?!__)[^A-Z])+|__.*|[[:punct:]]/', '__evPQ', '_cxN._NA , _NA , _sUU', '_/ds'],
    ['_tknX', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut' // exclude all after type prefix and leave all before 1-st upper case
      , '_cX -- use symbols from part _cX : /(?<=__).*|[[:punct:]]|[A-Z]+|(?<=[A-Z]).*/', '__evPQ', '_cxN._NA , _NA , _sUU', '_/ds'],
    ['_tknU', '_altTKN', 'main__bvPQ:_altFUNC:__unTuch'
      , 'untuch - leave all and separators as is : /###/', '__evPQ', '_cxN._NA , _AS , _sUU', '_/ds'],
    ['_exM', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut'
      , 'expl__bvKB -- use this field content : /(?<=__).*|[[:punct:]]/', '__evPQ', '_exM._AD , _cxF._AS , _sUU', '_/ds'],
    ['_exV', '_altTKN', 'val__bvPQ:_altFUNC:__eraseInnOut'
      , 'expl__bvKB -- use this field content : /(?<=__).*|[[:punct:]]/', '__evPQ', '_exM._AD , _cxF._AS , _sUU', '_/ds'],
    ['_exMT', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut'
      , '_exM type part of this field content : /^(?:.*__|.*$)|[[:punct:]]/', '__evPQ', '_AA , _AS , _zUU', '_/ds'],
    ['_exVT', '_altTKN', 'val__bvPQ:_altFUNC:__eraseInnOut'
      , '_exV type part of this field content : /^(?:.*__|.*$)|[[:punct:]]/', '__evPQ', '_AA , _AS , _zUU', '_/ds'],
    ['_exMO', '_altTKN', 'main__bvPQ:_altFUNC:__eraseInnOut'
      , '_exM option part of this field content : /^(?:.+[[:punct:]]|.*$)|[[:punct:]]/', '__evPQ', '_AA , _AS , _zUU', '_/ds'],
    ['_exVO', '_altTKN', 'val__bvPQ:_altFUNC:__eraseInnOut'
      , '_exV option part of this field content : /^(?:.+[[:punct:]]|.*$)|[[:punct:]]/', '__evPQ', '_AA , _AS , _zUU', '_/ds'],
    ['_exMU', '_altTKN', 'main__bvPQ:_altFUNC:__unTuch'
      , '_exM _tknU -- untuch all parts of this field content : /###/', '__evPQ', '_AA , _NA , _zUU', '_/ds'],
    ['_exVU', '_altTKN', 'val__bvPQ:_altFUNC:__unTuch'
      , '_exV _tknU -- // -- : /###/', '__evPQ', '_AA , _NA , _zUU', '_/ds'],
    ['_exMM', '_altTKN', 'main__bvPQ:_altFUNC:__extractMain'
      , '_exM _exM -- reference to main__bvPQ : /###/', '__evPQ', '_AA , _NA , _zUU', '_/ds'],
    ['_exMV', '_altTKN', 'main__bvPQ:_altFUNC:__extractVal'
      , '_exM _exV -- reference to val__bvPQ : /###/', '__evPQ', '_AA , _NA , _zUU', '_/ds'],
    ['_cxN', '_altTKN', 'cxN__DS:_altFUNC:__eraseInnOut'
      , ' -- use this field content : /(?<=__).*|[[:punct:]]/', '__evPQ', '_cxF._AA , _ZZ , _zzz', '_/ds'],
    ['_cxF', '_altTKN', 'cxF__EXPR:_altFUNC:__eraseInnOut'
      , ' -- use this field content : /(?<=__).*|[[:punct:]]/', '__evPQ', '_cxF._AA , _ZZ , _zzz', '_/ds'],
    ['_cxNT', '_altTKN', 'cxN__DS:_altFUNC:__eraseInnOut'
      , 'type part of this field content : /^(?:.*__|.*$)|[[:punct:]]/', '__evPQ', '_cxF._AA , _AS , _zUU', '_/ds'],
    ['_cxFT', '_altTKN', 'cxF__EXPR:_cxF:_altFUNC:__eraseInnOut'
      , 'type part of this field content : /^(?:.*__|.*$)|[[:punct:]]/', '__evPQ', '_cxF._AA , _AS , _zUU', '_/ds'],
    ['_cxNO', '_altTKN', 'cxN__DS:_altFUNC:__eraseInnOut'
      , 'option part of this field content : /^(?:.+[[:punct:]]|.*$)|[[:punct:]]/', '__evPQ', '_cxF._AA , _AS , _zUU', '_/ds'],
    ['_cxFO', '_altTKN', 'cxF__EXPR:_altFUNC:__eraseInnOut'
      , 'option part of this field content : /^(?:.+[[:punct:]]|.*$)|[[:punct:]]/', '__evPQ', '_cxF._AA , _AS , _zUU', '_/ds'],
    ['_cxNU', '_altTKN', 'cxN__DS:_altFUNC:__unTuch'
      , '_tknU -- untuch all parts of this field content : /###/', '__evPQ', '_cxF._AA , _NA , _zUU', '_/ds'],
    ['_cxFU', '_altTKN', 'cxF__EXPR:_altFUNC:__unTuch'
      , '_tknU -- // -- : /###/', '__evPQ', '_cxF._AA , _NA , _zUU', '_/ds'],
    ['_cxNM', '_altTKN', 'cxN__DS:_altFUNC:__extractMain'
      , '_tknM -- untuch all parts of this field content : /###/', '__evPQ', '_cxF._AA , _NA , _zUU', '_/ds'],
    ['_cxFM', '_altTKN', 'cxF__EXPR:_altFUNC:__extractMain'
      , '_tknM -- // -- : /###/', '__evPQ', '_cxF._AA , _NA , _zUU', '_/ds'],
    ['_cxNV', '_altTKN', 'cxN__DS:_altFUNC:__extractVal'
      , '_tknV -- untuch all parts of this field content : /###/', '__evPQ', '_cxF._AA , _NA , _zUU', '_/ds'],
    ['_cxFV', '_altTKN', 'cxF__EXPR:_altFUNC:__extractVal'
      , '_tknV -- // -- : /###/', '__evPQ', '_cxF._AA , _NA , _zUU', '_/ds'],

    ['_tknNUM', '_raTE', '_altTKN + _altNUM', ' -- template to combine from cxF', '__enZB', '_cxF._NA , _cxF._NA , _sUU', '_/ds'],
    // 1000 - enogth value to skeep the rest of the token
    ['_UA', '_tknNUM', '_tknU + _numA:_altNUM:_altFUNC', ' -- take all token with separators : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MMA', '_tknNUM', '_exMM + _numA:_altNUM:_altFUNC', ' -- take val part of token reference : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MVA', '_tknNUM', '_exMV + _numA:_altNUM:_altFUNC', ' -- take main part of token reference : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZZ', '_tknNUM', '_tknZ + _numZ:_altNUM:_altFUNC', ' -- skip current token : 0', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZA', '_tknNUM', '_tknZ + _numA:_altNUM:_altFUNC', ' -- skip current token : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZL', '_tknNUM', '_tknZ + _numL:_altNUM:_altFUNC', ' -- skip rest of current token : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZS', '_tknNUM', '_tknZ + _numS:_altNUM:_altFUNC', ' -- skip current token by value symbols : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZD', '_tknNUM', '_tknZ + _numD:_altNUM:_altFUNC', ' -- skip current token --//-- : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZT', '_tknNUM', '_tknZ + _numT:_altNUM:_altFUNC', ' -- skip current token --//-- : 3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZQ', '_tknNUM', '_tknZ + _numQ:_altNUM:_altFUNC', ' -- skip current token --//-- : 4', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZP', '_tknNUM', '_tknZ + _numP:_altNUM:_altFUNC', ' -- skip current token --//-- : 5', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AA', '_tknNUM', '_tknA + _numA:_altFUNC', ' -- use any all symbols or coresponding field subpart : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AR', '_tknNUM', '_tknA + _numR:_altFUNC', ' -- use any all symbols or coresponding field subpart recuursive : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_UR', '_tknNUM', '_tknU + _numR:_altFUNC', ' -- untuch coresponding fields or words recuursive : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_CA', '_tknNUM', '_tknC + _numA:_altFUNC', ' -- use all consonant symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_LA', '_tknNUM', '_tknL + _numA:_altFUNC', ' -- use all ligature(sequence of consonants) 1-st symbol : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_CR', '_tknNUM', '_tknC + _numR:_altFUNC', ' -- use all consonant symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_LR', '_tknNUM', '_tknL + _numR:_altFUNC', ' -- use all ligature(sequence of consonants) 1-st symbol : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AE', '_tknNUM', '_tknA + _numE:_altFUNC', ' -- use any edge (vocals or consonants) symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_CE', '_tknNUM', '_tknC + _numE:_altFUNC', ' -- use edge both (1-st and last) consonant symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_VE', '_tknNUM', '_tknV + _numE:_altFUNC', ' -- use edge both vocal symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_LE', '_tknNUM', '_tknL + _numE:_altFUNC', ' -- use edge both ligature 1-st symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AL', '_tknNUM', '_tknA + _numL:_altFUNC', ' -- use any last (vocals or consonants) symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_CL', '_tknNUM', '_tknC + _numL:_altFUNC', ' -- use last (1-st and last) consonant symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_VL', '_tknNUM', '_tknV + _numL:_altFUNC', ' -- use last vocal symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_LL', '_tknNUM', '_tknL + _numL:_altFUNC', ' -- use last ligature symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AS', '_tknNUM', '_tknA + _numS:_altNUM:_altFUNC', ' -- use any singlet (vocals or consonants) symbols : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MMS', '_tknNUM', '_exMM + _numS:_altNUM:_altFUNC', ' -- use any singlet (vocals or consonants) symbols : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MVS', '_tknNUM', '_exMV + _numS:_altNUM:_altFUNC', ' -- use any singlet (vocals or consonants) symbols : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AD', '_tknNUM', '_tknA + _numD:_altNUM:_altFUNC', ' -- use any duplet (vocals or consonants) symbols : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MMD', '_tknNUM', '_exMM + _numD:_altNUM:_altFUNC', ' -- use any duplet (vocals or consonants) symbols : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MVD', '_tknNUM', '_exMV + _numD:_altNUM:_altFUNC', ' -- use any duplet (vocals or consonants) symbols : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AT', '_tknNUM', '_tknA + _numT:_altNUM:_altFUNC', ' -- use any triplet (vocals or consonants) symbols : 3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MMT', '_tknNUM', '_exMM + _numT:_altNUM:_altFUNC', ' -- use any triplet (vocals or consonants) symbols : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MVT', '_tknNUM', '_exMV + _numT:_altNUM:_altFUNC', ' -- use any triplet (vocals or consonants) symbols : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AQ', '_tknNUM', '_tknA + _numQ:_altNUM:_altFUNC', ' -- use any qudlet (vocals or consonants) symbols : 4', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AP', '_tknNUM', '_tknA + _numP:_altNUM:_altFUNC', ' -- use any pintet (vocals or consonants) symbols : 5', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_APS', '_tknNUM', '_tknA + _numPS:_altNUM:_altFUNC', ' -- use any pintet (vocals or consonants) symbols : 6', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_APD', '_tknNUM', '_tknA + _numPD:_altNUM:_altFUNC', ' -- use any pintet (vocals or consonants) symbols : 7', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_AO', '_tknNUM', '_tknA + _numO:_altNUM:_altFUNC', ' -- use any octet (vocals or consonants) symbols : 8', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_IS', '_tknNUM', '_tknI + _numS:_altNUM:_altFUNC', ' -- singlet any invers (from back to front) : -1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ID', '_tknNUM', '_tknI + _numD:_altNUM:_altFUNC', ' -- duplet --//-- : -2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_IT', '_tknNUM', '_tknI + _numT:_altNUM:_altFUNC', ' -- triplet --//-- : -3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_IQ', '_tknNUM', '_tknI + _numQ:_altNUM:_altFUNC', ' -- quadlet --//-- : -4', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_VS', '_tknNUM', '_tknV + _numS:_altNUM:_altFUNC', ' -- use vocals singlet symbol : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_VD', '_tknNUM', '_tknV + _numD:_altNUM:_altFUNC', ' -- use vocals duplet symbols : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_VT', '_tknNUM', '_tknV + _numT:_altNUM:_altFUNC', ' -- use vocals triplet symbols : 3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_CS', '_tknNUM', '_tknC + _numS:_altNUM:_altFUNC', ' -- use consonant singlet symbol : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_CD', '_tknNUM', '_tknC + _numD:_altNUM:_altFUNC', ' -- use consonant duplet symbols : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_CT', '_tknNUM', '_tknC + _numT:_altNUM:_altFUNC', ' -- use consonant triplet symbols : 3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_LS', '_tknNUM', '_tknL + _numS:_altNUM:_altFUNC', ' -- use singlet ligature 1-st symbol : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_LD', '_tknNUM', '_tknL + _numD:_altNUM:_altFUNC', ' -- use duplet ligature 1-st symbol : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_LT', '_tknNUM', '_tknL + _numT:_altNUM:_altFUNC', ' -- use triplet ligature 1-st symbol : 3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_WS', '_tknNUM', '_tknW + _numS:_altNUM:_altFUNC', ' -- use word singlet 1-st symbol : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_WD', '_tknNUM', '_tknW + _numD:_altNUM:_altFUNC', ' -- use words duplet 1-st symbols : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_WT', '_tknNUM', '_tknW + _numT:_altNUM:_altFUNC', ' -- use words triplet 1-st symbols : 3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_WR', '_tknNUM', '_tknW + _numR:_altFUNC', ' -- use all words 1-st symbols - as abreviation : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_FS', '_tknNUM', '_tknF + _numS:_altNUM:_altFUNC', ' -- use singlet fixe 1-st symbol : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_FD', '_tknNUM', '_tknF + _numD:_altNUM:_altFUNC', ' -- use duplet fixes 1-st symbol : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_FT', '_tknNUM', '_tknF + _numT:_altNUM:_altFUNC', ' -- use triplet fixes 1-st symbol : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_FA', '_tknNUM', '_tknF + _numA:_altFUNC', ' -- use 1-st fixe all symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_FR', '_tknNUM', '_tknF + _numR:_altFUNC', ' -- use 1-st fixe all symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_FL', '_tknNUM', '_tknF + _numL:_altFUNC', ' -- use last fixe all symbols : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_FE', '_tknNUM', '_tknF + _numE:_altFUNC', ' -- use edge fixes 1-st symbol : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_NS', '_tknNUM', '_tknN + _numS:_altNUM:_altFUNC', ' -- use all _cN symbols part from singlet sub parts : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ND', '_tknNUM', '_tknN + _numD:_altNUM:_altFUNC', ' -- use all _cN symbols part from duplet sub parts : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_NT', '_tknNUM', '_tknN + _numT:_altNUM:_altFUNC', ' -- use all _cN symbols part from triplet sub parts : 3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_NQ', '_tknNUM', '_tknN + _numQ:_altNUM:_altFUNC', ' -- use all _cN symbols part from quad sub parts : 4', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_NA', '_tknNUM', '_tknN + _numA:_altFUNC', ' -- use all _cN symbols part from all sub parts : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_NR', '_tknNUM', '_tknN + _numR:_altFUNC', ' -- use all _cN symbols part from all sub parts : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_XS', '_tknNUM', '_tknX + _numS:_altNUM:_altFUNC', ' -- use all _cX symbols part from singlet sub parts : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_XD', '_tknNUM', '_tknX + _numD:_altNUM:_altFUNC', ' -- use all _cX symbols part from duplet sub parts : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_XT', '_tknNUM', '_tknX + _numT:_altNUM:_altFUNC', ' -- use all _cX symbols part from triplet sub parts : 3', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_XQ', '_tknNUM', '_tknX + _numQ:_altNUM:_altFUNC', ' -- use all _cX symbols part from quad sub parts : 4', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_XA', '_tknNUM', '_tknX + _numA:_altFUNC', ' -- use all _cX symbols part from all sub parts : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_XR', '_tknNUM', '_tknX + _numR:_altFUNC', ' -- use all _cX symbols part from all sub parts : 1000', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ZB', '_tknNUM', '_tknZ + _numB:_altNUM:_altFUNC', ' -- number - 2 ^ _numZ * _numB : 1', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_SB', '_tknNUM', '_tknS + _numB:_altNUM', ' -- number - 2 ^ _numS * _numB : 2', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_ST', '_tknNUM', '_tknS + _numT:_altNUM', ' -- number - 2 ^ _numS * _numT : 6', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_DB', '_tknNUM', '_tknD + _numB:_altNUM', ' -- number - 2 ^ _numD * _numB : 4', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_TB', '_tknNUM', '_tknT + _numB:_altNUM', ' -- number - 2 ^ _numT * _numB : 8', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_QB', '_tknNUM', '_tknQ + _numB:_altNUM', ' -- number - 2 ^ _numQ * _numB : 16', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_PB', '_tknNUM', '_tknP + _numB:_altNUM', ' -- number - 2 ^ _numP * _numB : 32', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_PD', '_tknNUM', '_tknP + _numD:_altNUM', ' -- number - 2 ^ _numP * _numD : 64', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_PQ', '_tknNUM', '_tknP + _numQ:_altNUM', ' -- number - 2 ^ _numP * _numQ : 128', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_OB', '_tknNUM', '_tknO + _numB:_altNUM', ' -- number - 2 ^ _numO * _numB : 256', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_OD', '_tknNUM', '_tknO + _numD:_altNUM', ' -- number - 2 ^ _numO * _numD : 512', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_KB', '_tknNUM', '_tknK + _numB:_altNUM', ' -- number - 2 ^ 10 * _numB : 1024', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_KD', '_tknNUM', '_tknK + _numD:_altNUM', ' -- number - 2 ^ 10 * _numD : 2048', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_KQ', '_tknNUM', '_tknK + _numQ:_altNUM', ' -- number - 2 ^ 10 * _numQ : 4192', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_KO', '_tknNUM', '_tknK + _numO:_altNUM', ' -- number - 2 ^ 10 * _numO : 8384', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_KH', '_tknNUM', '_tknK + _numH:_altNUM', ' -- number - 2 ^ 10 * _numH : 16768', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_HB', '_tknNUM', '_tknH + _numB:_altNUM', ' -- number - 2 ^ _numH * _numB : 65536', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'], 
    ['_HD', '_tknNUM', '_tknH + _numD:_altNUM', ' -- number - 2 ^ _numH * _numD : 131072', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'], 
    ['_HQ', '_tknNUM', '_tknH + _numQ:_altNUM', ' -- number - 2 ^ _numH * _numQ : 262144', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'], 
    ['_HO', '_tknNUM', '_tknH + _numO:_altNUM', ' -- number - 2 ^ _numH * _numO : 524288', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'], 
    ['_MB', '_tknNUM', '_tknM + _numB:_altNUM', ' -- number - 2 ^ _numM * _numB : 1048576', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MD', '_tknNUM', '_tknM + _numD:_altNUM', ' -- number - 2 ^ _numM * _numD : 2097152', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MQ', '_tknNUM', '_tknM + _numQ:_altNUM', ' -- number - 2 ^ _numM * _numQ : 4194304', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_MO', '_tknNUM', '_tknM + _numO:_altNUM', ' -- number - 2 ^ _numM * _numQ : 8388608', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_GB', '_tknNUM', '_tknG + _numB:_altNUM', ' -- number - 2 ^ _numG * _numB : 1073741824', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_GD', '_tknNUM', '_tknG + _numD:_altNUM', ' -- number - 2 ^ _numG * _numD : 2147483648', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_GQ', '_tknNUM', '_tknG + _numQ:_altNUM', ' -- number - 2 ^ _numG * _numQ : 4294967296', '__evDB', '_ZZ , _cxF._NR , _UUU', '_/ds'],
    ['_dsABR', '_raDS', '_raTE', 'abris -- rule for capitalisation abris of _raDS in 3 parts', '__enZB', '_cxN._NA , _AT , _sUU', '_/ds'],
    ['_tyABR', '_raTY', '_dsABR', ' -- type of abris', '__enZB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['_abrZ', '_tyABR', '', 'zero -- capitalisation = leave as is', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_abrS', '_tyABR', '', 'stringify -- capitalisation = lower case', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_abrU', '_tyABR', '', 'upper -- case - capitalisation = upper case', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_abrH', '_tyABR', '', 'horse -- upper case for 1-st lettre + lower for the rest', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],
    ['_abrC', '_tyABR', '', 'camal -- lower case for 1-st token + _atrH for each next', '__enZB', '_cxN._NA , _WR , _sUU', '_/ds'],

//                       dsx  +  dsn  + (rest) - the abris conversions: (C - upper / s - lower / z - leave as is) - cases of conversion
    ['_zzz', '_dsABR', '_abrZ + _abrZ + _abrZ', '', '__enZB', '_cxF._NA , _cxF._NA , _sss', '_/ds/dso:_cxF._NA'],
    ['_szz', '_dsABR', '_abrS + _abrZ + _abrZ', '', '__enZB', '_cxF._NA , _cxF._NA , _sss', '_/ds/dso:_cxF._NA'],
    ['_zzs', '_dsABR', '_abrZ + _abrZ + _abrS', '', '__enZB', '_cxF._NA , _cxF._NA , _sss', '_/ds/dso:_cxF._NA'],
    ['_zzH', '_dsABR', '_abrZ + _abrZ + _abrH', '', '__enZB', '_cxF._NA , _cxF._NA , _ssU', '_/ds/dso:_cxF._NA'],
    ['_zHz', '_dsABR', '_abrZ + _abrH + _abrZ', '', '__enZB', '_cxF._NA , _cxF._NA , _sUs', '_/ds/dso:_cxF._NA'],
    ['_zUU', '_dsABR', '_abrZ + _abrU + _abrU', '', '__enZB', '_cxF._NA , _cxF._NA , _sUU', '_/ds/dso:_cxF._NA'],
    ['_sUU', '_dsABR', '_abrS + _abrU + _abrU', 'common ra cxCN like abris', '__enZB', '_cxF._NA , _cxF._NA , _sUU', '_/ds/dso:_cxF._NA'],
    ['_sss', '_dsABR', '_abrS + _abrS + _abrS', '', '__enZB', '_cxF._NA , _cxF._NA , _sss', '_/ds/dso:_cxF._NA'],
    ['_ssU', '_dsABR', '_abrS + _abrS + _abrU', '', '__enZB', '_cxF._NA , _cxF._NA , _ssU', '_/ds/dso:_cxF._NA'],
    ['_ssz', '_dsABR', '_abrS + _abrS + _abrZ', '', '__enZB', '_cxF._NA , _cxF._NA , _sss', '_/ds/dso:_cxF._NA'],
    ['_UUU', '_dsABR', '_abrU + _abrU + _abrU', '', '__enZB', '_cxF._NA , _cxF._NA , _UUU', '_/ds/dso:_cxF._NA'],
    ['_UUs', '_dsABR', '_abrU + _abrU + _abrS', '', '__enZB', '_cxF._NA , _cxF._NA , _UUs', '_/ds/dso:_cxF._NA'],
    ['_UUz', '_dsABR', '_abrU + _abrU + _abrZ', '', '__enZB', '_cxF._NA , _cxF._NA , _UUs', '_/ds/dso:_cxF._NA'],
    ['_sUs', '_dsABR', '_abrS + _abrU + _abrS', '', '__enZB', '_cxF._NA , _cxF._NA , _sUs', '_/ds/dso:_cxF._NA'],
    ['_sUz', '_dsABR', '_abrS + _abrU + _abrZ', '', '__enZB', '_cxF._NA , _cxF._NA , _sUs', '_/ds/dso:_cxF._NA'],
    ['_zUz', '_dsABR', '_abrZ + _abrU + _abrZ', '', '__enZB', '_cxF._NA , _cxF._NA , _sUs', '_/ds/dso:_cxF._NA'],
    ['_sHs', '_dsABR', '_abrS + _abrH + _abrS', '', '__enZB', '_cxF._NA , _cxF._NA , _sUs', '_/ds/dso:_cxF._NA'],
    ['_sHz', '_dsABR', '_abrS + _abrH + _abrZ', '', '__enZB', '_cxF._NA , _cxF._NA , _sUs', '_/ds/dso:_cxF._NA'],
    ['_sHU', '_dsABR', '_abrS + _abrH + _abrU', '', '__enZB', '_cxF._NA , _cxF._NA , _sUU', '_/ds/dso:_cxF._NA'],
    ['_sUH', '_dsABR', '_abrS + _abrU + _abrH', '', '__enZB', '_cxF._NA , _cxF._NA , _sUU', '_/ds/dso:_cxF._NA'],
    ['_sHH', '_dsABR', '_abrS + _abrH + _abrH', '', '__enZB', '_cxF._NA , _cxF._NA , _sUU', '_/ds/dso:_cxF._NA'],
    ['_ssH', '_dsABR', '_abrS + _abrS + _abrH', '', '__enZB', '_cxF._NA , _cxF._NA , _ssU', '_/ds/dso:_cxF._NA'],
    ['_UsU', '_dsABR', '_abrU + _abrS + _abrU', '', '__enZB', '_cxF._NA , _cxF._NA , _UsU', '_/ds/dso:_cxF._NA'],
    ['_sUC', '_dsABR', '_abrS + _abrU + _abrC', '', '__enZB', '_cxF._NA , _cxF._NA , _sUU', '_/ds/dso:_cxF._NA'],
    ['_ssC', '_dsABR', '_abrS + _abrS + _abrC', '', '__enZB', '_cxF._NA , _cxF._NA , _ssU', '_/ds/dso:_cxF._NA'],
    ['_zzC', '_dsABR', '_abrZ + _abrZ + _abrC', '', '__enZB', '_cxF._NA , _cxF._NA , _ssU', '_/ds/dso:_cxF._NA'],
    ['_zzU', '_dsABR', '_abrZ + _abrZ + _abrU', '', '__enZB', '_cxF._NA , _cxF._NA , _ssU', '_/ds/dso:_cxF._NA'],
    ['__tySEP', '_raTY', '', 'separator', '__enZB', '_cxN._NA , _AT , _sUU', '__/ds'],
    ['RA_sepCN', '__tySEP', '_RA', "content -- or hierarchy level separator : " . RA_sepCN, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_LE'],
    ['RA_sepTY', '__tySEP', '_RA', "type -- prefix : " . RA_sepTY, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AD'],
    ['RA_sepADD', '__tySEP', '_RA', "add -- or concatinate contexts : " . RA_sepADD, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepADD_Q', '__tySEP', '_RA', "add quoted -- or concatinate contexts : " . RA_sepADD_Q, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA/_/dso:_AS'],
    ['RA_sepMINUS', '__tySEP', '_RA', "minus -- or deconcatinate contexts : " . RA_sepMINUS, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepFIXE', '__tySEP', '_RA', "fixe : " . RA_sepFIXE, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepMULT', '__tySEP', '_RA', "multiply -- content separator : " . RA_sepMULT, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AQ'],
    ['RA_sepMULT_Q', '__tySEP', '_RA', "multiply quoted -- content separator : " . RA_sepMULT_Q, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AQ:_ZA/_/dso:_AS'],
    ['RA_sepVALUE', '__tySEP', '_RA', "value -- or high level nod contexts : " . RA_sepVALUE, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepOPTION', '__tySEP', '_RA', "option : " . RA_sepOPTION, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepBACK', '__tySEP', '_RA', "back  -- references : " . RA_sepBACK, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepLIST', '__tySEP', '_RA', "list -- content separator : " . RA_sepLIST, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepLIST_T', '__tySEP', '_RA', "list trimed -- content separator : " . RA_sepLIST_T, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA/_/dso:_AS'],
    ['RA_sepALT', '__tySEP', '_RA', "alternatives -- content separator : " . RA_sepALT, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AT'],
    ['RA_sepALT_Q', '__tySEP', '_RA', "alternatives quoted -- content separator : " . RA_sepALT_Q, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AT:_ZA/_/dso:_AS'],
    ['RA_sepPART', '__tySEP', '_RA', "part -- or path content separator : " . RA_sepPART, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepPART_Q', '__tySEP', '_RA', "part quoted -- or path content separator : " . RA_sepPART_Q, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA/_/dso:_AS'],
    ['RA_sepREM', '__tySEP', '_RA', "remarc -- content separator : " . RA_sepREM, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AT'],
    ['RA_sepPER', '__tySEP', '_RA', "persons sign criterion : " . RA_sepPER, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AT'],
    ['RA_sepLOC', '__tySEP', '_RA', "location sign criterion : " . RA_sepLOC, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AT'],
    ['RA_sepCO', '__tySEP', '_RA', "company sign criterion : " . RA_sepCO, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AD'],
    ['RA_sepWORD', '__tySEP', '_RA', "word : " . RA_sepWORD, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepSPACE', '__tySEP', '_RA', "space : " . RA_sepSPACE, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepSTRUC', '__tySEP', '_RA', "structure -- components : " . RA_sepSTRUC, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AP'],
    ['RA_sepSTRUC_Q', '__tySEP', '_RA', "structure quoted -- components : " . RA_sepSTRUC_Q, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AP:_ZA/_/dso:_AS'],
    ['RA_sepPHP', '__tySEP', '_RA', "PHP variable prefix : " . RA_sepPHP, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AA'],
    ['RA_sepNLINE', '__tySEP', '_RA', "new line : " . RA_sepNLINE, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AS:_ZA:_AA'],
    ['RA_sep0', '__tySEP', '_RA', "0 : " . RA_sep0, '__evQB', '_cxF._AA , _cxNT._NA , _UsU', 'dsx/_/dsn/dso:_AS'],
    [RA_sepCN, 'RA_sepCN', '__tySEP', "content -- or hierarchy level separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepTY, 'RA_sepTY', '__tySEP', "type -- prefix", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepADD, 'RA_sepADD', '__tySEP', "add -- or concatinate contexts", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepADD_Q, 'RA_sepADD_Q', '__tySEP', "add -- or concatinate contexts", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepMINUS, 'RA_sepMINUS', '__tySEP', "minus -- or deconcatinate contexts", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepFIXE, 'RA_sepFIXE', '__tySEP', "fixe", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepMULT, 'RA_sepMULT', '__tySEP', "multiply -- content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepMULT_Q, 'RA_sepMULT_Q', '__tySEP', "multiply -- content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepVALUE, 'RA_sepVALUE', '__tySEP', "value -- or high level nod contexts", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepOPTION, 'RA_sepOPTION', '__tySEP', "option", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepBACK, 'RA_sepBACK', '__tySEP', "back -- references", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepLIST, 'RA_sepLIST', '__tySEP', "list -- content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepLIST_T, 'RA_sepLIST_T', '__tySEP', "list trimed -- content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepALT, 'RA_sepALT', '__tySEP', "alternatives -- content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepALT_Q, 'RA_sepALT_Q', '__tySEP', "alternatives -- content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepPART, 'RA_sepPART', '__tySEP', "part -- or path content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepPART_Q, 'RA_sepPART_Q', '__tySEP', "part -- or path content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepREM, 'RA_sepREM', '__tySEP', "remarc -- content separator", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepPER, 'RA_sepPER', '__tySEP', "persons sign criterion", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepLOC, 'RA_sepLOC', '__tySEP', "location sign criterion", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepCO, 'RA_sepCO', '__tySEP', "company sign criterion", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepWORD, 'RA_sepWORD', '__tySEP', "word", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepSPACE, 'RA_sepSPACE', '__tySEP', "word", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepSTRUC, 'RA_sepSTRUC', '__tySEP', "structure", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepSTRUC_Q, 'RA_sepSTRUC_Q', '__tySEP', "structure", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepPHP, 'RA_sepPHP', '__tySEP', "", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sepNLINE, 'RA_sepNLINE', '__tySEP', "", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    [RA_sep0, 'RA_sep0', '__tySEP', "", '__enZB', '_cxNV._UA , _ZZ , _zzz', 'ds'],
    ['_dsTE', '_raDS', '_raTE', ' -- rule for saparations of _raDS', '__enZB', '_cxN._NA , _cxF._NA , _sUU', '_/ds'],
    ['ds', '_dsTE', '', ' -- main functor for - _cX/cN parts', '__enZB', '_cxN._XA , _ZZ , _sss', 'ds'],
    ['dsx', '_dsTE', '_cX', ' -- _cX part ds', '__enZB', '_cxN._XA , _cxF._NA , _sss', 'ds'],
    ['dsn', '_dsTE', '_cN', ' -- _cX part ds', '__enZB', '_cxN._XA , _cxF._NA , _sss', 'ds'],
    ['dsa', '_dsTE', '', 'alternative -- to main functorwith with its own parameters', '__enZB', '_cxN._XA , _WR , _sss', 'ds'],
    ['dst', '_dsTE', '__tyOBJ', ' -- use object type', '__enZB', '_cxN._XA , _cxFT._AS , _sss', 'ds'],
    ['dso', '_dsTE', '', 'options', '__enZB', '_cxN._XA , _WR , _sss', 'ds'],
    ['fcc', '_dsTE', '', 'Facet Class Code -- name spaces', '__enZB', '_ZZ , _WR , _sss', 'ds'],
    ['fccI', 'fcc', '_hieI', 'initiatives name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccM', 'fcc', '_hieM', 'modules name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccA', 'fcc', '_hieA', 'aggregates name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccC', 'fcc', '_hieC', 'component name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccO', 'fcc', '_hieO', 'objects name space : _liMIN', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccD', 'fcc', '_hieO', 'documents name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccP', 'fcc', '_hieO', 'programm points name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccE', 'fcc', '_hieO', 'errors name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccS', 'fcc', '_hieO', 'short mesage name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccV', 'fcc', '_hieO', 'version name space : _liMAX', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],
    ['fccF', 'fcc', '_hieO', 'field name space : _liMIN', '__evPQ', '_cxN._AA , _WS , _sUU', 'ds'],

    ['__tyA', '_raTY', '_hieA', 'agg. -- type : __arP', '__evQB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__tyGK', '_raTY', '', 'global key -- type : __arP', '__evQB', '_cxN._NA , _WR , _sUU', '__/ds'],
    ['__tyCOMP', '_raTY', '', 'components -- type : __arP', '__evQB', '_cxN._NA , _AQ , _sUU', '__/ds'],
    ['__tyFLD', '_raTY', '', 'field -- type : __arP', '__evQB', '_cxN._NA , _CT , _sUU', '__/ds'],
    ['__tyIND', '_raTY', '', 'index -- type : __arP', '__evQB', '_cxN._NA , _AT , _sUU', '__/ds'],
    ['__tyOBJ', '_raTY', '', 'object -- __tyCOMP + __tyFLD + __tyIND : __arP', '__evQB', '_cxN._NA , _AT , _sUU', '__/ds'],
    ['__tyAR', '__tyA', '', 'register -- main component object', '__enZB', '_cxNT._AA , _WR , _zUU', '__/ds'],
    ['__tyAC', '__tyA', '', 'component -- slave component object', '__enZB', '_cxNT._AA , _WR , _zUU', '__/ds'],
    ['__tyAS', '__tyA', '', 'solution -- code component object', '__enZB', '_cxNT._AA , _WR , _zUU', '__/ds'],
    ['_gkP', '__tyGK', '', 'primary -- global through all modules', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_gkS', '__tyGK', '', 'secondary -- global through current module', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_gkT', '__tyGK', '', 'tertiary -- global through current object - the ID like field outside the ra', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_gkID', '__tyGK', '', 'ID like -- global through current object - the ID like field with AUTO_INCREMENT', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_gkDS', '__tyGK', '_raDS', ' -- global through all modules', '__enZB', '_cxNT._NA , _cxF._NA , _sUU', '_/ds'],
    ['_gkD', '__tyGK', '', 'detalisation -- global through all modules - the ID like field outside the ra', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_gkA', '__tyGK', '', 'array -- global through all modules', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_gkF', '__tyGK', '', 'foreign/forward -- key for reference to forward (usual direction) - 1 to many rels', '__enZB', '_cxNT._NA , _WS , _sUU', '_/ds'],
    ['_gkR', '__tyGK', '', 'revers -- key for refernce to inverse (unusual direction) - 1 to many rels', '__enZB', '_cxNT._NA , _WS , _sUU', '_/ds'],
    ['_gkU', '__tyGK', '', 'unical -- key or index as _gkF but is unical - 1 to 1 rels', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_gkI', '__tyGK', '', 'index -- not key and not unical index', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['__arP', '__tyAR', '_gkP:__tyCOMP:__tyOBJ', 'primary register reference : __nuDB', '__evQB', '_cxNT._NA , _cxF._NA , _sUU', '__/ds'],
    ['__arS', '__tyAR', '_gkS:__tyCOMP:__tyOBJ', 'secondary register reference : __nuDB', '__evQB', '_cxNT._NA , _cxF._NA , _sUU', '__/ds'],
    ['__arT', '__tyAR', '_gkT:__tyCOMP:__tyOBJ', 'tertiary register reference : __nuDB', '__evQB', '_cxNT._NA , _cxF._NA , _sUU', '__/ds'],
    ['__arID', '__tyAR', '_gkID:__tyCOMP:__tyOBJ', 'ID like register reference : __nuDB', '__evQB', '_cxNT._NA , _cxF._NA , _sUU', '__/ds'],
    ['__arPD', '__tyAR', '_gkP + _gkD:__tyCOMP:__tyOBJ', 'primary detalisation reference : __arP', '__evQB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__arSD', '__tyAR', '_gkS + _gkD:__tyCOMP:__tyOBJ', 'secondary detalisation reference : __arS', '__evQB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__arTD', '__tyAR', '_gkT + _gkD:__tyCOMP:__tyOBJ', 'tertiary detalisation reference : __arT', '__evQB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['_acG', '__tyAC', '', 'grid -- ordered union ', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_acU', '__tyAC', '', 'union -- simple union', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_acP', '__tyAC', '', 'php -- file', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_acS', '__tyAC', '', 'sql -- file', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_acD', '__tyAC', '', 'directory for files', '__enZB', '_cxNT._NA , _WS , _sUU', '_/ds'],
    ['__acPG', '__tyAC', '_gkP + _acG:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acSG', '__tyAC', '_gkS + _acG:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acTG', '__tyAC', '_gkT + _acG:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acPU', '__tyAC', '_gkP + _acU:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acSU', '__tyAC', '_gkS + _acU:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acTU', '__tyAC', '_gkT + _acU:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acPP', '__tyAC', '_gkP + _acP:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acSP', '__tyAC', '_gkS + _acP:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acPS', '__tyAC', '_gkP + _acS:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acSS', '__tyAC', '_gkS + _acS:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acPD', '__tyAC', '_gkP + _acD:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__acSD', '__tyAC', '_gkS + _acD:__tyCOMP:__tyOBJ', '', '__enZB', '_cxNT._NA , _cxF._NR , _sUU', '__/ds'],
    ['__asVS', '__tyAS', '__tyCOMP:__tyOBJ', 'view select', '__enZB', '_cxNT._NA , _WR , _sUU', '__/ds'],
    ['__asFN', '__tyAS', '__tyCOMP:__tyOBJ', 'function', '__enZB', '_cxNT._NA , _AE , _sUU', '__/ds'],
    ['__asFR', '__tyAS', '__tyCOMP:__tyOBJ', 'functor -- used object name generation', '__enZB', '_cxNT._NA , _AE , _sUU', '__/ds'],
    ['__asPS', '__tyAS', '__tyCOMP:__tyOBJ', 'procedure select records', '__enZB', '_cxNT._NA , _WD , _sUU', '__/ds'],
    ['__asPC', '__tyAS', '__tyCOMP:__tyOBJ', 'procedure create/drop/modify objects', '__enZB', '_cxNT._NA , _WD , _sUU', '__/ds'],
    ['__asPD', '__tyAS', '__tyCOMP:__tyOBJ', 'procedure delete records', '__enZB', '_cxNT._NA , _WD , _sUU', '__/ds'],
    ['__asPI', '__tyAS', '__tyCOMP:__tyOBJ', 'procedure insert records', '__enZB', '_cxNT._NA , _WD , _sUU', '__/ds'],
    ['__asPU', '__tyAS', '__tyCOMP:__tyOBJ', 'procedure update records', '__enZB', '_cxNT._NA , _WD , _sUU', '__/ds'],
    ['__asTBI', '__tyAS', '__tyCOMP:__tyOBJ', 'trgger befor insert', '__enZB', '_cxNT._NA , _WR , _sUU', '__/ds'],
    ['__asTBU', '__tyAS', '__tyCOMP:__tyOBJ', 'trgger befor update', '__enZB', '_cxNT._NA , _WR , _sUU', '__/ds'],
    ['__asTBD', '__tyAS', '__tyCOMP:__tyOBJ', 'trgger befor delete', '__enZB', '_cxNT._NA , _WR , _sUU', '__/ds'],
    ['__asTAI', '__tyAS', '__tyCOMP:__tyOBJ', 'trgger after insert', '__enZB', '_cxNT._NA , _WR , _sUU', '__/ds'],
    ['__asTAU', '__tyAS', '__tyCOMP:__tyOBJ', 'trgger after update', '__enZB', '_cxNT._NA , _WR , _sUU', '__/ds'],
    ['__asTAD', '__tyAS', '__tyCOMP:__tyOBJ', 'trgger after delete', '__enZB', '_cxNT._NA , _WR , _sUU', '__/ds'],
    ['__tyFI', '__tyFLD', '_raTE', 'interpritator', '__enZB', '_cxNT._AT , _WR , _zUU', '__/ds'],
    ['__tyFIN', '__tyFLD', '__tyFI', 'numbers -- like - int/float/...', '__enZB', '_cxFT._AA , _WR , _zUU', '__/ds'],
    ['__tyFID', '__tyFLD', '__tyFI', 'data -- like - date/time/...', '__enZB', '_cxFT._AA , _WR , _zUU', '__/ds'],
    ['__tyFIS', '__tyFLD', '__tyFI', 'string -- like - char/varchar/text...', '__enZB', '_cxFT._AA , _WR , _zUU', '__/ds'],
    ['__tyFIB', '__tyFLD', '__tyFI', 'binary -- like - binary/varbinary/blob/...', '__enZB', '_cxFT._AA , _WR , _zUU', '__/ds'],
    ['__tyFIE', '__tyFLD', '__tyFI', 'enamed -- like - enum/ebit/...', '__enZB', '_cxFT._AA , _WR , _zUU', '__/ds'],
    ['_fiNI', '__tyFI', '__tyFIN', 'number int', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiNU', '__tyFI', '__tyFIN', 'number unsigned', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiNF', '__tyFI', '__tyFIN', 'number float', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiDD', '__tyFI', '__tyFID:__tyFIS', 'date day -- YYYY-mm-dd', '__enZB', '_cxNT._NA , _WD , _sUU', '_/ds'],
    ['_fiDT', '__tyFI', '__tyFID:__tyFIS', 'date time -- hh:mm:ss', '__enZB', '_cxNT._NA , _WD , _sUU', '_/ds'],
    ['_fiDF', '__tyFI', '__tyFID:__tyFIS', 'date full -- YYYY-mm-dd hh:mm:ss', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiDU', '__tyFI', '__tyFID', 'date unix -- unsigned int from 1970-01-01 till	2106-02-07', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiDS', '__tyFI', '__tyFID:__tyFIS', 'date stamp -- int from 1970-01-01 till 2038-01-19', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiSN', '__tyFI', '__tyFIS', 'string nuber -- fixed length string - nchar/char', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiSV', '__tyFI', '__tyFIS', 'string variant -- not fixed length string - varchar', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiSL', '__tyFI', '__tyFIS', 'string long -- not fixed length string - longtext', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiBN', '__tyFI', '__tyFIB:__tyFIS', 'binary nuber -- fixed length binary', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiBV', '__tyFI', '__tyFIB:__tyFIS', 'binary variant -- not fixed length binary', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiBL', '__tyFI', '__tyFIB:__tyFIS', 'binary long -- not fixed length binary - longblob', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiEN', '__tyFI', '__tyFIE', 'enamed number', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiEV', '__tyFI', '__tyFIE:__tyFIS', 'enamed value', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiER', '__tyFI', '__tyFIE:__tyFIS', 'enamed reference', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiES', '__tyFI', '__tyFIE:__tyFIS', 'enamed structure', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiEB', '__tyFI', '__tyFIE', 'enamed bit', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fiEM', '__tyFI', '__tyFIE', 'enamed mask', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['__niZB', '_fiNI', '_ZB:__tyFLD:__tyOBJ', ' : tinyint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__niSB', '_fiNI', '_SB:__tyFLD:__tyOBJ', ' : smallint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__niDB', '_fiNI', '_DB:__tyFLD:__tyOBJ', ' : int', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__niTB', '_fiNI', '_TB:__tyFLD:__tyOBJ', ' : bigint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__nuZB', '_fiNU', '_ZB:__tyFLD:__tyOBJ', ' : tinyint unsigned', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__nuSB', '_fiNU', '_SB:__tyFLD:__tyOBJ', ' : smallint unsigned', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__nuDB', '_fiNU', '_DB:__tyFLD:__tyOBJ', ' : int unsigned', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__nuTB', '_fiNU', '_TB:__tyFLD:__tyOBJ', ' : bigint unsigned', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__nfDB', '_fiNF', '_DB:__tyFLD:__tyOBJ', ' : FLOAT', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__nfTB', '_fiNF', '_TB:__tyFLD:__tyOBJ', ' : DOUBLE', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__ddZT', '_fiDD', '_ZT:__tyFLD:__tyOBJ', '3 bytes : DATE', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__dtZT', '_fiDT', '_ZT:__tyFLD:__tyOBJ', '3 bytes : TIME', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__dfST', '_fiDF', '_ST:__tyFLD:__tyOBJ', '6 bytes : DATETIME', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__duDB', '_fiDU', '_DB:__tyFLD:__tyOBJ', ' : int', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__dsDB', '_fiDS', '_DB:__tyFLD:__tyOBJ', ' : timestamp', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svZB', '_fiSV', '_ZB:__tyFLD:__tyOBJ', ' : varchar(1)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svSB', '_fiSV', '_SB:__tyFLD:__tyOBJ', ' : varchar(2)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svDB', '_fiSV', '_DB:__tyFLD:__tyOBJ', ' : varchar(4)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svTB', '_fiSV', '_TB:__tyFLD:__tyOBJ', ' : varchar(8)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svQB', '_fiSV', '_QB:__tyFLD:__tyOBJ', ' : varchar(16)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svPB', '_fiSV', '_PB:__tyFLD:__tyOBJ', ' : varchar(32)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svPD', '_fiSV', '_PD:__tyFLD:__tyOBJ', ' : varchar(64)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svPQ', '_fiSV', '_PQ:__tyFLD:__tyOBJ', ' : varchar(128)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svOB', '_fiSV', '_OB:__tyFLD:__tyOBJ', ' : varchar(256)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svOD', '_fiSV', '_OD:__tyFLD:__tyOBJ', ' : varchar(512)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svKB', '_fiSV', '_KB:__tyFLD:__tyOBJ', ' : varchar(1024)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svKD', '_fiSV', '_KD:__tyFLD:__tyOBJ', ' : varchar(2048)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svKQ', '_fiSV', '_KQ:__tyFLD:__tyOBJ', ' : varchar(4096)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svKO', '_fiSV', '_KO:__tyFLD:__tyOBJ', ' : varchar(8192)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__svKH', '_fiSV', '_KH:__tyFLD:__tyOBJ', ' : varchar(16768)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'], 
    ['__svHB', '_fiSV', '_HB:__tyFLD:__tyOBJ', ' : varchar(65536)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvZB', '_fiBV', '_ZB:__tyFLD:__tyOBJ', ' : varbinary(1)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvSB', '_fiBV', '_SB:__tyFLD:__tyOBJ', ' : varbinary(2)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvDB', '_fiBV', '_DB:__tyFLD:__tyOBJ', ' : varbinary(4)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvTB', '_fiBV', '_TB:__tyFLD:__tyOBJ', ' : varbinary(8)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvQB', '_fiBV', '_QB:__tyFLD:__tyOBJ', ' : varbinary(16)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvPB', '_fiBV', '_PB:__tyFLD:__tyOBJ', ' : varbinary(32)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvPD', '_fiBV', '_PD:__tyFLD:__tyOBJ', ' : varbinary(64)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvPQ', '_fiBV', '_PQ:__tyFLD:__tyOBJ', ' : varbinary(128)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvOB', '_fiBV', '_OB:__tyFLD:__tyOBJ', ' : varbinary(256)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvOD', '_fiBV', '_OD:__tyFLD:__tyOBJ', ' : varbinary(512)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvKB', '_fiBV', '_KB:__tyFLD:__tyOBJ', ' : varbinary(1024)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvKD', '_fiBV', '_KD:__tyFLD:__tyOBJ', ' : varbinary(2048)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvKQ', '_fiBV', '_KQ:__tyFLD:__tyOBJ', ' : varbinary(4096)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvKO', '_fiBV', '_KO:__tyFLD:__tyOBJ', ' : varbinary(8192)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvKH', '_fiBV', '_KH:__tyFLD:__tyOBJ', ' : varbinary(16768)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__bvHB', '_fiBV', '_HB:__tyFLD:__tyOBJ', ' : varbinary(65536)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__slGB', '_fiSL', '_GB:__tyFLD:__tyOBJ', ' : longtext', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__blGB', '_fiBL', '_GB:__tyFLD:__tyOBJ', ' : longblob', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__enZB', '_fiEN', '_ZB:__tyFLD:__tyOBJ', ' : tinyint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__enSB', '_fiEN', '_SB:__tyFLD:__tyOBJ', ' : smallint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evZB', '_fiEV', '_ZB:__tyFLD:__tyOBJ', ' : tinyint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evSB', '_fiEV', '_SB:__tyFLD:__tyOBJ', ' : smallint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evDB', '_fiEV', '_DB:__tyFLD:__tyOBJ', ' : int', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evTB', '_fiEV', '_TB:__tyFLD:__tyOBJ', ' : bigint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evQB', '_fiEV', '_QB:__tyFLD:__tyOBJ', ' : varbinary(16)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evPB', '_fiEV', '_PB:__tyFLD:__tyOBJ', ' : varbinary(32)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evPD', '_fiEV', '_PD:__tyFLD:__tyOBJ', ' : varbinary(64)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evPQ', '_fiEV', '_PQ:__tyFLD:__tyOBJ', ' : varbinary(128)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__evOB', '_fiEV', '_OB:__tyFLD:__tyOBJ', ' : varbinary(256)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__esPQ', '_fiES', '_PQ:__tyFLD:__tyOBJ', ' : varbinary(128)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__esOB', '_fiES', '_OB:__tyFLD:__tyOBJ', ' : varbinary(256)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__erOB', '_fiER', '_OB:__tyFLD:__tyOBJ', ' : varbinary(256)', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__ebZB', '_fiEB', '_ZB:__tyFLD:__tyOBJ', ' : tinyint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__ebSB', '_fiEB', '_SB:__tyFLD:__tyOBJ', ' : smallint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__ebDB', '_fiEB', '_DB:__tyFLD:__tyOBJ', ' : int', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__ebTB', '_fiEB', '_TB:__tyFLD:__tyOBJ', ' : bigint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__emZB', '_fiEM', '_ZB:__tyFLD:__tyOBJ', ' : tinyint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__emSB', '_fiEM', '_SB:__tyFLD:__tyOBJ', ' : smallint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__emDB', '_fiEM', '_DB:__tyFLD:__tyOBJ', ' : int', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__emTB', '_fiEM', '_TB:__tyFLD:__tyOBJ', ' : bigint', '__evPB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['__tyIC', '__tyIND', '_raTE', 'class', '__enZB', '_cxNT._AT , _WR , _zUU', '__/ds'],
    ['__tyICS', '__tyIC', '_raTE', 'subclass', '__enZB', '_cxNT._AA , _WR , _zUU', '__/ds'],
    ['__tyICSO', '__tyICS', '_raTE', 'options', '__enZB', '_cxNT._AA , _WR , _zUU', '__/ds'],
    ['_icsK', '__tyICS', '', 'key -- subclass for PK_ and FK_ like index', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_icsX', '__tyICS', '', 'index -- simple index for ordering and/or filtering purpose', '__enZB', '_cxNT._NA , _AL , _sUU', '_/ds'],
    ['_icsoM', '__tyICSO', '', 'multifield -- like index for _icsK and _icsX like indexes', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_icPG', '__tyIC', '_gkP', 'group -- the group __tyIND just for PRIMARI KEY', '__enZB', '_cxNT._NA , _cxF._NA:_WS , _sUU', '_/ds'],
    ['_icKR', '__tyIC', '_icsK', 'reference -- the group __tyIND just for REFERENCE KEY like FK_ or RK_', '__enZB', '_cxNT._NA , _cxF._NA:_WS , _sUU', '_/ds'],
    ['PK_', '_gkP', '_icsK:__tyIND:_icPG:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['SK_', '_gkS', '_icsK:__tyIND:_icPG:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['TK_', '_gkT', '_icsK:__tyIND:_icPG:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['FK_', '_gkF', '_icsK:_icKR:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['RK_', '_gkR', '_icsK:_icKR:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['FU_', '_gkF', '_gkU:_icKR:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['RU_', '_gkR', '_gkU:_icKR:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['UK_', '_gkU', '_icsK:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['UX_', '_gkU', '_icsX:_icsK:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['IX_', '_gkI', '_icsX:_icsK:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NA , _UUU', 'ds/_'],
    ['PKM_', '_gkP', '_icsK + _icsoM:__tyIND:_icPG:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['SKM_', '_gkS', '_icsK + _icsoM:__tyIND:_icPG:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['TKM_', '_gkT', '_icsK + _icsoM:__tyIND:_icPG:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['FKM_', '_gkF', '_icsK + _icsoM:__tyIND:__tyOBJ:_icKR', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['RKM_', '_gkR', '_icsK + _icsoM:__tyIND:__tyOBJ:_icKR', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['FUM_', '_gkF', '_gkU + _icsoM:__tyIND:__tyOBJ:_icKR', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['RUM_', '_gkR', '_gkU + _icsoM:__tyIND:__tyOBJ:_icKR', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['UKM_', '_gkU', '_icsK + _icsoM:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['UXM_', '_gkU', '_icsX + _icsoM:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['IXM_', '_gkI', '_icsX + _icsoM:__tyIND:__tyOBJ', '', '__enZB', '_cxN._NA , _cxF._NR , _UUU', 'ds/_'],
    ['__tyLOC', '_raTY', '', 'locations -- terra/tara/region/city/vilage/street/house/institution/appart. name : __arP', '__evQB', '_cxN._NA , _AT , _sUU', '__/ds'],
    ['_locTerra', '__tyLOC', '', 'terra -- continent', '__enZB', '_cxNT._NA , _AP , _sHz', '_/ds'],
    ['_locTara', '__tyLOC', '', 'tara', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_locRegi', '__tyLOC', '', 'region', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_locCity', '__tyLOC', '', 'city', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_locCapi', '__tyLOC', '', 'capital', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_locVill', '__tyLOC', '', 'village', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_locStr', '__tyLOC', '', 'street', '__enZB', '_cxNT._NA , _AT , _sHz', '_/ds'],
    ['_locHouse', '__tyLOC', '', 'house', '__enZB', '_cxNT._NA , _AP , _sHz', '_/ds'],
    ['_locInst', '__tyLOC', '', 'institution', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_locApp', '__tyLOC', '', 'appartment', '__enZB', '_cxNT._NA , _AT , _sHz', '_/ds'],
    ['__tyPIJ', '_raTY', '', 'person in juridic -- state - phisic/juridic/registered name : __arP', '__evQB', '_cxN._NA , _WR , _sUU', '__/ds'],
    ['_pijPhis', '__tyPIJ', '', 'phisic', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_pijJur', '__tyPIJ', '', 'juruduc', '__enZB', '_cxNT._NA , _AT , _sHz', '_/ds'],
    ['_pijReg', '__tyPIJ', '', 'registered -- name', '__enZB', '_cxNT._NA , _AT , _sHz', '_/ds'],
    ['__tyRES', '_raTY', '', 'resources -- host/disk/path/file/site/chat : __arP', '__evQB', '_cxN._NA , _AT , _sUU', '__/ds'],
    ['_resHOST', '__tyRES', '', 'host', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_resDISK', '__tyRES', '', 'disk', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_resPATH', '__tyRES', '', 'path -- name', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_resFILE', '__tyRES', '', 'file -- name', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_resLABEL', '__tyRES', '', 'label -- name', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_resSITE', '__tyRES', '', 'site -- name', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_resCHAT', '__tyRES', '', 'chat -- name', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_resREPO', '__tyRES', '', 'repositary -- name', '__enZB', '_cxNT._NA , _AQ , _sUU', '_/ds'],
    ['_resPROJ', '__tyRES', '', 'project -- name', '__enZB', '_cxNT._NA , _AQ , _sUU', '_/ds'],
    ['__tySITE', '_raTY', '_resSITE', 'com/md/org/... siye types name : __arP', '__evQB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['_siteCom', '__tySITE', '', 'comercial', '__enZB', '_cxNT._NA , _AT , _sHz', '_/ds'],
    ['_siteMD', '__tySITE', '#MD', 'tara - #MD', '__enZB', '_cxNT._NA , _cxF._AA , _sUU', '_/ds'],
    ['_siteOrg', '__tySITE', '', 'organisation non gov.', '__enZB', '_cxNT._NA , _AT , _sHz', '_/ds'],
    ['__tyFILE', '_raTY', '_resFILE', 'md/docx/php/sql/... filee types name : __arP', '__evQB', '_cxN._NA , _cxF._NA , _sUU', '__/ds'],
    ['_fileMD', '__tyFILE', '', 'mark down -- format', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fileDOCX', '__tyFILE', '@ms', 'document x - format', '__enZB', '_cxNT._NA , _AT:_ZA:_AS , _sUU', '_/ds'],
    ['_filePHP', '__tyFILE', '', 'PHP Hypertext Preprocessor -- Personal Home Page.', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_fileSQL', '__tyFILE', '', 'Structured Query Language', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['__tyPER', '_raTY', '__PER', ' -- types name : __arP', '__evQB', '_cxN._NA , _cxFT._NA , _sUU', '__/ds'],
    ['_perSon', '__tyPER', '', 'son', '__enZB', '_cxNT._NA , _AA , _sHz', '_/ds'],
    ['_perDout', '__tyPER', '', 'douther', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_perMama', '__tyPER', '', 'mama', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_perPapa', '__tyPER', '', 'papa', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_perHusb', '__tyPER', '', 'husband', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_perWife', '__tyPER', '', 'wife', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_perMStud', '__tyPER', '', 'midle studenr -- school', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AQ'],
    ['_perHStud', '__tyPER', '', 'higher studenr -- school', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AQ'],
    ['_perMTeach', '__tyPER', '', 'midle teacher -- school', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AP'],
    ['_perHTeach', '__tyPER', '', 'higher teacher -- school', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AP'],
    ['_perJIng', '__tyPER', '', 'junior ingineer', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AT'],
    ['_perMIng', '__tyPER', '', 'midle ingineer', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AT'],
    ['_perBEnd', '__tyPER', '', 'back end ingineer', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AT'],
    ['_perFEnd', '__tyPER', '', 'front end ingineer', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AT'],
    ['_perFStack', '__tyPER', '', 'full stack ingineer', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AP'],
    ['_perSIng', '__tyPER', '', 'senior ingineer', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AT'],
    ['_perLIng', '__tyPER', '', 'lead ingineer', '__enZB', '_cxNT._NA , _AS:_ZA , _sUH', '_/ds/dso:_AT'],
    ['_perCTO', '__tyPER', '', 'Chief Technology Officer', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['_perCEO', '__tyPER', '', 'Chief Executive Officer', '__enZB', '_cxNT._NA , _WR , _sUU', '_/ds'],
    ['__tyCHAT', '_raTY', '_resCHAT', 'chat -- types name : __arP', '__evQB', '_cxN._NA , _AA , _sUU', '__/ds'],
    ['_chatQUE', '__tyCHAT', '', 'question', '__enZB', '_cxNT._NA , _AT , _sUU', '_/ds'],
    ['_chatREP', '__tyCHAT', '', 'reply', '__enZB', '_cxNT._NA , _AT , _sUU', '_/ds'],
    ['_chatTODO', '__tyCHAT', '', 'to do -- description of trouble', '__enZB', '_cxNT._NA , _AR , _sUU', '_/ds'],
    ['_chatIDEA', '__tyCHAT', '_chatTODO', 'idea of solution for _chatTODO', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['_chatDONE', '__tyCHAT', '_chatIDEA', 'done - solved solution for _chatTODO or _chatIDEA', '__enZB', '_cxNT._NA , _AA , _sUU', '_/ds'],
    ['__stCHAT', '__raST', '_resCHAT', 'chat -- types name : __nuZB', '__evQB', '_cxNT._NA , _AA , _sUU', '__/ds'],
    ['_stINI', '__stCHAT', '', 'initialized defaul', '__enZB', '_cxNT._XA , _AT , _sUU', '_/ds'],
    ['_stSOLV', '__stCHAT', '', 'solved can be folowed with _chatDONE record', '__enZB', '_cxNT._XA , _AQ , _sUU', '_/ds'],
    ['__tyCON', '_raTY', '', 'contacts -- types name : __arP', '__evQB', '_cxN._NA , _AT , _sUU', '__/ds'],
    ['_cpGSM', '__tyCON', '_gkP', 'gsm primary(personal)', '__enZB', '_cxNT._NS , _cxF._NA , _ssU', '_/ds/dso:_AA'],
    ['_csGSM', '__tyCON', '_gkS', 'gsm secondary(personal)', '__enZB', '_cxNT._NS , _cxF._NA , _ssU', '_/ds/dso:_AA'],
    ['_ctGSM', '__tyCON', '_gkT', 'gsm tertiary(working)', '__enZB', '_cxNT._NS , _cxF._NA , _ssU', '_/ds/dso:_AA'],
    ['_cpMail', '__tyCON', '_gkP', 'mail primary(personal)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_csMail', '__tyCON', '_gkS', 'mail secondary(personal)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_ctMail', '__tyCON', '_gkT', 'mail tertiary(working)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_cpTel', '__tyCON', '_gkP', 'tel. primary(personal)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_csTel', '__tyCON', '_gkS', 'tel. secondary(personal)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_ctTel', '__tyCON', '_gkT', 'tel. tertiary(working)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_cpLogin', '__tyCON', '_gkP', 'login primary(personal)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_csLogin', '__tyCON', '_gkS', 'login secondary(personal)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_ctLogin', '__tyCON', '_gkT', 'login tertiary(working)', '__enZB', '_cxNT._NS , _cxF._NA , _ssH', '_/ds/dso:_AA'],
    ['_stActive', '__raST', '', 'active', '__enZB', '_cxNT._NA , _AA , _sHz', '_/ds'],
    ['_stSusp', '__raST', '', 'suspend', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_stSucc', '__raST', '', 'success', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_stFail', '__raST', '', 'failed', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_stOpen', '__raST', '', 'opened', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_stClos', '__raST', '', 'closed', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_stEnter', '__raST', '', 'entered', '__enZB', '_cxNT._NA , _AP , _sHz', '_/ds'],
    ['_stLeave', '__raST', '', 'leaved', '__enZB', '_cxNT._NA , _AP , _sHz', '_/ds'],
    ['_stStart', '__raST', '', 'start', '__enZB', '_cxNT._NA , _AP , _sHz', '_/ds'],
    ['_stStop', '__raST', '', 'stop', '__enZB', '_cxNT._NA , _AQ , _sHz', '_/ds'],
    ['_stResid', '__raST', '', 'resident', '__enZB', '_cxNT._NA , _AP , _sHz', '_/ds'],
    ['_stGuest', '__raST', '', 'guest', '__enZB', '_cxNT._NA , _AP , _sHz', '_/ds'],
    ['_stLevel', '__raST', '', 'level', '__enZB', '_cxNT._NA , _AA , _sHz', '_/ds'],
    ['__tyTest', '_raTY', '', 'test -- types name : __arP', '__evQB', '_cxN._NA , _AA , _sHz', '__/ds'],
    ['_testComby1', '__tyTest', '', 'combynations -- one rule field is changed to all ruels : 1', '__evQB', '_cxNT._NA , _AP , _sHz', '_/ds/dso:_exV._UA'],
    ['_testComby2', '__tyTest', '', 'combynations -- one reule field changsed to all comby of 2 subrules : 2', '__evQB', '_cxNT._NA , _AP , _sHz', '_/ds/dso:_exV._UA'],
    ['__tyERR', '_raTY', '', 'error -- types name : __enZB', '__evQB', '_cxN._NA , _AT , _sUz', '__/ds'],
    ['_eNO_ERR', '__tyERR', '', 'no errors - default', '__enZB', '_cxNT._NS , _AA , _sUU', '_/dsx/dsn/_/dso:_AT'],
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
    ['_i0_mAgV', '_RA', '@mA + @gV', ' -- houses + cars + ...', '__enZB', '_cxF._AR , _ZZ , _zzz', '_/fcc/_/ds', '', '', 'i0'],
    ['_i1_gV', '_RA', '@gV', ' -- ideas', '__enZB', '_cxF._AR , _ZZ , _zzz', '_/fcc/_/ds', '', '', 'i1'],
    ['_i2_cGgV', '_RA', '@cG + @gV', ' -- medtech', '__enZB', '_cxF._AR , _ZZ , _zzz', '_/fcc/_/ds', '', '', 'i2'],
    ['_i3_pIgV', '_RA', '@pI + @gV', ' -- Konkurs', '__enZB', '_cxF._AR , _ZZ , _zzz', '_/fcc/_/ds', '', '', 'i3'],
    ['_i4_gGgV', '_RA', '@gG + @gV', ' -- VSync', '__enZB', '_cxF._AR , _ZZ , _zzz', '_/fcc/_/ds', '', '', 'i4'],
    ['_wRA', '_RA', '_hieSCH', 'with -- db schema', '__enZB', '_WR , _cxN._AA , _sUU', '_/ds', '', '', ''],
    ['_wRA_LOG', '_RA', '_hieSCH', 'log -- storage db schema', '__enZB', '_ZZ , _AA , _UUz', '_/dst/_/ds', '_wRA', '', ''],
    ['_wRA_NLP', '_RA', '_hieSCH', 'natural lang processing -- db schema', '__enZB', '_ZZ , _WR , _UUz', '_/dst/_/ds', '_wRA', '', ''],
    ['_wRA_i0_mAgV', '_i0_mAgV', '_hieSCH', '', '__enZB', '_ZZ , _cxNU._UA , _zzz', '_/dst/ds', '_wRA', '', ''],
    ['_wRA_i1_gV', '_i1_gV', '_hieSCH', '', '__enZB', '_ZZ , _cxNU._UA , _zzz', '_/dst/ds', '_wRA', '', ''],
    ['_wRA_i2_cGgV', '_i2_cGgV', '_hieSCH', '', '__enZB', '_ZZ , _cxNU._UA , _zzz', '_/dst/ds', '_wRA', '', ''],
    ['_wRA_i3_pIgV', '_i3_pIgV', '_hieSCH', '', '__enZB', '_ZZ , _cxNU._UA , _zzz', '_/dst/ds', '_wRA', '', ''],
    ['_wRA_i4_gGgV', '_i4_gGgV', '_hieSCH', '', '__enZB', '_ZZ , _cxNU._UA , _zzz', '_/dst/ds', '_wRA', '', ''],
    ['_m0_RA', '_wRA', '_hieM', ' -- main module for all initiatives', '__enZB', '_ZZ , _cxN._NA , _UUU', '_/fcc/_/ds', '', '', 'm0'],
    ['_m1_WT', '_wRA_i1_gV', '_hieM', 'wine tech -- new version for raFTI_v6', '__enZB', '_ZZ , _WR , _UUU', '_/fcc/_/ds', '', '', 'm1'],
    ['_m2_MT', '_wRA', '_hieM', 'med tech -- --//--', '__enZB', '_ZZ , _WR , _UUU', '_/fcc/_/ds', '', '', 'm2'],
    ['_m3_HT', '_wRA_i0_mAgV', '_hieM', 'house tech -- --//--', '__enZB', '_ZZ , _WR , _UUU', '_/fcc/_/ds', '', '', 'm3'],
    ['_m4_TS', '_wRA_i3_pIgV', '_hieM', 'trening systems -- new using of Konkurs', '__enZB', '_ZZ , _WR , _UUU', '_/fcc/_/ds', '', '', 'm4'],
    ['_m5_VH', '_wRA_i4_gGgV', '_hieM', 'VSync History', '__enZB', '_ZZ , _WR , _UUU', '_/fcc/_/ds', '', '', 'm5'],
    ['_mW_LOG', '_wRA_LOG', '_hieM', '', '__enZB', '_ZZ , _cxNO._AA , _UUU', '_/fcc/_/ds', '', '', 'mW'],
    ['_mZ_NLP', '_wRA_NLP', '_hieM', '', '__enZB', '_ZZ , _cxNO._AA , _UUU', '_/fcc/_/ds', '', '', 'mZ'],
    ['_a0_Core', '_RA', '_hieA', 'core -- main aggregate', '__enZB', '_ZZ , _AA , _sHz', '_/fcc/_/ds', '', '', 'a0'],
    ['_a1_DOC', '_RA', '_hieA', 'documents', '__enZB', '_ZZ , _AT , _UUU', '_/fcc/_/ds', '', '', 'a1'],
    ['_a2_TY', '_RA', '_hieA', 'types', '__enZB', '_ZZ , _AD , _UUU', '_/fcc/_/ds', '', '', 'a2'],
    ['_a3_OBJ', '_RA', '_hieA', 'objects', '__enZB', '_ZZ , _AT , _UUU', '_/fcc/_/ds', '', '', 'a3'],
    ['_a4_LOC', '_RA', '_hieA', 'locations', '__enZB', '_ZZ , _AT , _UUU', '_/fcc/_/ds', '', '', 'a4'],
    ['_a5_PER', '_RA', '_hieA', 'persons', '__enZB', '_ZZ , _AT , _UUU', '_/fcc/_/ds', '', '', 'a5'],
    ['_a6_CON', '_RA', '_hieA', 'contacts', '__enZB', '_ZZ , _AT , _UUU', '_/fcc/_/ds', '', '', 'a6'],
    ['_a7_BODY', '_RA', '_hieA', 'body - human/animal', '__enZB', '_ZZ , _AQ , _UUU', '_/fcc/_/ds', '', '', 'a7'],
    ['_a8_UROL', '_RA', '_hieA', 'urologia', '__enZB', '_ZZ , _AQ , _UUU', '_/fcc/_/ds', '', '', 'a8'],
    ['_a9_PSIH', '_RA', '_hieA', 'psiholgia', '__enZB', '_ZZ , _AQ , _UUU', '_/fcc/_/ds', '', '', 'a9'],
    ['_aA_CHIR', '_RA', '_hieA', 'chirurgia', '__enZB', '_ZZ , _AQ , _UUU', '_/fcc/_/ds', '', '', 'aA'],
    ['_aB_CARD', '_RA', '_hieA', 'cardiologia', '__enZB', '_ZZ , _AQ , _UUU', '_/fcc/_/ds', '', '', 'aB'],
    ['_aC_NEUR', '_RA', '_hieA', 'neurology', '__enZB', '_ZZ , _AQ , _UUU', '_/fcc/_/ds', '', '', 'aC'],
    ['_aR_RES', '_RA', '_hieA', 'resources', '__enZB', '_ZZ , _AT , _UUU', '_/fcc/_/ds', '', '', 'aR'],
    ['_aS_SOL', '_RA', '_hieA', 'solutions', '__enZB', '_ZZ , _AT , _UUU', '_/fcc/_/ds', '', '', 'aS'],
    ['_aU_URP', '_RA', '_hieA', 'user role permissions', '__enZB', '_ZZ , _WR , _UUU', '_/fcc/_/ds', '', '', 'aU'],
    ['_aT_TLE', '_RA', '_hieA', 'time lines events', '__enZB', '_ZZ , _WR , _UUU', '_/fcc/_/ds', '', '', 'aT'],
    ['_aV_VER', '_RA', '_hieA', 'versions', '__enZB', '_ZZ , _AT , _UUU', '_/fcc/_/ds', '', '', 'aV'],
    ['_aW_WDOG', '_RA', '_hieA', 'watch-dog', '__enZB', '_AS:_ZA , _AT , _UUU', '_/fcc/_/ds', '', '', 'aW'],
    ['_aX_EXPR', '_RA', '_hieA', 'expresions', '__enZB', '_ZZ , _AQ , _UUU', '_/fcc/_/ds', '', '', 'aX'],
    ['_aY_YBUG', '_RA', '_hieA', 'yet-de-buger', '__enZB', '_AS:_ZA:_ZA , _AT , _UUU', '_/fcc/_/ds', '', '', 'aY'],
    ['_aZ_ZENG', '_RA', '_hieA', 'z-english -- referential english - ebanble all fixes for all words', '__enZB', '_AS , _AT , _UUU', '_/fcc/_/ds', '', '', 'aZ'],
    ['_raCore__arP', '_m0_RA', '_a0_Core', ' -- main aggregate unic number register', '__enZB', '_cxNO._AA , _cxFO._AA , _szz',
      '_/ds/__/dst', '__arP', 'COMMENT onA_MOD _mod__arP', 'o000a'],
    ['_raCore__arPD_DS', '_m0_RA', '_a0_Core', 'Designation Shortest -- main aggregate detalisation', '__enZB', '_cxNO._AA , _cxFO._AA , _szz',
      '_/ds/__/dst/_/dso:_WR', '__arPD', 'COMMENT onB_MOD _mod__DS', 'o000b'],
    ['_raCore__acPP_meta', '_m0_RA', '_a0_Core', 'meta -- php code component', '__enZB', '_cxNO._AA , _cxFO._AA , _szz',
      '_/ds/__/dst/_/dso:_AA', '__acPP', '', 'o001a'],
    ['_raCore__acPP_ini', '_m0_RA', '_a0_Core', 'initialisation -- php code component', '__enZB', '_cxNO._AA , _cxFO._AA , _szz',
      '_/ds/__/dst/_/dso:_AT', '__acPP', '', 'o002a'],
    ['_raCore__acPP_raDS', '_m0_RA', '_a0_Core', '_raDS -- php code for _raDS lang. interpreter', '__enZB', '_cxNO._AA , _cxFO._AA , _szz',
      '_/ds/__/dst/_/dso:_exM._AA', '__acPP', '', 'o003a'],
    ['_raCore__acPP_api', '_m0_RA', '_a0_Core', 'app. programm interface -- php code component', '__enZB', '_cxNO._AA , _cxFO._AA , _szz',
      '_/ds/__/dst/_/dso:_WR', '__acPP', '', 'o00Za'],
    ['_raDOC__arP', '_m0_RA', '_a1_DOC', ' --', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP', 'COMMENT onA_MOD _mod__DS', 'o010a'],
    ['_raDOC__acPG_list', '_m0_RA', '_a1_DOC', 'list -- like simplest format', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz',
      '_/ds/__/dst/_/dso:_AA', '__acPG', 'COMMENT onB_MOD _mod__DS', 'o011a'],
    ['_raDOC__acPG_post', '_m0_RA', '_a1_DOC', 'post -- like format with __PER and __RES references', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz',
      '_/ds/__/dst/_/dso:_AA', '__acPG', 'COMMENT onB_MOD _mod__DS', 'o012a'],
    ['_raTY__arP', '_m0_RA', '_a2_TY', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o020a'],
    ['_raOBJ__arP', '_m0_RA', '_a3_OBJ', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o030a'],
    ['_raOBJ__arPD_seg', '_m0_RA', '_a3_OBJ', 'segments', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst/_/dso:_AT', '__arPD',
      'COMMENT onB_MOD _chk_seg', 'o031a'],
    ['_raOBJ__acPG_hie', '_m0_RA', '_a3_OBJ', '_hieV -- grid', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst/_/dso:_XA', '__acPG', '', 'o032a'],
    ['_raLOC__arP', '_m0_RA', '_a4_LOC', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o040a'],
    ['_raPER__arP', '_m0_RA', '_a5_PER', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o050a'],
    ['_raPER__acPG_hie', '_m0_RA', '_a5_PER', 'hierarchy -- __PER to __LOC or __CON or__PER grid', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz',
      '_/ds/__/dst/_/dso:_AT', '__acPG', '', 'o051a'],
    ['_raCON__arP', '_m0_RA', '_a6_CON', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o060a'],
    ['_raRES__arP', '_m0_RA', '_aR_RES', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o0R0a'],
    ['_raRES__acPG_chat', '_m0_RA', '_aR_RES', 'chat like file.md in _raRES__arP', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst/_/dso:_AA',
      '__acPG', 'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'o0R2a'],
    ['_logVER__arT', '_mW_LOG', '_aV_VER', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arT',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'oWV0a'],
    ['_logVER__acTG_build', '_mW_LOG', '_aV_VER', 'build storage', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst/_/dso:_AA', '__acTG',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'oWV1a'],
    ['_logVER__acTG_test', '_mW_LOG', '_aV_VER', 'test', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst/_/dso:_AA', '__acTG',
      ' , _mod__EEXPR', 'oWV2a'],
    ['_logVER__acTG_test_raDS_src', '_mW_LOG', '_logVER__acTG_test', '_raDS source for _raDS_trans()', '__enZB', '_cxFU._UA , _AA , _zzz',
      'dsx/_/dsn/_/dso:_CA', '__acTG', ' , _mod__EEXPR', 'oWV3a'],
    ['_logVER__acTG_test_raDS_srcRET', '_mW_LOG', '_logVER__acTG_test_raDS_src', 'return of _raDS_trans()', '__enZB', '_cxFU._UA , _AT , _zUU',
      'ds', '__acTG', ' , _mod__EEXPR', 'oWV4a'],
    ['_logWDOG__arT', '_mW_LOG', '_aW_WDOG', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arT',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'oWW0a'],
    ['_logWDOG__acTG', '_mW_LOG', '_aW_WDOG', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__acTG',
      'COMMENT onB_MOD _mod__DS , _mod__EEXPR', 'oWW1a'],
    ['_raEXPR__arP', '_m0_RA', '_aX_EXPR', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP', '', 'o0X0a'],
    ['_raEXPR__acPG', '_m0_RA', '_aX_EXPR', 'grid of references', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__acPG', '', 'o0X1a'],
    ['_raYBUG__arP', '_m0_RA', '_aY_YBUG', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arP', '', 'o0Y0a'],
    ['_mtBODY__arS', '_m2_MT', '_a7_BODY', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o270a'],
    ['_mtUROL__arS', '_m2_MT', '_a8_UROL', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o280a'],
    ['_mtPSIH__arS', '_m2_MT', '_a9_PSIH', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o290a'],
    ['_mtCHIR__arS', '_m2_MT', '_aA_CHIR', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o2A0a'],
    ['_mtCARD__arS', '_m2_MT', '_aB_CARD', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o2B0a'],
    ['_mtNEUR__arS', '_m2_MT', '_aC_NEUR', '', '__enZB', '_cxNO._AA , _cxFO._AA , _sUz', '_/ds/__/dst', '__arS', '', 'o2C0a'],
    ['__DS', '_raCore__arPD_DS', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxNO._AA , _zzz', '__/ds', '__arP', 'NULL', ''],
    ['__TY', '_raTY__arP', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxN._NA , _zzz', '__/ds', '__arP', 'NULL', ''],
    ['__OBJ', '_raOBJ__arP', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxN._NA , _zzz', '__/ds', '__arP', 'NULL', ''],
    ['__LOC', '_raLOC__arP', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxN._NA , _zzz', '__/ds', '__arP', 'NULL', ''],
    ['__PER', '_raPER__arP', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxN._NA , _zzz', '__/ds', '__arP', 'NULL', ''],
    ['__CON', '_raCON__arP', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxN._NA , _zzz', '__/ds', '__arP', 'NULL', ''],
    ['__RES', '_raRES__arP', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxN._NA , _zzz', '__/ds', '__arP', 'NULL', ''],
    ['__VER', '_logVER__arT', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxN._NA , _zzz', '__/ds', '__arT', 'NULL', ''],
    ['__EXPR', '_raEXPR__arP', '__tyOBJ:_hieV', '', '__enZB', '_ZZ , _cxN._NA , _zzz', '__/ds', '__arP', 'NULL', ''],
    // _raCore__arP
    ['_arP', '_raCore__arP', '_hieV', 'primary register functor', '__enZB', '_ZZ , _ZZ , _zzz', '_/dst', '__arP', 'NOT NULL', ''],
    ['cre__dsDB', '_raCore__arP', '_hieV', 'create', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__dsDB', 'NOT NULL DEFAULT CURRENT_TIMESTAMP', ''],
    ['upd__dsDB', '_raCore__arP', '_hieV', 'update', '__enZB', '_AT , _ZZ , _sUz', 'ds/__/dst', '__dsDB', 'NOT NULL DEFAULT CURRENT_TIMESTAMP', ''],
    ['PK_arP', '_raCore__arP', '_arP', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    // _raCore__arPD_DS
    ['cn__arP', '_raCore__arPD_DS', '_cN:_hieV', 'reference to primary register', '__enZB', '_cxF._AA , _ZZ , _ssz', 'ds/__/dst', '__arP', 'NOT NULL', ''],
    ['_arDS', '_raCore__arPD_DS', '__arP:_hieV', ' -- primary register ds functor', '__enZB', '_cxFT._XA , _cxNO._AA , _sUU', '_/ds', '__bvPQ', 'NOT NULL', ''],
    ['PK_cn__arP', '_raCore__arPD_DS', 'cn__arP', '', '__enZB', '_ZZ , _cxFU._UA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    ['UK_arDS', '_raCore__arPD_DS', '_arDS', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'UK_', '', ''],
    ['FU_raCore__arPD_DS_cn', '_raCore__arPD_DS', 'cn__arP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_raCore__arP (_arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _raTY__arP
    ['cxN__DS', '_raTY__arP', '_cX:_hieV', 'near -- reference to primary register', '__enZB', '_cxF._AA , _AS , _sUz', 'dsx/dsn/__/dst', '__DS', 'NOT NULL', ''],
    ['cxF__EXPR', '_raTY__arP', '_cX:_hieV', 'far -- reference to expression of references', '__enZB', '_cxF._AA , _AS , _sUz', 'dsx/dsn/__/dst',
      '__EXPR', 'NULL DEFAULT NULL', ''],
    ['expl__bvKB', '_raTY__arP', '_hieV', 'explanation', '__enZB', '_AQ , _ZZ , _szz', 'ds/__/dst', '__bvKB', "NOT NULL DEFAULT ''", ''],
    ['val__tyFLD', '_raTY__arP', '__tyFLD:_hieV', 'value', '__enZB', '_AT , _cxFT._AA , _szz', 'dsx/__/dsn', '__arP', 'NOT NULL', ''],
    ['rule__EXPR', '_raTY__arP', '_hieV', 'rule -- reference to expression of references for (ds) part', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst',
      '__EXPR', 'NOT NULL', ''],
    ['te__EXPR', '_raTY__arP', '_hieV', 'template -- reference to expression of references for all parts', '__enZB', '_AD , _ZZ , _szz', 'ds/__/dst',
      '__EXPR', 'NOT NULL', ''],
    ['val__bvPQ', '_raTY__arP', 'val__tyFLD:expl__bvKB:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__bvPQ', "NOT NULL DEFAULT ''", ''],
    ['main__bvPQ', '_raTY__arP', 'expl__bvKB:_hieV', 'main part of expl__bvKB - all before ( -- )[remark design]', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__bvPQ', "NOT NULL DEFAULT ''", ''],
    ['FU_raTY__arP_cn', '_raTY__arP', 'cn__arP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_raCore__arPD_DS (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raTY__arP_cxN', '_raTY__arP', 'cxN__DS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raTY__arP_cxF', '_raTY__arP', 'cxF__EXPR', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON DELETE SET NULL ON UPDATE CASCADE', ''],
    ['FK_raTY__arP_tyFLD', '_raTY__arP', 'val__tyFLD', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxFT._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON UPDATE CASCADE', ''],
    ['FK_raTY__arP_rule', '_raTY__arP', 'rule__EXPR', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raEXPR__arP (cn__arP) ON UPDATE CASCADE', ''],
    ['FK_raTY__arP_te', '_raTY__arP', 'te__EXPR', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON UPDATE CASCADE', ''],
    // _raOBJ__arP - clone all fields from _raTY__arP and extend it to next fields
    ['cn__tyOBJ', '_raOBJ__arP', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyOBJ', 'NULL DEFAULT NULL', ''],
    ['ext__bvKB', '_raOBJ__arP', '_hieV', 'extended -- parameters of field', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst',
      '__bvKB', "NOT NULL DEFAULT ''", ''],
    ['fcc__svQB', '_raOBJ__arP', 'fcc:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _zzz', 'ds/__/dst',
      '__svQB', 'CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL DEFAULT NULL', ''],
    ['UK_fcc', '_raOBJ__arP', 'fcc__svQB', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'UK_', '', ''],
    ['FK_raOBJ__arP_TY', '_raOBJ__arP', 'cn__tyOBJ', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._XA', 'FK_', '_raTY__arP (cn__arP) ON DELETE SET NULL ON UPDATE CASCADE', ''],
    // _raOBJ__acPG_hie
    ['par__OBJ', '_raOBJ__acPG_hie', '_hieV', 'parent', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__OBJ', 'NULL', ''],
    ['chi__OBJ', '_raOBJ__acPG_hie', '_hieV', 'child', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__OBJ', 'NULL', ''],
    ['multi__OBJ', '_raOBJ__acPG_hie', '_hieV', 'multi -- fields keys', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__OBJ', 'NULL', ''],
    ['row__nuZB', '_raOBJ__acPG_hie', '_hieV', 'row', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__nuZB', 'NOT NULL', ''],
    ['UKM_raOBJ__acPG_hie_par', '_raOBJ__acPG_hie', 'par__OBJ', '', '__enZB', '_cxNU._UA , _ZZ , _zzz', 'dst/ds/_/dso:_cxF._AA', 'UKM_', '', ''],
    ['FK_raOBJ__acPG_hie_par', '_raOBJ__acPG_hie', 'par__OBJ', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raOBJ__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raOBJ__acPG_hie_chi', '_raOBJ__acPG_hie', 'chi__OBJ', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raOBJ__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raOBJ__acPG_hie_multi', '_raOBJ__acPG_hie', 'multi__OBJ', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raOBJ__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _raOBJ__arPD_seg
    ['next__nuDB', '_raOBJ__arPD_seg', '_hieV', 'next -- segment offset', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__nuDB', 'NOT NULL', ''],
    ['start__nuDB', '_raOBJ__arPD_seg', '_hieV', 'start -- segment offset', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__nuDB', 'NOT NULL', ''],
    ['FU_raOBJ__arPD_seg_cn', '_raOBJ__arPD_seg', 'cn__arP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_raCore__arP (_arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _raEXPR__arP
    ['_cnt__nuZB', '_raEXPR__arP', '_hieV', 'count', '__enZB', '_CT , _ZZ , _szz', '_/ds/__/dst', '__nuZB', 'NOT NULL DEFAULT 0', ''],
    ['cn__tySEP', '_raEXPR__arP', '__tySEP:_hieV', '_cN', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dso:_cxFT._AA', '__arP', 'NOT NULL', ''],
    ['FU_raEXPR__arP_cn', '_raEXPR__arP', 'cn__arP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_raCore__arPD_DS (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raEXPR__arP_tySEP', '_raEXPR__arP', 'cn__tySEP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxFT._AA', 'FK_', '_raTY__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _raEXPR__acPG
    ['par__arP', '_raEXPR__acPG', '_hieV', 'parent', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__arP', 'NOT NULL', ''],
    ['chi__arP', '_raEXPR__acPG', '_hieV', 'child', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__arP', 'NOT NULL', ''],
    ['PKM_raEXPR__acPG_par', '_raEXPR__acPG', 'par__arP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz', 'dst/ds/_/dso:_cxF._AA', 'PKM_', '', ''],
    ['FU_raEXPR__acPG_par', '_raEXPR__acPG', 'par__arP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_raEXPR__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raEXPR__acPG_chi', '_raEXPR__acPG', 'chi__arP', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON UPDATE CASCADE', ''],
    // _raLOC__arP
    ['cn__tyLOC', '_raLOC__arP', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyLOC', 'NULL DEFAULT NULL', ''],
    ['FK_raLOC__arP_TY', '_raLOC__arP', 'cn__tyLOC', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._XA', 'FK_', '_raTY__arP (cn__arP) ON UPDATE CASCADE', ''],
    // _raPER__arP
    ['cn__tyPIJ', '_raPER__arP', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyPIJ', 'NULL DEFAULT NULL', ''],
    ['ym__nuDB', '_raPER__arP', '_hieV', 'year mounth', '__enZB', '_WR , _ZZ , _szz', 'ds/__/dst', '__nuDB', 'NULL DEFAULT NULL', ''],
    ['FK_raPER__arP_TY', '_raPER__arP', 'cn__tyPIJ', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._XA', 'FK_', '_raTY__arP (cn__arP) ON UPDATE CASCADE', ''],
    // _raPER__acPG_hie
    ['par__DS', '_raPER__acPG_hie', '_hieV', 'parent', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__DS', 'NULL', ''],
    ['chi__DS', '_raPER__acPG_hie', '_hieV', 'child', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst', '__DS', 'NULL', ''],
    ['chi__TY', '_raPER__acPG_hie', 'chi__DS:_hieV', '__tyPER + __tyCON + __tyLOC', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__TY', 'NULL', ''],
    ['chi__raST', '_raPER__acPG_hie', 'chi__DS:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__raST', 'NOT NULL', ''],
    ['PKM_raPER__acPG_hie_par', '_raPER__acPG_hie', 'par__DS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz', 'dst/ds/_/dso:_cxF._AA', 'PKM_', '', ''],
    ['FU_raPER__acPG_hie_par', '_raPER__acPG_hie', 'par__DS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_raCore__arPD_DS (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raPER__acPG_hie_chi', '_raPER__acPG_hie', 'chi__DS', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raPER__acPG_hie_TY', '_raPER__acPG_hie', 'chi__TY', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._AA', 'FK_', '_raTY__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raPER__acPG_hie_ST', '_raPER__acPG_hie', 'chi__raST', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._NA', 'FK_', '_raTY__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _raCON__arP
    ['cn__tyCON', '_raCON__arP', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyCON', 'NULL DEFAULT NULL', ''],
    ['FK_raCON__arP_TY', '_raCON__arP', 'cn__tyCON', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._XA', 'FK_', '_raTY__arP (cn__arP) ON UPDATE CASCADE', ''],
      // _raRES__arP
    ['cn__tyRES', '_raRES__arP', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyRES', 'NULL DEFAULT NULL', ''],
    ['cn__blGB', '_raRES__arP', '_cN:_hieV', ' -- GBytes content store', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__blGB', 'NULL DEFAULT NULL', ''],
    ['FK_raRES__arP_TY', '_raRES__arP', 'cn__tyRES', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._XA', 'FK_', '_raTY__arP (cn__arP) ON UPDATE CASCADE', ''],
    // _raRES__acPG_chat
    ['cn__RES', '_raRES__acPG_chat', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _ssz', 'ds/__/dst', '__RES', 'NOT NULL', ''],
    ['fcc__EXPR', '_raRES__acPG_chat', 'fccC:_hieV', '', '__enZB', '_cxF._XA , _ZZ , _ssz', 'ds/__/dst', '__EXPR', 'NOT NULL', ''],
    ['reply__PER', '_raRES__acPG_chat', '_hieV', 'reply __PER -- autor', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__PER', 'NOT NULL', ''],
    ['reply__tyCHAT', '_raRES__acPG_chat', 'reply__PER:_hieV', 'reply type', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyCHAT', 'NOT NULL', ''],
    ['sum__svKB', '_raRES__acPG_chat', '_hieV', 'summary of replica', '__enZB', '_AT , _ZZ , _zzz', 'ds/__/dst', '__svKB', "NOT NULL DEFAULT ''", ''],
    ['ref__EXPR', '_raRES__acPG_chat', '_hieV', 'reference if any', '__enZB', '_AT , _ZZ , _zzz', 'ds/__/dst', '__EXPR', 'NULL DEFAULT NULL', ''],
    ['cn__stCHAT', '_raRES__acPG_chat', '_cN:_hieV', 'status of chat record', '__enZB', '_cxF._AA , _ZZ , _ssz', 'ds/__/dst', '__stCHAT', 'NOT NULL DEFAULT 0', ''],
    ['UKM_raRES__acPG_chat_cn', '_raRES__acPG_chat', 'cn__RES', '', '__enZB', '_cxNU._UA , _ZZ , _zzz', 'dst/ds/_/dso:_cxF._AA', 'UKM_', 'NOT NULL', ''],
    ['FU_raRES__acPG_chat_RES', '_raRES__acPG_chat', 'cn__RES', '', '__enZB', '_cxNU._UA , _ZZ , _zzU',
      'dst/ds/_/dso:_cxFT._AA', 'FU_', '_raRES__arP (cn__arP) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_raRES__acPG_chat_fcc', '_raRES__acPG_chat', 'fcc__EXPR', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON UPDATE CASCADE', ''],
    ['FK_raRES__acPG_chat_ref', '_raRES__acPG_chat', 'ref__EXPR', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_raCore__arPD_DS (cn__arP) ON UPDATE CASCADE', ''],
    ['FK_raRES__acPG_chat_PER', '_raRES__acPG_chat', 'reply__PER', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxFT._AA', 'FK_', '_raPER__arP (cn__arP) ON UPDATE CASCADE', ''],
    ['FK_raRES__acPG_chat_tyCHAT', '_raRES__acPG_chat', 'reply__tyCHAT', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxFT._AA', 'FK_', '_raTY__arP (cn__arP) ON UPDATE CASCADE', ''],
    // _logVER__arT
    ['_arT', '_logVER__arT', '_hieV', 'tertiary register functor', '__enZB', '_ZZ , _ZZ , _zzz', '_/dst', '__arT', 'NOT NULL', ''],
    ['ref__svPQ', '_logVER__arT', '_hieV', 'reference -- version number', '__enZB', '_AT , _ZZ , _szz', 'ds/__/dst'
      , '__svPQ', 'CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL DEFAULT NULL', ''],
    ['major__nuDB', '_logVER__arT', '_hieV', 'major -- to event', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__nuDB', 'NOT NULL', ''],
    ['minor__nuDB', '_logVER__arT', '_hieV', 'minor -- version number', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__nuDB', 'NOT NULL', ''],
    ['build__nuDB', '_logVER__arT', '_hieV', 'build -- version number', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__nuDB', 'NOT NULL', ''],
    ['expl__svKB', '_logVER__arT', '_hieV', 'explanation', '__enZB', '_AQ , _ZZ , _szz', 'ds/__/dst', '__svKB', "NOT NULL DEFAULT ''", ''],
    ['PK_arT', '_logVER__arT', '_arT', '', '__enZB', '_ZZ , _cxF._AA , _zzz', 'dst/_/ds', 'PK_', '', ''],
    ['UKM_logVER__arT_ref', '_logVER__arT', 'ref__svPQ', '', '__enZB', '_cxNU._UA , _ZZ , _zzz', 'dst/ds/_/dso:_cxF._AA', 'UKM_', '', ''],
    // _logVER__acTG_build
    ['cn__VER', '_logVER__acTG_build', '_cN:_hieV', 'reference to tertiary register', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__VER', 'NOT NULL', ''],
    ['PKM_logVER__acTG_build_cn', '_logVER__acTG_build', 'cn__VER', '', '__enZB', '_cxNU._UA , _ZZ , _zzz', 'dst/ds/_/dso:_cxF._AA', 'PKM_', '', ''],
    ['FU_logVER__acTG_build_cn', '_logVER__acTG_build', 'cn__VER', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FU_', '_logVER__arT (_arT) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _logVER__acTG_test
    ['_arID', '_logVER__acTG_test', '_cN:_hieV', 'register local ID', '__enZB', '_cxF._AA , _ZZ , _szz', '_/dst', '__arID', 'AUTO_INCREMENT NOT NULL', ''],
    ['cn__tyTest', '_logVER__acTG_test', '_cN:_hieV', 'type (_testComby1/_testComby2/...)', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__tyTest', 'NOT NULL', ''],
    ['seed__nuDB', '_logVER__acTG_test', '_hieV', 'seed -- for random function', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '__nuDB', 'NOT NULL', ''],
    ['PK_arID', '_logVER__acTG_test', '_arID', '', '__enZB', '_ZZ , _cxFU._UA , _zzz', 'dst/ds', 'PK_', '', ''],
    ['FK_logVER__acTG_test_VER', '_logVER__acTG_test', 'cn__VER', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxFT._AA', 'FK_', '_logVER__arT (_arT) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _logVER__acTG_test_raDS_src
    ['test__arID', '_logVER__acTG_test_raDS_src', '_logVER__acTG_test:_hieV', '_raOBJ__arP', '__enZB', '_cxFO._AA , _ZZ , _sHz',
      'ds/__/dst', '__arID', 'NOT NULL', ''],
    ['obj__arDS', '_logVER__acTG_test_raDS_src', '_raOBJ__arP:_hieV', '', '__enZB', '_cxF._NA , _ZZ , _szz', 'ds/__/dst', '_arDS', 'NOT NULL', ''],
    ['cxN__arDS', '_logVER__acTG_test_raDS_src', 'cxN__DS:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _zzz', 'ds/__/dst', '_arDS', 'NOT NULL', ''],
    ['cxF__arDS', '_logVER__acTG_test_raDS_src', 'cxF__EXPR:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _zzz', 'ds/__/dst', '_arDS', "NOT NULL DEFAULT ''", ''],
    ['rule__arDS', '_logVER__acTG_test_raDS_src', 'rule__EXPR:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _zzz', 'ds/__/dst', '_arDS', 'NOT NULL', ''],
    ['te__arDS', '_logVER__acTG_test_raDS_src', 'te__EXPR:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _zzz', 'ds/__/dst', '_arDS', 'NOT NULL', ''],
    ['FK_logVER__acTG_test_raDS_src_test__arID', '_logVER__acTG_test_raDS_src', 'test__arID', '', '__enZB', '_cxNU._UA , _cxFU._UA , _zzz',
      'dst/dsx/_/dsn', 'FK_', '_logVER__acTG_test (_arID) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    // _logVER__acTG_test_raDS_srcRET
    ['src__arID', '_logVER__acTG_test_raDS_srcRET', '_logVER__acTG_test_raDS_src:_hieV', '_raOBJ__arP', '__enZB', '_cxFO._AA , _ZZ , _ssz',
      'ds/__/dst', '__arID', 'NOT NULL', ''],
    ['new__arDS', '_logVER__acTG_test_raDS_srcRET', '_hieV', 'new', '__enZB', '_AA , _ZZ , _szz', 'ds/__/dst', '_arDS', "NOT NULL DEFAULT ''", ''],
    ['log__arT', '_logVER__acTG_test_raDS_srcRET', '_logWDOG__arT:_hieV', '', '__enZB', '_cxF._XA , _ZZ , _szz', 'ds/__/dst', '__arT', 'NULL DEFAULT NULL', ''],
    ['log__enZB', '_logVER__acTG_test_raDS_srcRET', 'log__arT:_hieV', ' -- 0:_eNO_ERR / 1:_eDS_ERR / 2:_ePHP_ERR / 3:_eSQL_ERR / ...', '__enZB',
      '_cxF._XA , _ZZ , _szz','ds/__/dst', '__enZB', 'NOT NULL DEFAULT 0', ''],
    ['level__enZB', '_logVER__acTG_test_raDS_srcRET', '_hieV', 'level -- 0:default / 1:_stWarn / 2:_stDang / 3:_stSolv', '__enZB', '_AA , _ZZ , _szz',
      'ds/__/dst', '__enZB', 'NOT NULL DEFAULT 0', ''],
    ['FK_logVER__acTG_test_raDS_srcRET_src', '_logVER__acTG_test_raDS_srcRET', 'src__arID', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_logVER__acTG_test_raDS_src (_arID) ON DELETE CASCADE ON UPDATE CASCADE', ''],
    ['FK_logVER__acTG_test_raDS_srcRET_log', '_logVER__acTG_test_raDS_srcRET', 'log__arT', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_logWDOG__arT (_arT) ON DELETE SET NULL ON UPDATE CASCADE', ''],
    // _logWDOG__arT
    ['expl__svKQ', '_logWDOG__arT', '_hieV', 'explanation', '__enZB', '_AQ , _ZZ , _szz', 'ds/__/dst', '__svKQ', "NOT NULL DEFAULT ''", ''],
    ['_cnt__nuDB', '_logWDOG__arT', '_hieV', 'count -- version number', '__enZB', '_CA , _ZZ , _szz', '_/ds/__/dst', '__nuDB', 'NOT NULL', ''],
    // _logWDOG__acTG
    ['cn__arT', '_logVER__acTG_test_raDS_srcRET', '_cN:_hieV', '', '__enZB', '_cxF._AA , _ZZ , _szz', 'ds/__/dst', '__arT', 'NOT NULL', ''],
    ['PKM_logWDOG__acTG_cn', '_logWDOG__acTG', 'cn__arT', '', '__enZB', '_cxNU._UA , _ZZ , _zzz', 'dst/ds/_/dso:_cxF._AA', 'PKM_', '', ''],
    ['FK_logWDOG__acTG_cn', '_logWDOG__acTG', 'cn__arT', '', '__enZB', '_cxNU._UA , _ZZ , _zzz',
      'dst/ds/_/dso:_cxF._AA', 'FK_', '_logWDOG__arT (_arT) ON DELETE CASCADE ON UPDATE CASCADE', ''],

  ];

  $src__obj['_raOBJ__acPG_hie'] = [
    ['par__OBJ', 'chi__OBJ', 'multi__OBJ'],

    ['_raCore__arP', '_arP', ''],
    ['_raCore__arP', 'cre__dsDB', ''],
    ['_raCore__arP', 'upd__dsDB', ''],
    ['_raCore__arP', 'PK_arP', ''],

    ['_raCore__arPD_DS', 'cn__arP', ''],
    ['_raCore__arPD_DS', '_arDS', ''],
    ['_raCore__arPD_DS', 'PK_cn__arP', ''],
    ['_raCore__arPD_DS', 'UK_arDS', ''],
    ['_raCore__arPD_DS', 'FU_raCore__arPD_DS_cn', ''],

    ['_raTY__arP', 'cn__arP', ''],
    ['_raTY__arP', 'cxN__DS', ''],
    ['_raTY__arP', 'cxF__EXPR', ''],
    ['_raTY__arP', 'expl__bvKB', ''],
    ['_raTY__arP', 'rule__EXPR', ''],
    ['_raTY__arP', 'te__EXPR', ''],
    ['_raTY__arP', 'val__tyFLD', ''],
    ['_raTY__arP', 'val__bvPQ', ''],
    ['_raTY__arP', 'PK_cn__arP', ''],
    ['_raTY__arP', 'FU_raTY__arP_cn', ''],
    ['_raTY__arP', 'FK_raTY__arP_cxN', ''],
    ['_raTY__arP', 'FK_raTY__arP_cxF', ''],
    ['_raTY__arP', 'FK_raTY__arP_tyFLD', ''],
    ['_raTY__arP', 'FK_raTY__arP_rule', ''],
    ['_raTY__arP', 'FK_raTY__arP_te', ''],

    ['_raOBJ__arP', '_raTY__arP', ''],
    ['_raOBJ__arP', 'cn__tyOBJ', 'cn__TY'],
    ['_raOBJ__arP', 'ext__bvKB', ''],
    ['_raOBJ__arP', 'fcc__svQB', ''],
    ['_raOBJ__arP', 'UK_fcc', ''],
    ['_raOBJ__arP', 'FK_raOBJ__arP_TY', ''],

    ['_raOBJ__arPD_seg', 'cn__arP', ''],
    ['_raOBJ__arPD_seg', 'next__nuDB', ''],
    ['_raOBJ__arPD_seg', 'start__nuDB', ''],
    ['_raOBJ__arPD_seg', 'PK_cn__arP', ''],
    ['_raOBJ__arPD_seg', 'FU_raOBJ__arPD_seg_cn', ''],

    ['_raOBJ__acPG_hie', 'par__OBJ', ''],
    ['_raOBJ__acPG_hie', 'chi__OBJ', ''],
    ['_raOBJ__acPG_hie', 'multi__OBJ', ''],
    ['_raOBJ__acPG_hie', 'row__nuZB', ''],
    ['_raOBJ__acPG_hie', 'UKM_raOBJ__acPG_hie_par', 'chi__OBJ'],
    ['_raOBJ__acPG_hie', 'UKM_raOBJ__acPG_hie_par', 'multi__OBJ'],
    ['_raOBJ__acPG_hie', 'FK_raOBJ__acPG_hie_par', ''],
    ['_raOBJ__acPG_hie', 'FK_raOBJ__acPG_hie_chi', ''],
    ['_raOBJ__acPG_hie', 'FK_raOBJ__acPG_hie_multi', ''],

    ['_raLOC__arP', '_raTY__arP', ''],
    ['_raLOC__arP', 'cn__tyLOC', 'cn__TY'],
    ['_raLOC__arP', 'FK_raLOC__arP_TY', ''],

    ['_raPER__arP', '_raTY__arP', ''],
    ['_raPER__arP', 'cn__tyPIJ', 'cn__TY'],
    ['_raPER__arP', 'ym__nuDB', ''],
    ['_raPER__arP', 'FK_raPER__arP_TY', ''],

    ['_raPER__acPG_hie', 'par__DS', ''],
    ['_raPER__acPG_hie', 'ym__nuDB', ''],
    ['_raPER__acPG_hie', 'chi__DS', ''],
    ['_raPER__acPG_hie', 'chi__TY', ''],
    ['_raPER__acPG_hie', 'chi__raST', ''],
    ['_raPER__acPG_hie', 'PKM_raPER__acPG_hie_par', 'ym__nuDB'],
    ['_raPER__acPG_hie', 'FU_raPER__acPG_hie_par', ''],
    ['_raPER__acPG_hie', 'FK_raPER__acPG_hie_chi', ''],
    ['_raPER__acPG_hie', 'FK_raPER__acPG_hie_TY', ''],
    ['_raPER__acPG_hie', 'FK_raPER__acPG_hie_ST', ''],

    ['_raCON__arP', '_raTY__arP', ''],
    ['_raCON__arP', 'cn__tyCON', 'cn__TY'],
    ['_raCON__arP', 'FK_raCON__arP_TY', ''],

    ['_raRES__arP', '_raTY__arP', ''],
    ['_raRES__arP', 'cn__tyRES', 'cn__TY'],
    ['_raRES__arP', 'cn__blGB', ''],
    ['_raRES__arP', 'FK_raRES__arP_TY', ''],

    ['_raRES__acPG_chat', '_arID', ''],
    ['_raRES__acPG_chat', 'cn__RES', ''],
    ['_raRES__acPG_chat', 'fcc__EXPR', ''],
    ['_raRES__acPG_chat', 'reply__PER', ''],
    ['_raRES__acPG_chat', 'reply__tyCHAT', ''],
    ['_raRES__acPG_chat', 'sum__svKB', ''],
    ['_raRES__acPG_chat', 'ref__EXPR', ''],
    ['_raRES__acPG_chat', 'cn__stCHAT', ''],
    ['_raRES__acPG_chat', 'cre__dsDB', ''],
    ['_raRES__acPG_chat', 'PK_arID', ''],
    ['_raRES__acPG_chat', 'UKM_raRES__acPG_chat_cn', 'fcc__EXPR'],
//    ['_raRES__acPG_chat', 'FK_raRES__acPG_chat_RES', ''], - istead of FK_raRES__acPG_chat_RES is used FU_raRES__acPG_chat_RES
//  p002a-0a.t1 _chatTODO - Using FK_ type of key instead of FU_ when field already used in unical key even as 1-st field in multifield key
//  _chatIDEA - We need validation of using FK_ type of key in $pp = 'p002a-0d';  $pc = "Evaluare _raOBJ__acPG_hie ...
    ['_raRES__acPG_chat', 'FU_raRES__acPG_chat_RES', ''],
    ['_raRES__acPG_chat', 'FK_raRES__acPG_chat_fcc', ''],
    ['_raRES__acPG_chat', 'FK_raRES__acPG_chat_ref', ''],
    ['_raRES__acPG_chat', 'FK_raRES__acPG_chat_PER', ''],
    ['_raRES__acPG_chat', 'FK_raRES__acPG_chat_tyCHAT', ''],

    ['_raEXPR__arP', 'cn__arP', ''],
    ['_raEXPR__arP', '_cnt__nuZB', ''],
    ['_raEXPR__arP', 'cn__tySEP', ''],
    ['_raEXPR__arP', 'PK_cn__arP', ''],
    ['_raEXPR__arP', 'FU_raEXPR__arP_cn', ''],
    ['_raEXPR__arP', 'FK_raEXPR__arP_tySEP', ''],

    ['_raEXPR__acPG', 'par__arP', ''],
    ['_raEXPR__acPG', 'row__nuZB', ''],
    ['_raEXPR__acPG', 'chi__arP', ''],
    ['_raEXPR__acPG', 'PKM_raEXPR__acPG_par', 'row__nuZB'],
    ['_raEXPR__acPG', 'FU_raEXPR__acPG_par', ''],
    ['_raEXPR__acPG', 'FK_raEXPR__acPG_chi', ''],

    ['_logVER__arT', '_arT', ''],
    ['_logVER__arT', 'ref__svPQ', ''],
    ['_logVER__arT', 'major__nuDB', ''],
    ['_logVER__arT', 'minor__nuDB', ''],
    ['_logVER__arT', 'build__nuDB', ''],
    ['_logVER__arT', 'expl__svKB', ''],
    ['_logVER__arT', 'cre__dsDB', ''],
    ['_logVER__arT', 'PK_arT', ''],
    ['_logVER__arT', 'UKM_logVER__arT_ref', 'major__nuDB'],
    ['_logVER__arT', 'UKM_logVER__arT_ref', 'minor__nuDB'],

    ['_logVER__acTG_build', 'cn__VER', ''],
    ['_logVER__acTG_build', 'build__nuDB', ''],
    ['_logVER__acTG_build', 'cre__dsDB', ''],
    ['_logVER__acTG_build', 'PKM_logVER__acTG_build_cn', 'build__nuDB'],
    ['_logVER__acTG_build', 'FU_logVER__acTG_build_cn', ''],

    ['_logVER__acTG_test', '_arID', ''],
    ['_logVER__acTG_test', 'cn__VER', ''],
    ['_logVER__acTG_test', 'cn__tyTest', ''],
    ['_logVER__acTG_test', 'seed__nuDB', ''],
    ['_logVER__acTG_test', 'PK_arID', ''],
    ['_logVER__acTG_test', 'FK_logVER__acTG_test_VER', ''],

    ['_logVER__acTG_test_raDS_src', '_arID', ''],
    ['_logVER__acTG_test_raDS_src', 'test__arID', ''],
    ['_logVER__acTG_test_raDS_src', 'obj__arDS', ''],
    ['_logVER__acTG_test_raDS_src', 'cxN__arDS', ''],
    ['_logVER__acTG_test_raDS_src', 'cxF__arDS', ''],
    ['_logVER__acTG_test_raDS_src', 'expl__bvKB', ''],
    ['_logVER__acTG_test_raDS_src', 'rule__arDS', ''],
    ['_logVER__acTG_test_raDS_src', 'te__arDS', ''],
    ['_logVER__acTG_test_raDS_src', 'val__bvPQ', ''],
    ['_logVER__acTG_test_raDS_src', 'PK_arID', ''],
    ['_logVER__acTG_test_raDS_src', 'FK_logVER__acTG_test_raDS_src_test__arID', ''],

    ['_logVER__acTG_test_raDS_srcRET', '_arID', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'src__arID', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'new__arDS', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'rule__arDS', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'te__arDS', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'log__arT', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'log__enZB', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'level__enZB', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'PK_arID', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'FK_logVER__acTG_test_raDS_srcRET_src', ''],
    ['_logVER__acTG_test_raDS_srcRET', 'FK_logVER__acTG_test_raDS_srcRET_log', ''],

    ['_logWDOG__arT', '_arT', ''],
    ['_logWDOG__arT', 'ref__svPQ', ''],
    ['_logWDOG__arT', 'fcc__svQB', ''],
    ['_logWDOG__arT', 'expl__svKB', ''],
    ['_logWDOG__arT', '_cnt__nuDB', ''],
    ['_logWDOG__arT', 'cre__dsDB', ''],
    ['_logWDOG__arT', 'PK_arT', ''],

    ['_logWDOG__acTG', 'cn__arT', ''],
    ['_logWDOG__acTG', '_cnt__nuDB', ''],
    ['_logWDOG__acTG', 'expl__svKQ', ''],
    ['_logWDOG__acTG', 'PKM_logWDOG__acTG_cn', '_cnt__nuDB'],
    ['_logWDOG__acTG', 'FK_logWDOG__acTG_cn', ''],

  ];
  $src__obj['_raOBJ__arPD_seg'] = [
    ['cn__arP'],
    ['_raCore__arP'], ['_raDOC__arP'], ['_raTY__arP'], ['_raOBJ__arP'], ['_raLOC__arP'], ['_raPER__arP'], ['_raCON__arP'], ['_raRES__arP'],
    ['_raEXPR__arP'], ['_raYBUG__arP'], ['_logVER__arT'], ['_logWDOG__arT'], 
  ];
  $src['_raDOC__arP'] = [
      ['cn__arP', 'expl__bvKS', '__tyDOC'],
      ['_d0', 'Content : this document', '__dList'],
      ['_d1', 'Destination', '__dList'],
      ['_d2', 'Naming', '__dList'],
      ['_d3', 'Glossary', '__dList'],
      ['_d4', 'Manifest', '__dPost'],
      ['_d5', 'preDescription', '__dList'],
      ['_d6', 'Description', '__dList'],
      ['_d7', 'Versions', '__dPost'],
      ['_d8', 'Specification', '__dPost'],
      ['_d9', 'Notes', '__dPost'],
      ['_dA', 'ReDeBuger', '__dPost'],
  ];
  //*
  $src['_raDOC__acPG__dList'] = [
      ['__DOC', 'expl__svKB',
        ['__DOC', 'expl__svKB',
          ['expl__svKB',
            ['expl__svKB']]]],
      ['_d10', 'Destination : is : Relate Assemblies(RA)', []],
      ['_d10', 'Destination : is : Relate Assemblies(RA)', []],
      ['_d11', ' : do : Formal System Definition)', []],
      ['_d12', ' : by : Flexible Structuring of Ontologies', []],
      ['_d13', ' : on : Fast and Strong Integrety', []],
      ['_d1Z', '', []],
      ['_d20', 'Naming : (convention : constraints : order rules)', []],
      ['_d21', '<object designation template>(ODT) parts : _/fcc/_/ds/__/dst[__/dst/]/[_/dso/] : ', [
        ['_d211', '/_/ : <functor designation prefix or ODT part separator> : exact (1) <under score> symbol of ODT', []],
        ['_d212', '/__/ : <object type designation prefix> : <exact (2) <under score> symbols : ODT must have at least one type of object.', []],
        ['_d213', '/fcc/ : <Facet Class Code> : consist of 2 parts : /ns/FC/ : ', [
          ['/ns/ : name space : ', [
            'o : objects',
            'd : documents',
            'o : objects',
            '...',
          ]],
          ['(FC) : <Facet Code> : consist of 4 parts : /fccM/fccA/fccC/fccO/ : ', [
            '/fccM/ : <fcc of Modules -- index value> : [0-9A-Z] count(10 + 26) = 36',
            '/fccA/ : <fcc of Aggregate -- index value> [0-9A-Z]',
            '/fccC/ : <fcc of Component -- index value> [0-9A-Z]',
            '/fccO/ : <fcc of Object -- index value> : [a-z] : (<min number> : <a> : <0>) : (<max number> : <z> : <25>) : count() = 26',
          ]],
        ]],
        ['_d214', '/ds/ : /dsx/dsn/ : ', [
          ['/dsx/ : <DS of conteXt> : transformed to <Lower Case> : for (ODT) is.designation of module', []],
          ['/dsn/ : <DS of conteNt> : transformed to <Uper Case> : for (ODT) is.designation of aggregate', []],
        ]],
        ['_d215', '/dst/ : <DS of Type -- of object> : /dstCS/dstKM/ : ', [
          ['/dstCS/ : <DST Class + Subclass -- interpritation> : ', [
            '/nu/ : <Number + Unsigned>',
            '/vc/ : <Var + Char>',
            '...',
          ]],
          ['/dstKM/ : <DST> + <Key -- of token> + <Multiplicator -- interpritation> : ', [
            '/ZB/ : <Zero + Byte> : 2 ^ Zero : 1 : tinyint',
            '/SB/ : <Singlet + Byte> : 2 ^ Singlet = 2 : smallint ',
            '...',
            '/KB/ : <Kilo + Byte> : (vcKB : 2 ^ 10 * 1 = 1024 : varchar(1024)) / (vbKD : 2 ^ 10 * 2 = 2048  : varbinary(2048)) / ... ',
            '...',
          ]],
        ]],
        ['_d216', '/dso/ : <DS Option -- of object> : ', [
          ['<_o000a_raOBJ__acPG_hie> : _/o031a/_/ra/OBJ/__/ac/PG/_/hie/ : _/fcc/_/dsx/dsn/__/dstCS/dstKM/_/dso/ : ', [
            '/o031a/ : /fcc/ : <o : object -- name space> + <0 : 1-st module> + <3 : 4-th agg.> + <1 : 2-nd comp.> + <a - 1-st object>',
            '/ra/ : /dsx/ : module DS : Relate Assmblies',
            '/OBJ/ : /dsn/ : agg. destination DS : OBJECTS',
            '/ac/ : /dstCS/ : (<a><r> : <agg.><register> : <class><subclass>) / (<ac> : <a><c> : <agg.><component>) : ...',
            '/PG/ : /dstKM/ : (<acPG> : <P : Primary><G : Grid>) / (<arPD> : <P : Primary><D : Detalisation>) / ...',
            '/hie/ : /dso/ : <HIERARCHY>',
            '...',
          ]],
        ]],
      ]],
      ['_d22', '(fcc : order : rules) : ', [
        ['_d221', 'r1 : Each fcc of each object is in coordonance with it position in _raOBJ__DS table', []],
        ['_d222', 'r2 : Each fcc of each subobject is in coordonance with <Causal Relationships Criterion>(CRC) : ', [
          ['So _r1 can violate _r2 but for each such case the constraint name designation began with perfix <R>(Reverse)', []],
          ['and is used to separate modification in thouse constraints conturs.', []],
        ]],
        ['_d223', 'r3 : (r1/r2) : At once only one type of objects can be modified : with constraint perfixed by R or without it :', [
          ['So if object has fields with both types of constraint you can\'t modify both simultaneously.', []],
          ['Rules r2 and r3 is provided by triggers.', []],
        ]],
      ]],
      ['_d23', '(Designation Short : rules) : (DP:_r:)', [
        ['_d231', 'DS_r1 : NO DUPS : NO Duplicates for Primary Purpose Designation : ', [
          ['Each DS of object name is unical in all contexts.', []],
          ['It is shortest unical name of object.', []],
        ]],
        ['_d232', 'DS_r2 : NO FLFL : NO Free Letters Flying or Lying :', [
          ['Each DS is generated from : (cxN, cxF, expl, __tyOBJ) packed in (rule) using (dsTE) :', [
            ' : cxN : object ConteXt Near',
            ' : cxF : object ConteXt Far : context expression',
            ' : expl : explanation expression of object destination and aspects (English only)',
            ' : __tyOBJ : type of object',
            ' : rule : packet of : <(dsx),(dsn),(dsABR)> : (DS conteXt),(DS conteNt),(DS abris -- capitalisation subrules)',
            ' : dsTE : DS TEmplate : <__(dst) : types DS> / </ds/__/dst/ - variables or field DS> / ...',
          ]],
        ]],
        ['_d233', 'DS_r3 : NO NO : Each DS of each hierarchy level can not be constructed without its context and/or without type :', []],
        ['_d234', 'DS_r4 : NO TRANS : ', [
          ['NO Translator exists for constructing of DP but will be 1-st and most important task for feuture partners :', [
            ' : Strict Rules format and interpriation was made in ra3.0 verssion. (see below: _d6:_ra3.0)',
            ' : Use your mind to translate (cxN, cxF, expl, __tyOBJ, rule, dsTE) to its DP.',
          ]],
        ]],
      ]],
      ['_d24', 'There is many <Desegnation>DS functor types for any objects: DS(_dp,_dc,_da,_de,_do,_dd)', [
        ['_d241', 'ds : Desegnation Primary : unical global', []],
        ['_d242', 'da : Desegnation Alternative : unical global', []],
        ['_d243', 'de : Desegnation Expression -- of contexts : unical global : combinations of many DS in groups and/or with operators', []],
        ['_d244', 'do : Desegnation Objects : full : unical global', []],
        ['_d245', 'dd', 'Desegnation Documents : unical global', []],
      ]],
  ];

  $src__ar['_raLOC__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    ['#NAM', '_OM', '', 'North America', '_AS:_ZA , _AD , _UUU', '#/ds', '_locTerra', '__enZB'],
    ['#SAM', '_OM', '', 'South America', '_AS:_ZA , _AD , _UUU', '#/ds', '_locTerra', '__enZB'],
    ['#ASI', '_OM', '', 'Asia', '_AT , _ZZ , _UUU', '#/ds', '_locTerra', '__enZB'],
    ['#AFR', '_OM', '', 'Africa', '_AT , _ZZ , _UUU', '#/ds', '_locTerra', '__enZB'],
    ['#OCE', '_OM', '', 'Oceania(Australia)', '_AT , _ZZ , _UUU', '#/ds', '_locTerra', '__enZB'],
    ['#EUR', '_OM', '', 'Europe', '_AT , _ZZ , _UUU', '#/ds', '_locTerra', '__enZB'],
    ['#US', '#NAM', '', 'Unated States', '_WR , _ZZ , _UUU', '#/ds', '_locTara', '__enZB'],
    ['#MD', '#EUR', '', 'Moldova', '_CS:_ZS , _CS , _UUU', '#/ds', '_locTara', '__enZB'],
    ['#UA', '#EUR', '', 'Ukraine', '_VS , _VS , _UUU', '#/ds', '_locTara', '__enZB'],
    ['#CRI', '#MD', '#MD', 'Criuleni', '_AT , _ZZ , _UUU', '#/ds', '_locCity', '__enZB'],
    ['#CHI', '#MD', '#MD', 'Chisinau', '_AT , _ZZ , _UUU', '#/ds', '_locCapi', '__enZB'],
    ['#SVL', '#UA', '#UA', 'Sevastopol', '_CD:_CL , _ZZ , _UUU', '#/ds', '_locCity', '__enZB'],
    ['#chiFLOR', '#CHI', '', 'Florilor', '_cxN._AA , _AQ , _sUU', '#/ds', '_locStr', '__enZB'],
    ['#chiACAD', '#CHI', '', 'Academiei', '_cxN._AA , _AQ , _sUU', '#/ds', '_locStr', '__enZB'],
    ['#chiTVLAD', '#CHI', '', 'Tudor Vladimirescu', '_cxN._AA , _AS:_ZA:_AQ , _sUU', '#/ds', '_locStr', '__enZB'],
    ['#chiFLOR-34_1', '#chiFLOR', '#MD + #CHI', '34_1', '_cxNU._UA , _UA , _zzz', 'dsx/-/dsn', '_locHouse', '__enZB'],
    ['#chiFLOR-34_1-11', '#chiFLOR-34_1', '#MD + #CHI', '11', '_cxNU._UA , _UA , _zzz', 'dsx/-/dsn', '_locApp', '__enZB'],
    ['#criGAGA', '#CRI', '', 'Gagarina', '_cxN._AA , _AQ , _sUU', '#/ds', '_locStr', '__enZB'],
    ['#criGAGA-15', '#criGAGA', '', '15', '_cxNU._UA , _UA , _zzz', 'dsx/-/dsn', '_locHouse', '__enZB'],
    ['#criMS', '#CRI', '#MD', 'Midle School', '_cxN._AA , _WR , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#svlIMI', '#SVL', '#UA', 'Instrument Making institute', '_cxN._AA , _WR , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiSIGF', '#CHI', '', 'Signal factory', '_cxN._AA , _AT:_ZA:_AS , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiQUANT', '#CHI', '', 'Quantum research institute', '_cxN._AA , _AP , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiCAEB', '#CHI', '', 'Computer-Aided Engineering Bureau', '_cxN._AA , _WR , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiVALE', '#CHI', '', 'Valeology Coop', '_cxN._AA , _AQ , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiAFN', '#CHI', '', 'Asotia Fara Nume', '_cxN._AA , _WR , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiP&P', '#CHI', '', 'Papa & Partners', '_cxN._AA , _AS:_ZA , _sUU', '#/ds/&/dso:_AS', '_locInst', '__enZB'],
    ['#chiTRIA', '#CHI', '', 'Triada', '_cxN._AA , _AQ , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiIMCO', '#CHI', '', 'Ion Mardarovici Company', '_cxN._AA , _AS:_ZA:_AS:_ZA:_AD , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiAS', '#CHI', '', 'Arti Studio', '_cxN._AA , _WR , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiAMTAP', '#CHI', '', 'Academie Musicii Teatru Arte Plastice', '_cxN._AA , _WR , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiNBMG', '#CHI', '', 'NBM Group', '_cxN._AA , _AA:_AS , _sUU', '#/ds', '_locInst', '__enZB'],
    ['#chiDP', '#CHI', '@dP', 'Deeplace', '_cxN._AA , _cxF._AA , _sUU', '#/ds', '_locInst', '__enZB'],
    
  ];

  $src__ar['_raPER__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD', 'ym__nuDB'],
    ['@glincavit', '_OM', '', 'Glinca Vitalie', '_AA , _AT , _sss', '@/ds', '_pijPhis', '__enZB', 196010],
    ['@gV', '@glincavit', '', '', '_cxN._LS:_ZS , _cxN._LS , _sUU', '@/ds', '_pijPhis', '__enZB', 196010],
    ['@mA', '_OM', '', 'Moscvin Andrei', '_AS:_ZA , _AS , _sUU', '@/ds', '_pijPhis', '__enZB', 0],
    ['@pI', '_OM', '', 'Prilepov Igor', '_AS:_ZA , _AS , _sUU', '@/ds', '_pijPhis', '__enZB', 0],
    ['@sI', '_OM', '', 'Shapovalov Igor', '_AS:_ZA , _AS , _sUU', '@/ds', '_pijPhis', '__enZB', 0],
    ['@ms', '_OM', '', 'Microsoft', '_CS:_ZD , _CS , _sss', '@/ds', '_pijJur', '__enZB', 197504],
    ['@cP', '@ms', '', 'Copilot', '_CS , _CS , _sUU', '@/ds', '_pijReg', '__enZB', 202108],
    ['@oA', '_OM', '', 'OpenAI', '_VS:_ZS , _VS , _sUU', '@/ds', '_pijJur', '__enZB', 201512],
    ['@cG', '@oA', '', 'ChatGPT', '_CS:_ZD , _CS , _sUU', '@/ds', '_pijReg', '__enZB', 202211],
    ['@cgDo', '@cG', '', 'dots', '_cxN._AA , _AD , _sHz', '@/ds', '_pijReg', '__enZB', 202211],
    ['@gL', '_OM', '', 'google', '_CS , _CL , _sUU', '@/ds', '_pijJur', '__enZB', 199809],
    ['@gG', '@gL', '', 'gemeni', '_cxN._XA , _AS , _sUU', '@/ds', '_pijReg', '__enZB', 202312],
    ['@dP', '_OM', '', 'deeplace', '_CS , _CS , _sUU', '@/ds', '_pijJur', '__enZB', 200011],
    ['@gH', '_OM', '', 'github', '_CS:_ZS , _CS , _sUU', '@/ds', '_pijJur', '__enZB', 200802],
    ['@yH', '_OM', '', 'yahoo', '_CS , _CS , _sUU', '@/ds', '_pijJur', '__enZB', 200802],
    
  ];

  $src__ac['_raPER__acPG_hie'] = [
    ['par__DS', 'ym__nuDB', 'chi__DS', 'chi__TY', 'chi__raST'],
    ['@gV', 197808, '#criGAGA-15', '_perSon', '_stResid'],
    ['@gV', 202110, '#chiTVLAD', '_perHusb', '_stLeave'],
    ['@gV', 202310, '#chiACAD', '_perHusb', '_stLeave'],
    ['@gV', 202510, '#chiFLOR-34_1-11', '_perHusb', '_stActive'],
    ['@gV', 196709, '#criMS', '_perMStud', '_stSucc'],
    ['@gV', 197809, '#svlIMI', '_perHStud', '_stSucc'],
    ['@gV', 198309, '#chiSIGF', '_perJIng', '_stLeave'],
    ['@gV', 198609, '#chiQUANT', '_perSIng', '_stLeave'],
    ['@gV', 198710, '#chiCAEB', '_perLIng', '_stLeave'],
    ['@gV', 198801, '#chiVALE', '_perLIng', '_stLeave'],
    ['@gV', 199107, '#chiAFN', '_perLIng', '_stLeave'],
    ['@gV', 199311, '#chiP&P', '_perCTO', '_stLeave'],
    ['@gV', 199904, '#chiTRIA', '_perSIng', '_stLeave'],
    ['@gV', 200005, '#chiIMCO', '_perLIng', '_stLeave'],
    ['@gV', 200212, '#chiAS', '_perCTO', '_stLeave'],
    ['@gV', 201309, '#chiAMTAP', '_perMTeach', '_stLeave'],
    ['@gV', 201710, '#chiNBMG', '_perSIng', '_stLeave'],
    ['@gV', 202111, '#chiDP', '_perBEnd', '_stActive'],
    ['@pI', 198210, '#CHI', '_perLIng', '_stLeave'],
    ['@pI', 200010, '#US', '', '_stActive'],
    
  ];

  $src__ar['_raCON__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    ['069053162', '@gV', '', '(+373) 69053162', '_ZZ , _ZA:_AA , _zzz', '0/dsn', '_cpGSM', '__enZB'],
    ['glincavit@gmail.com', '@gV', 'gmail.com', '@glincavit', '_AA , _cxFU._UA , _szz', 'dsx/@/dsn', '_cpMail', '__enZB'],
    ['vitalie.glinca@deeplace.md', '@gV', 'deeplace.md', '@glincavit', '_exMM._AA , _exM._AA , _ssz', 'dsn/./dsx/@/dso:_cxFU._UA', '_ctMail', '__enZB'],
    
  ];
  
  $src__ar['_raRES__arP'] = [
    [RA_cn__DS, 'cxN__DS', 'cxF__EXPR', 'expl__bvKB', 'rule__EXPR', 'te__EXPR', 'cn__TY', 'val__tyFLD'],
    ['gmail.com', '@gL', '_siteCom', 'mail server', '_cxN._AS , _AA , _sss', 'ds/./dso:_cxF._NA', '_resSITE', '__enZB'],
    ['youtube.com', '@gL', '_siteCom', 'youtube server', '_AA , _cxF._NA , _sss', 'dsx/./dsn', '_resSITE', '__enZB'],
    ['google.com', '@gL', '_siteCom', 'google server', '_cxNM._AA , _cxF._NA , _sss', 'dsx/./dsn', '_resSITE', '__enZB'],
    ['drive.google.com', 'google.com', '_siteCom', 'drive google server', '_AA , _cxNU._UA , _sss', 'dsx/./dsn', '_resSITE', '__enZB'],
    ['yahoo.com', '@yH', '_siteCom', 'yahoo server', '_cxNM._AA , _cxF._NA , _sss', 'dsx/./dsn', '_resSITE', '__enZB'],
    ['deeplace.md', '@dP', '_siteMD', 'mail server', '_cxNM._AA , _cxF._NA , _sss', 'dsx/./dsn', '_resSITE', '__enZB'],
    ['webdev3', '@dP', '', 'WEB development 3 -- my work platform (WP)', '_AA:_AT:_ZA , _AA , _sss', 'ds', '_resHOST', '__enZB'],
    ['ASUS-960', '@gV', '', 'Asus 960 -- laptop -- my home platform (HP)', '_AA , _AA , _UUU', 'dsx/-/dsn', '_resHOST', '__enZB'],
    ['Core-i3', '@gV', '', 'Core i3 -- desktop -- my graphic server (GS)', '_AA , _AA , _zzz', 'dsx/-/dsn', '_resHOST', '__enZB'],
    ['Fujitsu-i7', '@gV', '', 'Fujitsu i7 -- laptop -- my graphic work station (GWS)', '_AA , _AA , _zzz', 'dsx/-/dsn', '_resHOST', '__enZB'],
    ['glincavit-gV', '@gV', '@glincavit', '', '_cxF._AA , _cxN._AA , _zzz', 'dsx/-/dsn', '_resREPO', '__enZB'],
    ['raFTI.v6', 'glincavit-gV', '_RA', 'Full Text Index : v6', '_cxF._AA , _WR , _sUz', 'ds/./dso:_exV._AA', '_resPROJ', '__evQB'],
    ['raDT', 'glincavit-gV', '_RA', 'defence tech', '_cxF._AA , _WR , _sUz', 'ds', '_resPROJ', '__evQB'],
    ['v5_4', 'raFTI.v6', '', 'previous vresion : v5_4', '_exVU._UA , _ZZ , _zzz', 'ds', '_resPATH', '__evQB'],
    ['v6', 'raFTI.v6', '', 'current vresion', '_cxNV._UA , _ZZ , _zzz', 'ds', '_resPATH', '__evQB'],
    ['_RA_v0_1_Review', '_raRES__arP', '_RA', 'v0_1_Review', '_cxF._AA , _UA , _zzs', '_/dsx/_/dsn', '_resFILE', '__enZB'],
    ['_raDS_v0_1_Review', '_raRES__arP', '_raDS', 'v0_1_Review', '_cxF._AA , _UA , _zzs', '_/dsx/_/dsn', '_resFILE', '__enZB'],
    ['_raDS_d1_Description', '_raRES__arP', '_raDS', 'd1_Description', '_cxF._AA , _UA , _zzs', '_/dsx/_/dsn', '_resFILE', '__enZB'],
    ['_raDS_v1_3_Review', '_raRES__arP', '_raDS', 'v1_3_Review', '_cxF._AA , _UA , _zzs', '_/dsx/_/dsn', '_resFILE', '__enZB'],
    ['_RA_v1_3_Review', '_raRES__arP', '_RA', 'v1_3_Review', '_cxF._AA , _UA , _zzs', '_/dsx/_/dsn', '_resFILE', '__enZB'],
    ['_raDS_v1_4_Review', '_raRES__arP', '_raDS', 'v1_4_Review', '_cxF._AA , _UA , _zzs', '_/dsx/_/dsn', '_resFILE', '__enZB'],
    ['_RA_v1_4_Review', '_raRES__arP', '_RA', 'v1_4_Review', '_cxF._AA , _UA , _zzs', '_/dsx/_/dsn', '_resFILE', '__enZB'],
    
  ];
  
  for ($i = 0; $i < RA_col_max; $i++) {
    $cn__DS = "c$i";
    $src__ar['_raRES__arP'][] = [$cn__DS, '_resLABEL', '', $cn__DS, '_AA , _ZZ , _zzz', 'ds', '_resLABEL', '__enZB'];
  }
  $RA[RA_cn__DS] =  [];
  _raCore_loadTables ($src__ar, array_merge($src__ac, _raRES_iniChat()), $src__obj);

  if (!$RA[RA_sql_stop]) {
    //du($_OM_ver, $_OM_ref, $pp);
    duv($_OM_ver, $_OM_ref, $pp);
  }
  $RA[RA_sql_stop] = 0;
}

function _raCore_loadTables(array $src__ar, array $src__ac, array $src__obj) { $pp = 'p002a-1a';
  global $RA;
$pp = 'p002a-0b'; $pc = "Collect duplicates (\$errd) and undefineds (\$errn)";
  $_RA_CN__DS = $errn = $errd = $err = [];
  $_xxCore__arX = '_raCore__arP';
  $_xxCore__arXD = '_raCore__arPD_DS';
  $_xxName__arX = 'cn__arP';
  foreach ($src__ar as $src_tab => $src_arr) {
    $fields = array_merge($src_arr[0], ['src_tab', 'src_arr_i']);
    foreach ($src_arr as $src_arr_i => $src_arr_val) {
      if ($src_arr_i) {
        $RA_cn__DS = $src_arr_val[RA_raTY__DS_cn__DS];
        $RA_cxN__DS = $src_arr_val[RA_raTY__DS_cxN__DS];
        $src_arr_val = array_merge($src_arr_val, [$src_tab, $src_arr_i - 1]);
        if (isset($RA[RA_cn__DS][$RA_cn__DS])) {

          $ep = "$pp-e1";
          if (!$errd) {
            $errd[] = "$ep Errors [cn__DS => cxN__DS] already defined!";
          }
          $errd[] = "$src_tab [$RA_cn__DS => $RA_cxN__DS] - cn__DS($RA_cn__DS)";
        } elseif (($src_arr_i != 1 || $src_tab !== '_raTY__arP') && !isset($RA[RA_cn__DS][$RA_cxN__DS])) {

          $ep = "$pp-e2";
          if (!$errn) {
            $errn[] = "$ep Errors [cn__DS => cxN__DS] not found!";
          }
          $errn[] = "$src_tab [$RA_cn__DS => $RA_cxN__DS] - cxN__DS($RA_cxN__DS)";
        } else {
          $_RA_CN__DS[$RA_cn__DS] = $RA[RA_cn__DS][$RA_cn__DS] = array_combine($fields, $src_arr_val);
          //du($fields, $src_arr_val);
          if ($_RA_CN__DS[$RA_cn__DS]['cxF__EXPR'] === 'a0_Core' && in_array(($_RA_CN__DS[$RA_cn__DS]['cn__TY'] ?? ''), ['__arS', '__arSD'], true)) {
            if ($_RA_CN__DS[$RA_cn__DS]['cn__TY'] === '__arS') $_xxCore__arX = $RA_cn__DS;
            else $_xxCore__arXD = $RA_cn__DS;
            $_xxName__arX = 'cn__arS';
          }
        }
      }
    }
  }
$pp = 'p002a-0c'; $pc = "Evaluate val__tyFLD and cn__TY";
  $_PQ_size = explode(RA_sepVALUE, $RA[RA_cn__DS]['_PQ']['expl__bvKB'])[1];
  $RA_sepVAL_len = strlen(RA_sepVALUE);
  foreach ($_RA_CN__DS as $cn__DS => $ra_arr) {
    // echo " $cn__DS";
    $val__tyFLD = $ra_arr['val__tyFLD'];
    $__tyFLD__cxN = $RA[RA_cn__DS][$val__tyFLD]['cxN__DS'];
    //de("1-1-1", $cn__DS, $val__tyFLD, $__tyFLD__cxN, $RA[RA_cn__DS][$__tyFLD__cxN]['cxF__EXPR']);
    if (strpos($RA[RA_cn__DS][$__tyFLD__cxN]['cxF__EXPR'], '__tyFIE') !== false) { // is it type the enamed value ?
      if ($__tyFLD__cxN === '_fiEN') {
        $cxN__DS = $RA[RA_cn__DS][$cn__DS]['cxN__DS'];
        if (!isset($RA[RA_en_val][$cxN__DS])) {
          $RA[RA_en_val][$cxN__DS] = [];
        }
        $val__bvPQ = count($RA[RA_en_val][$cxN__DS]);
        $RA[RA_en_val][$cxN__DS][] = $cn__DS;
      } else {
        $val__bvPQ = substr($ra_arr['expl__bvKB'], strpos($ra_arr['expl__bvKB'], RA_sepVALUE) + $RA_sepVAL_len);
        if (strlen($val__bvPQ) > $_PQ_size) {

          $ep = "$pp-e3";
          $err[] = "$ep val__bvPQ($val__bvPQ) expl__bvKB part of cn__DS($cn__DS) is greater: $_PQ_size";
        } elseif ($__tyFLD__cxN === '_fiES') {
          $val__bvPQ_arr = explode(RA_sepLIST, $val__bvPQ);
          foreach ($val__bvPQ_arr as $val__bvPQ_el) {
            $val__bvPQ_el_arr = explode(RA_sepBACK, $val__bvPQ_el);
            if (($cnt = count($val__bvPQ_el_arr)) != 2) {

              $ep = "$pp-e4";
              $err[] = "$ep Bad val__tyFLD($val__tyFLD) leike _fiES type for cn__DS($cn__DS) with val__bvPQ($val__bvPQ) but it has count pairs($cnt) != 2";
            } elseif (!isset($RA[RA_cn__DS][$val__bvPQ_el_arr[1]])) {

              $ep = "$pp-e5";
              $err[] = "$ep Bad val__tyFLD($val__tyFLD) leike _fiES type for cn__DS($cn__DS) with val__bvPQ($val__bvPQ) not registered: " . $val__bvPQ_el_arr[1];
            } else {
              $ra_arr['val__bvPQ'] = $val__bvPQ_el_arr[1]; // set name of variable
              $ra_arr[$val__bvPQ_el_arr[1]] = $val__bvPQ_el_arr[0]; // set it value
            }
          }
        }
      }
      $ra_arr['val__bvPQ'] = $val__bvPQ;
    } else {
      $ra_arr['val__bvPQ'] = 0;
    }
    if (1 == 1
        && isset($RA[RA_cn__DS][$cn__DS]['cn__TY'])
        && ($cn__TY = $RA[RA_cn__DS][$cn__DS]['cn__TY']) !== ''
        && !isset($RA[RA_cn__DS][$RA[RA_cn__DS][$cn__DS]['cn__TY']])
    ) {

      $ep = "$pp-e6";
      $err[] = "$ep Bad cn__TY($cn__TY) not defined! for cn__DS($cn__DS) in src_tab: " . $ra_arr['src_tab'];
    }
    $ra_arr['main__bvPQ'] = explode(RA_sepREM, $ra_arr['expl__bvKB'])[0];
    $_RA_CN__DS[$cn__DS] = $RA[RA_cn__DS][$cn__DS] = $ra_arr;
  }

$pp = 'p002a-0d';  $pc = "Evaluare _raOBJ__acPG_hie for SQL create objects and insert value to \$_raOBJ__acPG_hie[]";
  $_raOBJ__acPG_hie = $log = $RA[RA_sq] = $RA[RA_sql] = [];
  $RA[RA_curDB] = '';
  $RA[RA_sq][] = "SET FOREIGN_KEY_CHECKS=0";
  if ($err || $errd || $errn) {
    du($err, $errd, $errn);
  } else {
    $log[] = "$pp-s1 No errors found in primary object processing.";
  }
  $log[] = "$pp-s2 Number of cn__DS processed: " . (count($RA[RA_cn__DS]));
  $log[] ="$pp-s3 Create all tables\n|---|---|---|\n|table_name|field_name|object_type|\n|---|---|---|";
  $table_name = $prev_table = '';
  $seg_OBJ_start = __seg_agg_INT(substr($RA[RA_cn__DS]['_a3_OBJ']['fcc__svQB'], 1));
  for ($src_i = 1; $src_i < count($src__obj['_raOBJ__acPG_hie']); $src_i++) {
    $prev_table = $table_name;
    $table_name = $src__obj['_raOBJ__acPG_hie'][$src_i][RA_raOBJ__acPG_hie_par__OBJ];
    $field_name = $src__obj['_raOBJ__acPG_hie'][$src_i][RA_raOBJ__acPG_hie_chi__OBJ];
    $log[] = "|$table_name|$field_name|" . $RA[RA_cn__DS][$field_name]['cxF__EXPR'] . "|";
    $multi__arP = 'NULL';
    if ($RA[RA_cn__DS][$RA[RA_cn__DS][$table_name]['cxN__DS']]['cxF__EXPR'] !== '_hieM') {

      $ep = "$pp-e1";
      $err[] = "$ep Bad not like table object found($table_name) in \$src__obj['_raOBJ__acPG_hie']";
    } else {
      if (!isset($RA[RA_dst][$table_name])) {
        if ($prev_table !== '') {
          $sql =  rtrim(
            "CREATE table if not exists " . __get_table($prev_table)
            . " (" . $RA[RA_fields_desc][$prev_table] . $RA[RA_fields_keys][$prev_table] . $RA[RA_fields_constraints][$prev_table]
            , ',') . "\n)"
          ;
          __check_DB($prev_table);
          $RA[RA_dst][$prev_table] = $sql;
          $RA[RA_sq][] = $sql;
          $RA[RA_tables][$prev_table][RA_tables_flds_str] = rtrim($RA[RA_table_fields][$prev_table], ',');
          $RA[RA_tables][$prev_table][RA_tables_hieSHE] = __get_hieSCH($prev_table);
        }
        $RA[RA_dst][$table_name] = 0;
        $RA[RA_fields_desc][$table_name] = $RA[RA_table_fields][$table_name] = $RA[RA_fields_keys][$table_name] = $RA[RA_c_keys][$table_name] = $RA[RA_fields_constraints][$table_name] = '';
        $chi_val = $row_val = 0;
      }
      if (isset($RA[RA_dst][$field_name])) {
        $RA[RA_tables][$table_name][RA_tables_flds_desc] = $RA[RA_tables][$field_name][RA_tables_flds_desc];
        $RA[RA_table_fields][$table_name] = $RA[RA_table_fields][$field_name];
        $RA[RA_fields_desc][$table_name] = $RA[RA_fields_desc][$field_name];
        $RA[RA_fields_keys][$table_name] = strtr($RA[RA_fields_keys][$field_name], [$field_name => $table_name]);
        $RA[RA_fields_constraints][$table_name] = strtr($RA[RA_fields_constraints][$field_name], [$field_name => $table_name]);;
      } else {
        $__tyFLD = $old__tyFLD = $RA[RA_cn__DS][$field_name]['cn__TY'];
        if (strpos($RA[RA_cn__DS][$field_name]['cxF__EXPR'], '_hieV') !== FALSE) {
          if ($row_val != $chi_val ) {

            $ep = "$pp-e2";
            $err[] = "$ep Bad row_val/chi_val($row_val/$chi_val) nuber for table($table_name) and field($field_name): " . (count($err));
          } else {
            $wile_i = RA_ref_max;
            if (isset($RA[RA_cn__DS][$__tyFLD]['cn__TY'])) {
              $__tyFLD = $RA[RA_cn__DS][$__tyFLD]['cn__TY'];
            }
            //de("p1-1-e1", $table_name,$field_name, $__tyFLD, $old__tyFLD);
            while (strpos($RA[RA_cn__DS][$__tyFLD]['cxF__EXPR'], '__tyFLD') === FALSE && $wile_i--) {
              if (!($__tyFLD = $RA[RA_cn__DS][$__tyFLD]['val__bvPQ']) || !$wile_i) {

                $ep = "$pp-e3";
                $err[] = "$ep Bad __tyFLD($__tyFLD), old__tyFLD($old__tyFLD) for field_name($field_name) - not found real __tyFLD";
                break 2;
              }
            }
            $real_ty = $RA[RA_cn__DS][$__tyFLD]['val__bvPQ'] . ' ' . $RA[RA_cn__DS][$field_name]['ext__bvKB'];
            $RA[RA_fields_desc][$table_name] .= "\n  $field_name $real_ty,";
            if (!in_array($old__tyFLD, ['__dsDB'], true)) {
              $RA[RA_table_fields][$table_name] .= "$field_name,";
              $RA[RA_tables][$table_name][RA_tables_flds_desc][$field_name] = [
                RA_desc__isKR => 0,
                RA_desc__isSTR => (strpos($RA[RA_cn__DS][$RA[RA_cn__DS][$__tyFLD]['cxN__DS']]['cxF__EXPR'], '__tyFIS') !== FALSE ? 1 : 0),
                RA_desc__isNULL => (strpos($RA[RA_cn__DS][$field_name]['ext__bvKB'], 'NOT NULL') !== false ? 0 : 1),
                //RA_desc__isNULL => (substr($RA[RA_cn__DS][$field_name]['ext__bvKB'], 0, 4) == 'NULL' ? 1 : 0),
                RA_desc__isEXPR => ($old__tyFLD === '__EXPR' ? 1 : 0),
                RA_desc__srcName => ($src__obj['_raOBJ__acPG_hie'][$src_i][RA_raOBJ__acPG_hie_multi__OBJ] === ''
                  ? $field_name
                  : $src__obj['_raOBJ__acPG_hie'][$src_i][RA_raOBJ__acPG_hie_multi__OBJ]
                ),
              ];
            }
          }
          $row_val++;
        } elseif (strpos($RA[RA_cn__DS][$__tyFLD]['cxF__EXPR'], '__tyIND') === FALSE) {

          $ep = "$pp-e4";
          $cxF__EXPR = $RA[RA_cn__DS][$field_name]['cxF__EXPR'];
          $err[] = "$ep Bad cxF__EXPR($cxF__EXPR) for field_name($field_name) - not in (_hieV, __tyIND)";
        } else {
          $real_ty = "";
          if (strpos($RA[RA_cn__DS][$__tyFLD]['cxF__EXPR'], '_icPG') !== FALSE) { //  is just PRIMARY KEY group
            $real_ty = "PRIMARY KEY (" . $RA[RA_cn__DS][$field_name]['cxF__EXPR'];
          } else {
            if ($RA[RA_cn__DS][$__tyFLD]['cxN__DS'] === '_gkU') { // is it unical
              $real_ty .= "UNIQUE ";
            }
            $real_ty .= "KEY $field_name(" . $RA[RA_cn__DS][$field_name]['cxF__EXPR'];
          }
          $is_key = (strpos($RA[RA_cn__DS][$__tyFLD]['cxF__EXPR'], '_icsK') !== FALSE ? 1 : 0);
          if (strpos($RA[RA_cn__DS][$__tyFLD]['cxF__EXPR'], '_icsoM') !== FALSE) {
            $index_field = $src__obj['_raOBJ__acPG_hie'][$src_i][RA_raOBJ__acPG_hie_multi__OBJ];
            if (isset($RA[RA_cn__DS][$index_field])) {
              $multi__arP = $seg_OBJ_start + $RA[RA_cn__DS][$index_field]['src_arr_i'];
              if (isset($RA[RA_fields_keys_M][$table_name][$field_name])) {
                $real_ty = "";
                $RA[RA_c_keys][$table_name] = rtrim($RA[RA_c_keys][$table_name], '),');
                if ($is_key) {
                  $RA[RA_fields_keys][$table_name] = rtrim($RA[RA_fields_keys][$table_name], '),');
                }
                $RA[RA_fields_keys_M][$table_name][$field_name] .= ", $index_field";
              } else {
                $RA[RA_fields_keys_M][$table_name][$field_name] = $RA[RA_cn__DS][$field_name]['cxF__EXPR'] . ", $index_field";
              }
              $real_ty .= ", $index_field";
            } else {

              $ep = "$pp-e5";
              $err[] = "$ep Bad index_field($index_field) for field_name($field_name) - not found real __tyFLD";
            }
          }
          $RA[RA_c_keys][$table_name] .= "\n  $real_ty),";
          if ($is_key) {
            $RA[RA_fields_keys][$table_name] .= "\n  $real_ty),";
          }
          if (strpos($RA[RA_cn__DS][$__tyFLD]['cxF__EXPR'], '_icKR') !== FALSE) { //  is just REFERENCE KEY group like FK_ or RK_
            $ref_field = $RA[RA_cn__DS][$field_name]['ext__bvKB'];
            $fccO = $RA[RA_cn__DS][explode(' ', $ref_field)[0]]['fcc__svQB'];
            $real_field = ($RA[RA_fields_keys_M][$table_name][$field_name] ?? $RA[RA_cn__DS][$field_name]['cxF__EXPR']);
            //de("p1-1-e1", $table_name,$real_field,$field_name, $ref_field);
            $real_ty = "CONSTRAINT $field_name FOREIGN KEY ($real_field) REFERENCES _{$fccO}{$ref_field}";
            $RA[RA_fields_constraints][$table_name] .= "\n  $real_ty,";
            $RA[RA_tables][$table_name][RA_tables_flds_desc][$real_field][RA_desc__isKR] = 1;
          }
        }
        $par__arP = $seg_OBJ_start + $RA[RA_cn__DS][$table_name]['src_arr_i'];
        $chi__arP = $seg_OBJ_start + $RA[RA_cn__DS][$field_name]['src_arr_i'];
        $_raOBJ__acPG_hie[] = "$par__arP, $chi__arP, $multi__arP, $chi_val";
        $chi_val++;
      }
    }
  }
  $sql = rtrim("CREATE table if not exists " . __get_table($table_name) . " ("
    . $RA[RA_fields_desc][$table_name] . $RA[RA_fields_keys][$table_name] . $RA[RA_fields_constraints][$table_name], ',') . "\n)";
  $RA[RA_tables][$table_name][RA_tables_flds_str] = rtrim($RA[RA_table_fields][$table_name], ',');
  $RA[RA_tables][$table_name][RA_tables_hieSHE] = __get_hieSCH($table_name);
  __check_DB($table_name);
  $RA[RA_dst][$table_name] = $sql;
  $RA[RA_sq][] = $sql;
$pp = 'p002a-0e';  $pc = "Execute created SQLs in \$RA[RA_sq][]";
  $log[] ="$pp-s4  Created tables number: " . count($RA[RA_dst]);
  $log[] ="$pp-s5  Creating Aggergates segments number: " . count($src__obj['_raOBJ__arPD_seg']);
  //if (!$RA[RA_sql_stop]) dz($RA[RA_sq]);
  if ($err || $errd || $errn) {
    dz(array_merge(["Errors found"], $err));
  }
  __exec_SQL();
  $_raOBJ__arPD_seg = $err = [];
$pp = 'p002a-0f'; $pc = "Format \$_raOBJ__arPD_seg[] with actual segement start and next values";
  foreach ($src__obj['_raOBJ__arPD_seg'] as $seg_i => $seg__arr) {
    if ($seg_i) {
      $seg__DS = $seg__arr[0];
      if (!isset($RA[RA_cn__DS][$seg__DS])) {

        $ep = "$pp-e1";
        $err[] = "$ep Segment object($seg__DS) not found";
      } else {        
        $seg_agg__DS = $RA[RA_cn__DS][$seg__DS]['cxF__EXPR'];
        if (!isset($RA[RA_cn__DS][$seg_agg__DS])) {

          $ep = "$pp-e2";
          $err[] = "$ep Segment object agg($seg_agg__DS) not found";
        }
        $seg_agg__val = substr($RA[RA_cn__DS][$seg_agg__DS]['fcc__svQB'], 1);
        $pattern = $RA[RA_cn__DS]["_liMAX"]['main__bvPQ'];
        if (!preg_match($pattern, $seg_agg__val)) {

          $ep = "$pp-e3";
          $err[] = "$ep Segment object agg($seg_agg__DS) agg_value($seg_agg__val) missmatch agg_value_pattern($pattern)";
        }
        if ($RA[RA_cn__DS][$seg__DS]['cn__TY'] === '__arT') {
          $seg_tab = __get_table($seg__DS);
          $seg_agg_start = db_query("SELECT min(_arT) - 1 from $seg_tab")->fetchColumn() ?? 4294967295;
        } else {
          $seg_agg_start = __seg_agg_INT($seg_agg__val);
        }
        $seg__arP = $seg_OBJ_start + $RA[RA_cn__DS][$seg__DS]['src_arr_i'];
        $RA[RA_seg__DS][$seg__DS] = [
          RA_seg__DS_start => $seg_agg_start,
          RA_seg__DS_next => $seg_agg_start,
          RA_seg__DS_arP => $seg__arP,
        ];
        $RA[RA_seg__arP][$RA[RA_seg__DS][$seg__DS][RA_seg__DS_arP]] = $seg__DS;
        $_raOBJ__arPD_seg[] = "$seg__arP, $seg_agg_start, $seg_agg_start";
      }
    }
  }
$pp = 'p002a-0g'; $pc = "Insert value to _raOBJ__acPG_hie and _raOBJ__arPD_seg. Evaluate __EXPR like values and create innsert SQLs";
  dul($log);
  foreach ($_raOBJ__acPG_hie as $row) {
    __format_SQL($row, '_raOBJ__acPG_hie', 1);
  }
  foreach ($_raOBJ__arPD_seg as $row) {
    __format_SQL($row, '_raOBJ__arPD_seg', 1);
  }
  //du($RA[RA_seg__DS]);
  foreach ($src__ac as $src_tab => $src_arr) {
    $src__ar[$src_tab] = $src_arr[0];
    $fields = array_merge($src_arr[0], ['src_tab', 'src_arr_i']);
    foreach ($src_arr as $src_arr_i => $src_arr_val) {
       if ($src_arr_i) {
          $src_arr_val = array_merge($src_arr_val, [$src_tab, $src_arr_i - 1]);
          $cn__key = "$src_tab $src_arr_i";
          $_RA_CN__DS[$cn__key] = $RA[RA_cn__DS][$cn__key] = array_combine($fields, $src_arr_val);
       }
    }
  }
$pp = 'p002a-0h'; $pc = "Insert rows to all tables";
  //$RA[RA_sq][] = "SET FOREIGN_KEY_CHECKS=1";
  $err_fl_all = 0;
  $vars__EXPR_sep = [
    'cxF__EXPR' => RA_sepADD,
    'rule__EXPR' => RA_sepLIST,
    'te__EXPR' => RA_sepPART,
    'ref__EXPR' => RA_sepADD,
    'fcc__EXPR' => RA_sepADD,
  ];
  foreach ($src__ac as $src_tab => $src_arr) {
    foreach ($src_arr[0] as $src_arr_fld) {
      if (!isset($RA[RA_tables][$src_tab][RA_tables_flds_desc][$src_arr_fld])) {

        $err[] = $ep = "$pp-e1";
        de("1-1-$ep Table($src_tab) description has field name($src_arr_fld) that not defined for this table", $RA[RA_tables][$src_tab][RA_tables_flds_desc]);
      }
    }
  }
  if ($err) {
    dz(" ERRORS ", $err);
  }
  foreach ($_RA_CN__DS as $cn__DS => $cn_arr) {
    $seg__DS = $RA[RA_cn__DS][$cn__DS]['src_tab'];
//dz("0h-0-2", $cn__DS, $cn_str, $RA[RA_sql], $RA[RA_sq], $err);
    //$cn__str = "$cxN__DS,$cxF__arP,'" . $cn_arr['expl__bvKB'] . "',$rule__arP,$te__arP,$val__tyFLD,'" . $cn_arr['val__bvPQ'] . "'";
    $cn_str = '';
    foreach($RA[RA_tables][$seg__DS][RA_tables_flds_desc] as $cn_fld => $cn_fld_arr) {
      if ($cn_str !== '') {
        $cn_str .= ", ";
      }
      if (in_array($cn_fld, ['cn__arP', 'cn__arS'], true)) {
        $RA[RA_seg__DS][$seg__DS][RA_seg__DS_next] = ($RA[RA_seg__DS][$seg__DS][RA_seg__DS_next] ?? 0) + 1;
        $cn__arX = __get_cn__arX($cn__DS);
        $RA[RA_seg__DS][$seg__DS][RA_seg__DS_next] = $cn__arX + 1;
        $_RA_CN__DS[$cn__DS][$cn_fld] = $RA[RA_cn__DS][$cn__DS][$cn_fld] = $cn__arX;
        $cn_str .= "$cn__arX";
        if (!$err_fl_all) {
          __format_SQL("$cn__arX", $_xxCore__arX, 1);
          __format_SQL("$cn__arX, '$cn__DS'", $_xxCore__arXD, 1);
        }
      } else {
        $RA[RA_DS][DS_ruleFLD] = $cn_Name = $RA[RA_tables][$seg__DS][RA_tables_flds_desc][$cn_fld][RA_desc__srcName];
        if (!isset($cn_arr[$cn_Name])) {
          $cn_str .= 'DEFAULT';
        } else {
          $cn_VAL = $cn_arr[$cn_Name];
          $err_notDEF = "Bad not defined $cn_Name($cn_VAL) in cn__DS($cn__DS)";
//de("0h-1-1", $cn_Name, $cn_VAL, $cn_fld_arr);
          if ($cn_fld_arr[RA_desc__isSTR]) {
            if ($cn_arr[$cn_Name] === '' && $cn_fld_arr[RA_desc__isNULL]) {
              $cn_str .= 'NULL';
            } else {
              $cn_str .= "'". preg_replace("/([\\\\])(?!['\\\\])/", "\\\\\\\\" , preg_replace("/(?<![\\'])(['])(?!['])/", "''", $cn_VAL)) . "'";
            }
          } elseif($cn_fld_arr[RA_desc__isEXPR]) {
            if ($cn_VAL === '') {
              if (!$cn_fld_arr[RA_desc__isNULL]) {

                $ep = "$pp-e1";
                $err[] = "$ep Bad empty field in $cn_Name for cn__DS($cn__DS)";
                $err = array_merge($err, $erre);
                $err_fl_all++;
              }
              $cn_str .= 'NULL';
            } elseif (($erre = __explore_EXPR($vars__EXPR_sep[$cn_Name], RA_sepOPTION, $cn_VAL))) {

              $ep = "$pp-e2";
              $err[] = "$ep $err_notDEF";
              $err = array_merge($err, $erre);
              $err_fl_all++;
            } else {
              //if ($cn_fld == 'cxF__EXPR') dz($cn__DS,$cn_VAL,$cn_fld,$RA[RA_cn__DS][$cn_VAL][$cn_fld] ?? 'NULL', __get_cn__arX($cn_VAL));
              if(!isset($RA[RA_cn__DS][$cn_VAL][$_xxName__arX])) {
                $_RA_CN__DS[$cn_VAL][$_xxName__arX] = $RA[RA_cn__DS][$cn_VAL][$_xxName__arX] = __get_cn__arX($cn_VAL); 
              }
              $cn_VAL = $RA[RA_cn__DS][$cn_VAL][$_xxName__arX];
            }
            $cn_str .= "$cn_VAL";
          } elseif ($cn_fld_arr[RA_desc__isKR]) {
            if ($cn_arr[$cn_Name] === '' && $cn_fld_arr[RA_desc__isNULL]) {
              $cn_str .= 'NULL';
            } else {
              if (!isset($RA[RA_cn__DS][$cn_VAL])) {

                $ep = "$pp-e3";
                $err[] = "$ep $err_notDEF";
                $err_fl_all++;
              } else {
                $cn_str .= __get_cn__arX($cn_VAL);
              }
            }
          } else {
            $cn_str .= $cn_VAL;
          }
        }        
      }
    }
    if (!$err_fl_all) {
      __format_SQL($cn_str, $seg__DS, 1);
    }
  }

$pp = 'p002a-0i'; $pc = "Exec innsert SQLs and update segment values.";
  //du($RA[RA_tables]);
  //du($RA[RA_sq]);
  if ($err) {
    duz(array_merge(["ERRORS!!!"], $err), 1);
  } else {
    //du($RA[RA_sql]['_raCore__arPD_DS']);
    __exec_SQL(1);
  }
  $OBJ_seg_tab = __get_table('_raOBJ__arPD_seg');
  //du($RA[RA_seg__DS]);
  foreach ($RA[RA_seg__DS] as $seg__DS => $seg_arr) { // [RA_seg__DS_start]
    if (isset($seg_arr[RA_seg__DS_start])) {
      $RA[RA_sq][] = "UPDATE $OBJ_seg_tab set next__nuDB = " . $seg_arr[RA_seg__DS_next] . " where cn__arP = " . $seg_arr[RA_seg__DS_arP];
    } else {
      $seg__new = $RA[RA_cn__DS][$seg__DS]['cxF__EXPR'];
      if (!isset($RA[RA_seg__DS][$seg__new][RA_seg__DS_start])) {

        $msg = "$pp-e1 Error spaning agg($seg__new) is not found as segment for agg($seg__DS)";
        if (!$err) {
          dul(array_merge(["ERRORS!!!"], [$msg]), 1);
          $err = 1;
        } else dul([$msg], 1);
      } else {
        $RA[RA_seg__DS][$seg__new][RA_seg__DS_next] += $RA[RA_seg__DS][$seg__DS][RA_seg__DS_next];
        $RA[RA_sq][] = "UPDATE $OBJ_seg_tab set next__nuDB = "
          . $RA[RA_seg__DS][$seg__new][RA_seg__DS_next]
          . " where cn__arP = " . $RA[RA_seg__DS][$seg__new][RA_seg__DS_arP];  
      }
    }
  }
  __exec_SQL(1);

}

function _raCore_dropDB($sprefix = '_wRA') { $pp = 'p002a-2a';
  global $RA;
  $rows = db_query(
    "SELECT SCHEMA_NAME
      from information_schema.SCHEMATA
      where 1 = 1
        and SCHEMA_NAME like '$sprefix%'
        and SCHEMA_NAME not like '%LOG%'
  ")->fetchAll(\PDO::FETCH_COLUMN);
  foreach ($rows as $sname) {
    db_query("DROP database $sname");
  }
}

function __check_DB($table_name) { $pp = 'p002a-3a';
  global $RA;
  $mname = $RA[RA_cn__DS][$table_name]['cxN__DS'];
  if (!isset($RA[RA_cn__DS][$mname])) {
    dz("004a-e1 Error module name($mname) not found!");
  } else {
    $sname = $RA[RA_cn__DS][$mname]['cxN__DS'];
    if (!isset($RA[RA_cn__DS][$sname])) {
      dz("004a-e2 Error schema name($sname) not found!");
    } else {      
      if (!isset($RA[RA_db][$sname])) {
        $RA[RA_db][$sname] = 1;
        if (!db_query("SELECT 1 FROM information_schema.SCHEMATA where SCHEMA_NAME = '$sname'")->fetchColumn()) {
          $RA[RA_sq][] = "CREATE database $sname";
        }
      }
      if ($RA[RA_curDB] !== $sname) {
        $RA[RA_curDB] = $sname;
        $RA[RA_sq][] = "USE $sname";
      }
    }
  }
}

function __expr_REG($_cnt, $sep__arP, $exprVAL) { $pp = 'p002a-4a';
  global $RA;
  $el__arP = __format_SQL("$_cnt, $sep__arP", '_raEXPR__arP');
  $RA[RA_cn__DS][$exprVAL]['cn__arP'] = $el__arP;
  $RA[RA_cn__DS][$exprVAL]['src_tab'] = '_raEXPR__arP';
  $RA[RA_cn__DS][$exprVAL]['src_arr_i'] = $el__arP - $RA[RA_seg__DS]['_raEXPR__arP'][RA_seg__DS_start];
  __format_SQL("$el__arP, '$exprVAL'", '_raCore__arPD_DS', 1);
  __format_SQL("$el__arP", '_raCore__arP', 1);
  $RA[RA_seg__DS]['_raEXPR__arP'][RA_seg__DS_next]++;
  return $el__arP;
}

function __explore_EXPR($sepHI, $sepLO, $exprVAL) { $pp = 'p002a-5a';
  global $RA; 
  $err = [];
  if (!isset($RA[RA_cn__DS][$exprVAL])) {
    $exprHI = explode($sepHI, $exprVAL);
    $_raOBJ__arP_start = $RA[RA_seg__DS]['_raOBJ__arP'][RA_seg__DS_start];
    $sepHI__arP = $_raOBJ__arP_start + $RA[RA_cn__DS][$sepHI]['src_arr_i'];
    $sepLO__arP = $_raOBJ__arP_start + $RA[RA_cn__DS][$sepLO]['src_arr_i'];
    if (($_cnt__HI = count($exprHI)) == 1 && strpos($exprVAL, $sepLO) === false) {

      $ep = "$pp-e1";
      $err[] = "$ep exprVAL($exprVAL) consist the single arDS but it not defined!";
    } else {   
      if ($_cnt__HI > 1) {  
        $hi__arP = __expr_REG($_cnt__HI, $sepHI__arP, $exprVAL);
      }
      foreach ($exprHI as $hi_i => $hiEL) {
        $exprLO = explode($sepLO, $hiEL);
        if (($_cnt__LO = count($exprLO)) == 1) {
          if (strpos($hiEL, RA_sepSTRUC) !== FALSE) {
            if(($err = __explore_EXPR(RA_sepSTRUC, RA_sepSTRUC, $hiEL))) { // old value of $err IS EXACT []
              return $err;
            }
          }
          if (isset($RA[RA_cn__DS][$hiEL])) {
            $RA[RA_cn__DS][$exprVAL]['exprARR'][$hiEL] = [$RA[RA_cn__DS][$hiEL]['cn__arP'] ?? __get_cn__arX($hiEL)];
          } else {

            $ep = "$pp-e2";
            $err[] = "$ep exprVAL($exprVAL) consist the not defined simple value hiEL($hiEL)!";
          }
        } else {
          if (isset($RA[RA_cn__DS][$hiEL]['exprARR'])) {
            $RA[RA_cn__DS][$exprVAL]['exprARR'][$hiEL] = $RA[RA_cn__DS][$hiEL]['exprARR'][$hiEL];
          } else {
            $hiEL__arP = __expr_REG($_cnt__LO, $sepLO__arP, $hiEL);
            foreach ($exprLO as $lo_i => $loEL) {
              if (strpos($loEL, RA_sepSTRUC) !== FALSE) {
                //dz($exprLO,$lo_i, $loEL);
                if(($err = __explore_EXPR(RA_sepSTRUC, RA_sepSTRUC, $loEL))) { // old value of $err IS EXACT []
                  return $err;
                }
              }
              if (!isset($RA[RA_cn__DS][$loEL])) {

                $ep = "$pp-e3";
                $err[] = "$ep exprVAL($exprVAL) consist the not defined simple value loEL($loEL) in the  hiEL($hiEL)!";
              } else {
                $lo__arP = __get_cn__arX($loEL);
                $loARR[] = $lo__arP;
                __format_SQL("$hiEL__arP, $lo_i, $lo__arP", '_raEXPR__acPG', 1);
              }
            }
            if (!$err) {
              $RA[RA_cn__DS][$hiEL]['exprARR'][$hiEL] = $RA[RA_cn__DS][$exprVAL]['exprARR'][$hiEL] = $loARR;
            }
          }
        }
// de("p1-1-e1", $_cnt__HI,$hi__arP ?? 0, $hi_i,$exprVAL,$hiEL);
        if (!$err && $_cnt__HI > 1) __format_SQL("$hi__arP, $hi_i, " . $RA[RA_cn__DS][$exprVAL]['exprARR'][$hiEL][0], '_raEXPR__acPG', 1);
      }
    }
  }
  //if (($hiEL ?? '') === '_numB:_altNUM') du($RA[RA_cn__DS][$exprVAL], $exprVAL, $RA[RA_cn__DS][$hiEL]);
  return $err;
}
/*
// Вариант для нового 4-мерного дизайна языка _raDS
// Модификаторы правил (_exMT - type/option/...) станоятся 4-ым измерением со своим сепаратором: RA_sepPART
// Вместо (_exMT._AA) - будет - (_exM._AA/t)
function __explore_EXPR($sepHI, $sepLO, $exprVAL) { $pp = 'p002a-5a';
  global $RA;
  $err = [];
  if (!isset($RA[RA_cn__DS][$exprVAL])) {
    $exprHI = explode($sepHI, $exprVAL);
    $_raOBJ__arP_start = $RA[RA_seg__DS]['_raOBJ__arP'][RA_seg__DS_start];
    $sepHI__arP = $_raOBJ__arP_start + $RA[RA_cn__DS][$sepHI]['src_arr_i'];
    $sepLO__arP = $_raOBJ__arP_start + $RA[RA_cn__DS][$sepLO]['src_arr_i'];
    if (($_cnt__HI = count($exprHI)) == 1 && strpos($exprVAL, $sepLO) === false) {

      $ep = "$pp-e1";
      $err[] = "$ep exprVAL($exprVAL) consist the single arDS but it not defined!";
    } else {
      $hi__arP = __expr_REG($_cnt__HI, $sepHI__arP, $exprVAL);
      foreach ($exprHI as $hi_i => $hiEL) {
        $exprLO = explode($sepLO, $hiEL);
        if (isset($RA[RA_cn__DS][$hiEL]['exprARR'])) {
          $RA[RA_cn__DS][$exprVAL]['exprARR'][$hiEL] = $RA[RA_cn__DS][$hiEL]['exprARR'][$hiEL];
        } else {
          $hiEL__arP = __expr_REG(count($exprLO), $sepLO__arP, $hiEL);
          $loARR = [];
          foreach ($exprLO as $lo_i => $loEL) {
            if (!isset($RA[RA_cn__DS][$loEL])) {
              if (strpos($loEL, RA_sepPART) !== FALSE) {
                if (($err = __explore_EXPR(RA_sepPART, RA_sepSTRUC, $loEL))) return $err;
              } elseif (strpos($loEL, RA_sepSTRUC) !== FALSE) {
                if (($err = __explore_EXPR(RA_sepSTRUC, RA_sepSTRUC, $loEL))) return $err;
              }
              if (!isset($RA[RA_cn__DS][$loEL])) {
                return ["$pp-e2 exprVAL($exprVAL) consist the not defined simple value hiEL($hiEL)!"];
              }
            }
            $lo__arP = __get_cn__arX($loEL);
            $loARR[] = $lo__arP;
            __format_SQL("$hiEL__arP, $lo_i, $lo__arP", '_raEXPR__acPG', 1);
          }
          $RA[RA_cn__DS][$hiEL]['exprARR'][$hiEL] = $RA[RA_cn__DS][$exprVAL]['exprARR'][$hiEL] = $loARR;
        }
//de("p1-1-1", $_cnt__HI,$hi__arP ?? 0, $hi_i,$exprVAL,$hiEL);
        if ($_cnt__HI > 1) __format_SQL("$hi__arP, $hi_i, " . $RA[RA_cn__DS][$exprVAL]['exprARR'][$hiEL][0], '_raEXPR__acPG', 1);
      }
    }
  }
  return $err;
}
*/

function _raCore_createSQL() { $pp = 'p002a-6a';
  __createFunctions();
  __createViews();
}

function __createFunctions() {
  $table = __get_table('_raCore__arPD_DS');
  $funct = '__arDS_get';
  db_query("DROP function if exists $funct");
  $sql =
"CREATE FUNCTION _wRA.$funct(p__arP int unsigned) returns varbinary(256)
  return (select concat(p__arP, '/', _arDS) from $table where cn__arP = p__arP)
  ";
  echo "\n$sql\n";
  db_query($sql);

}

function __createViews() {
  $sql = 
"SELECT
	a11.cn__arP, a11._arDS,
	a12.cn__arP as cxN__arP, a12._arDS as cxN__DS,
	a13.cn__arP as cxF__arP, a13._arDS as cxF__DS,
	a1.expl__bvKB,
	a14.cn__arP as rule__arP, a14._arDS as rule__DS,
	a15.cn__arP as te__arP, a15._arDS as te__DS,
	a16.cn__arP as tyFLD__arP, a16._arDS as tyFLD__DS, a1.val__bvPQ
FROM _wRA._o020a_raTY__arP as a1
  left join _wRA._o000b_raCore__arPD_DS as a11 on a11.cn__arP = a1.cn__arP
  left join _wRA._o000b_raCore__arPD_DS as a12 on a12.cn__arP = a1.cxN__DS
  left join _wRA._o000b_raCore__arPD_DS as a13 on a13.cn__arP = a1.cxF__EXPR
  left join _wRA._o000b_raCore__arPD_DS as a14 on a14.cn__arP = a1.rule__EXPR
  left join _wRA._o000b_raCore__arPD_DS as a15 on a15.cn__arP = a1.te__EXPR
  left join _wRA._o000b_raCore__arPD_DS as a16 on a16.cn__arP = a1.val__tyFLD
  ";
  db_query("CREATE OR REPLACE VIEW _wRA._raTY__acSV as
$sql
  ");
  $sql = 
"SELECT
	a11.cn__arP, a11._arDS,
	a12.cn__arP as cxN__arP, a12._arDS as cxN__DS,
	a13.cn__arP as cxF__arP, a13._arDS as cxF__DS,
	a1.expl__bvKB,
	a14.cn__arP as rule__arP, a14._arDS as rule__DS,
	a15.cn__arP as te__arP, a15._arDS as te__DS,
	a16.cn__arP as tyFLD__arP, a16._arDS as tyFLD__DS, a1.val__bvPQ,
	a17.cn__arP as TY__arP, a17._arDS as TY__DS,
  a1.ext__bvKB, fcc__svQB
FROM _wRA._o030a_raOBJ__arP as a1
  left join _wRA._o000b_raCore__arPD_DS as a11 on a11.cn__arP = a1.cn__arP
  left join _wRA._o000b_raCore__arPD_DS as a12 on a12.cn__arP = a1.cxN__DS
  left join _wRA._o000b_raCore__arPD_DS as a13 on a13.cn__arP = a1.cxF__EXPR
  left join _wRA._o000b_raCore__arPD_DS as a14 on a14.cn__arP = a1.rule__EXPR
  left join _wRA._o000b_raCore__arPD_DS as a15 on a15.cn__arP = a1.te__EXPR
  left join _wRA._o000b_raCore__arPD_DS as a16 on a16.cn__arP = a1.val__tyFLD
  left join _wRA._o000b_raCore__arPD_DS as a17 on a17.cn__arP = a1.cn__tyOBJ
  ";
  db_query("CREATE OR REPLACE VIEW _wRA._raOBJ__acSV as
$sql
  ");
  $sql = 
"SELECT
	_wRA.__arDS_get(a1.par__OBJ) as par__OBJ,
  _wRA.__arDS_get(a1.chi__OBJ) as chi__OBJ,
  _wRA.__arDS_get(a1.multi__OBJ) as multi__OBJ,
  a1.row__nuZB
FROM _wRA._o032a_raOBJ__acPG_hie as a1
  ";
  db_query("CREATE OR REPLACE VIEW _wRA._raOBJ__acSV_hie as
$sql
  ");
}

