Voici mes formations :

<?php
$formations = ['BTS  Services Informatiques aux Organisations Lycée Paul-Louis Courier, Tours : Spécialité Solutions en Infrastructures, Systèmes et Réseaux',

'BUT Réseaux et Télécommunications Université de Blois : Spécialité Réseaux et Télécommunications', 
'Baccalauréat général Lycée Grandmont, Tours'];

foreach ($formations as $form) {
    echo "<li>$form</li>";
}
?>