<?php 
$contacts = [ "Ali" => "770000001", "Fatou" => "770000002", "Moussa" => "770000003"];
echo "Le numéro de Fatou est : " . $contacts["Fatou"] . "<br>";
$contacts["Awa"] = "770000004";
echo "<h3>Liste de tous les contacts :</h3>";
foreach ($contacts as $nom => $numero) {
    echo "Nom : " . $nom . "  - Numéro : " . $numero . "<br>";
}
?>