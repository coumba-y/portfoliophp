<?php
$statut = 'etudiant';
// ou 'pro'

if ($statut == 'pro') {
echo '<p>Projets confidentiels</p>';
} else {
echo '<ul><li>Projet 1 : 
            <p> Lors de ma première année en BUT R&T, 
            j’ai pu mettre en place un parc informatique en groupe :
            <br> Voici le schéma globale : 
            <img src="../assets/img/img1.png" alt="schéma globale" />
            Dans cette situation, j’ai configuré un routeur :
            <br> Plus précisément, sur le routeur Cisco 2 
                 j’ai ajouté la route statique (S) qui est la route par défaut du routeur.
        </li>
        <p>
      </ul>;
      <ul><li>Projet 2 : 
            <p> Également,  
            j’ai pu mettre en place le protocole OSPF avec le protocole OSPF
            <img src="../assets/img/img2.png" alt="schéma globale" />
           
            </p>
        </p>
        </li>
      </ul>';
}
?>

