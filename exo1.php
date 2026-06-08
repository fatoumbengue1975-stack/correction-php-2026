<?php 
$jours=["lundi","Mardi","Mercredi","jeudi","Vendredi"];
echo " <h3>le premier jour est:\n </h3>" ,  $jours[0];
echo "<br>";
echo "<h3>le dernier jour est:  \n </h3>" ,  $jours[4];

echo "<br>";
echo "<br>";

echo " <h3> les jours de la semaine  sont: <br> </h3>";
echo "<br>";


for ($i=0; $i <5 ; $i++) { 
    echo $jours[$i];
    echo "<br";

}
?>