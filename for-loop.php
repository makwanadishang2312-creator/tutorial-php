<?php
for($i=1; $i<=10; $i++){
   
    for($n=1; $n<=10; $n++){
           if($i==5){
        continue;
    }
    echo "$i x $n=".$n*$i;
    echo "<br>";
    
}
}

?>