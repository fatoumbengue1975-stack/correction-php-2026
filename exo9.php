<?php 
$etudiants = [["nom" => "Awa", "note" => 15],["nom" => "Ousmane", "note" => 8],["nom" => "Mariama", "note" => 12],["nom" => "Cheikh", "note" => 17],["nom" => "Boubacar", "note" => 9]];
echo "<h3> Liste des étudiants et leurs notes :</h3>";
foreach ($etudiants as $etudiant) {
    echo "Étudiant : " . $etudiant["nom"] . " | Note : " . $etudiant["note"] . "/20<br>";
}
echo "<br>";

echo "<h3> Moyenne de la classe :</h3>";
$sommeNotes = 0;
foreach ($etudiants as $etudiant) {
    $sommeNotes += $etudiant["note"]; 
}
$nombreEtudiants = count($etudiants);
$moyenne = $sommeNotes / $nombreEtudiants;

echo "La moyenne générale de la classe est de : " . $moyenne . "/20<br>";
echo "<br>";

echo "<h3> Meilleur étudiant :</h3>";
$meilleurEtudiant = $etudiants[0]; 

foreach ($etudiants as $etudiant) {
    if ($etudiant["note"] > $meilleurEtudiant["note"]) {
        $meilleurEtudiant = $etudiant; 
    }
}
echo "L'étudiant qui a la meilleure note est <strong>" . $meilleurEtudiant["nom"] . "</strong> avec un <strong>" . $meilleurEtudiant["note"] . "/20</strong>.<br>";
echo "<br>";

echo "<h3> Étudiants ayant la moyenne (note >= 10) :</h3>";
foreach ($etudiants as $etudiant) {
    if ($etudiant["note"] >= 10) {
        echo " - " . $etudiant["nom"] . " (" . $etudiant["note"] . "/20)<br>";
    }
}
?>