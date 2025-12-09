<?php

$partten_db=array(
"LAAA"=>"尾数AAA",
"LAAAA"=>"尾数AAAA",
"LAAAAA"=>"尾数AAAAA",
"LAAAAAA+"=>"尾数AAAAAA+",
"LAAABBB"=>"尾数AAABBB",
"LAAABBBB"=>"尾数AAABBBB",
"LABABCCCC"=>"尾数ABABCCCC",
"LAABBCCCC"=>"尾数AABBCCCC",
"LABCDABCD"=>"尾数ABCDABCD",

"LAAAB"=>"尾数AAAB",
"LAAAAB"=>"尾数AAAAB",
"LAAAAAB"=>"尾数AAAAAB",
"LAAAAAAB"=>"尾数AAAAAAB",
"LAAABCCCD"=>"尾数AAABCCCD",
"LAABB"=>"尾数AABB",
"LAAAABB"=>"尾数AAAABB",
"LAABBCC"=>"尾数AABBCC",
"LAABBCCDD"=>"尾数AABBCCDD",
"LABCABC"=>"尾数ABCABC",





"LABAB"=>"尾数ABAB",
"LABABAB"=>"尾数ABABAB",
"LABABABAB"=>"尾数ABABABAB",
"LABCD"=>"尾数ABCD",
"LABCDE"=>"尾数ABCDE",
"LABCDEF"=>"尾数ABCDEF",
"LABCDEFG+"=>"尾数ABCDEFG+",
"LDCBA"=>"尾数DCBA",
//
"LAAAAABBBB"=>"尾数AAAAABBBB",
"LAAAABBBBB"=>"尾数AAAABBBBB",
"LAABBB"=>"尾数AABBB",
"LABCDDD"=>"尾数ABCDDD",
"LABBBCDDD"=>"尾数ABBBCDDD",
"LABABABBB"=>"尾数ABABABBB",
"LABACADAE"=>"尾数ABACADAE",
"LABABCCC"=>"尾数ABABCCC",
"LABCDAABB"=>"尾数ABCDAABB",
"LAABBABCD"=>"尾数AABBABCD",



"CAAA"=>"中间AAA",
"CAAAA"=>"中间AAAA",
"CAAAAA"=>"中间AAAAA",
"CAAAAAA+"=>"中间AAAAAA+",
"CABCD"=>"中间ABCD",
"CABCDE"=>"中间ABCDE",
"CABCDEF+"=>"中间ABCDEF+",
"CABAB"=>"中间ABAB",
"CABABAB"=>"中间ABABAB",

"CAABB"=>"中间AABB",
"CAABBB"=>"中间AABBB",
"CAAABB"=>"中间AAABB",

"CAABBCC"=>"中间AABBCC",
"CAAABBB"=>"中间AAABBB",
"CAAABBBB"=>"中间AAABBBB"
);


foreach($partten_db as $key=>$value){
 $partten_list[$key]['key']=$key;
 $partten_list[$key]['value']=$value;
}
$smarty->assign('partten_list', $partten_list);
?>