<?php 
$notes=["12","15","18","10","14"];
$s=0;
$m=0;
$max=$notes[0];
for ($i= 0; $i < count($notes); $i++) { 
    $s= $s+ $notes[$i];
}
    echo "la somme des notes est: $s";
echo "<br>";
for ($i= 0; $i < count($notes); $i++) { 
    $m= $s/ count($notes);
}
    echo "la moyenne est: $m";

  echo "<br>";
  
for ($i=0; $i < count($notes); $i++) { 
   
    if ($notes[$i] > $max) {
        $max = $notes[$i];
    } 
}
    echo "le plus grand nombre est: $max";


?>