
<?php

$NAME = "houssam \n";
$number = 10;

echo "hello my name is $NAME";


if ($number > 5){
    echo ("number  is greather then 5\n");
}

function add($a, $b){
return $a + $b;    
}
$addition = add(5, 14);

echo $addition;
echo "\nOK";
echo "\n";

function addByReference(&$x, $y) {
      $x = $x + $y;
}

$a = 5;

addByReference($a, 3);

echo $a . "\n";

$data = 'This is quite a long string, which will get broken up because the line is going to be too long after base64 encoding it.';

$new_string = chunk_split(base64_encode($data));
echo $new_string, PHP_EOL;
echo convert_uuencode($new_string);


$str = 'ABCDAESCXSDFS';
var_dump(str_increment($str)). PHP_EOL;

echo "Hello World," . PHP_EOL . "my name is $NAME". PHP_EOL;

$email  = 'houssam@gmail.com';
$domain = strstr($email, '@');
echo $domain, PHP_EOL; 

$user = strstr($email, '@', true);
echo $user, PHP_EOL;

$mystring = 'abc';
$findme   = 'r';
$pos = strpos($mystring, $findme);


if ($pos === false) {
    echo "The string '$findme' was not found in the string '$mystring'" . PHP_EOL;
} else {
    echo "The string '$findme' was found in the string '$mystring'";
    echo " and exists at position $pos" . PHP_EOL;
}

?>