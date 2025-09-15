<?php


$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];


foreach($strings as $str){
    $original = $str;
    $upperCase = strtoupper($str);
    $consonantCount = 0;
    $lowerCase = strtolower($str);



    for($i=0 ; $i<strlen($lowerCase); $i++){
        $char = $lowerCase[$i];

        if(ctype_alpha($char) && !in_array($char,['a' , 'e', 'i', 'o','u']));
        $consonantCount++;
    }

    echo "Original string : $original, Consonant Count : $consonantCount, Uppercase String :$upperCase";
    echo "<br>";
}
