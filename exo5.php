<?php 
$etudiant=["nom"=>"Diallo","prenom"=>"Awa","age"=>"20ans"];
echo $etudiant["prenom"];
echo "<br>";
echo $etudiant["age"];

echo "<br>";

foreach ($etudiant as $key =>$value){
  echo ($key). ":" .$value ."<br>";
}

?>