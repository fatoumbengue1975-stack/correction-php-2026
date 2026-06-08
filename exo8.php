<?php 
$personnes = [ [ "nom" => "Ali", "age" => 25 ],["nom" => "Fatou","age" => 22],["nom" => "Moussa", "age" => 30 ]];
echo "<h3>Noms de toutes les personnes :</h3>";
foreach ($personnes as $personne) {
    echo $personne["nom"] . "<br>";
}
echo "<br>";
$plusAgee = $personnes[0];
foreach ($personnes as $personne) {
    if ($personne["age"] > $plusAgee["age"]) {
        $plusAgee = $personne; 
    }
}
echo "La personne la plus âgée est : " . $plusAgee["nom"] . " (" . $plusAgee["age"] . " ans)<br>";

echo "<br>";
$nombrePersonnes = count($personnes);
echo "Le nombre total de personnes est : " . $nombrePersonnes;


?>
