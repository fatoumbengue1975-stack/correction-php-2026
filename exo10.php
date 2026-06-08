<?php 
$livres = [
    [
        "titre" => "Une si longue lettre",
        "auteur" => "Mariama Bâ",
        "disponible" => true
    ],
    [
        "titre" => "L'Enfant noir",
        "auteur" => "Camara Laye",
        "disponible" => false
    ],
    [
        "titre" => "Les bouts de bois de Dieu",
        "auteur" => "Ousmane Sembène",
        "disponible" => true
    ]
];
echo "<h3>Liste de tous les livres :</h3>";
foreach ($livres as $livre) {
    $statut = $livre["disponible"] ? "Disponible" : "Emprunté";
    echo "Titre : <em>" . $livre["titre"] . "</em> | Auteur : " . $livre["auteur"] . " [" . $statut . "]<br>";
}
echo "<br>";
echo "<h3> Livres disponibles uniquement :</h3>";
foreach ($livres as $livre) {
    
    if ($livre["disponible"] === true) {
        echo " - <em>" . $livre["titre"] . "</em> par " . $livre["auteur"] . "<br>";
    }
}
echo "<br>";

echo "<h3>Nombre total de livres :</h3>";
$totalLivres = count($livres);
echo "La bibliothèque contient un total de : " . $totalLivres . " livre(s).<br>";
echo "<br>";

echo "<h3> Ajout d'un nouveau livre...</h3>";
$nouveauLivre = [
    "titre" => "Le Pagne noir",
    "auteur" => "Bernard Dadié",
    "disponible" => true
];
$livres[] = $nouveauLivre; 

echo "Le livre <strong>\"" . $nouveauLivre["titre"] . "\"</strong> a bien été ajouté.<br>";
echo "Le nouveau nombre total de livres est maintenant de : " . count($livres);

?>