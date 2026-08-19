<?php
include('maison.php');

$maison1 = new Maison("Passiflore", 30, 30, 2);

echo "<p>la surface de " . $maison1->getNom() . " est égale à " . $maison1->surface() . " m2</p>"

?>