<?php
for ($i = 1 ; $i <= 50 ; $i++){
   if($i%15==0){
    echo $i . " " . "Fizbuzz" . "<br />";
   }else if($i % 3==0){
    echo $i . " " . "Fizz" . "<br />";
   }else if($i%5==0){
    echo $i . " " . "buzz" . "<br />";
   }else {
    echo $i . "<br />"; 
   }
}
"<br />";

for ($i=1;$i<6;$i++){
    for ($j=1;$j<6;$j++){
        echo "●";
    }

 echo "<br />";
}