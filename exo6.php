<?php 
$produit=["Nom"=>"Ordinateur","Prix"=>"350000","Stock"=>"15"];
echo $produit["Nom"];
echo "<br>";
echo $produit["Prix"];
echo "<br>";

if ($produit["Stock"]>0) {
    echo "Produit disponible";
}

?>