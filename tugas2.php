<?php
$jsonobj = '{"Ika" : 158  , "Nia" : 156 , "Fajri" : 165 , "Haikal" : 163, "Mala" : 152}';
$obj  = json_decode($jsonobj);

// Untuk mengakses tiggi badan menggunakan object :
echo $obj->Ika;
echo $obj->Nia;
echo $obj->Fajri;
echo $obj->Haikal;
echo $obj->Mala . "<br>";
?>


<?php
$jsonobj = '{"Ika" : 158  , "Nia" : 156 , "Fajri" : 165 , "Haikal" : 163, "Mala" : 152}';
$arr = json_decode($jsonobj, true);

// Untuk mengakses tiggi badan menggunakan array :
echo $arr["Ika"];
echo $arr["Nia"];
echo $arr["Fajri"];
echo $arr["Haikal"];
echo $arr["Mala"];
?>