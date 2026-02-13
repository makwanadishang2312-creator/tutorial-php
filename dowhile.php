<?php
#for loop
// for($i=1; $i<=10; $i++){
//     echo "$i <br>";
// if($i==5){
//     goto dj;
// }
// }

// dj:
// echo "break the loop";

#while loop
//  $j=1;
// while ($j<=10){
//     echo "$j <br>";
//     $j++;
//     if($j==6){
//         goto mak;

//     }
// }
// mak:
// echo "run sucess fully";

#do while loop
$i=1;
do{
    echo "$i <br>";
    $i++;
    if($i == 2){
        goto jak;
    }

}while($i<=10);

jak:
echo "osem";
?>