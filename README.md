-Objectif

Mettre en pratique la création et la gestion des formulaires Symfony, leur validation côté serveur, et leur intégration avec Twig et Bootstrap 5.

-Organisation du projet

Formulaire (ProduitType.php) : définition des champs avec types appropriés, ajout de classes Bootstrap, contraintes de validation (Range, NotBlank).

Contrôleur (CartController.php) : création et gestion du formulaire, traitement des données soumises via handleRequest(), affichage de messages flash en cas de succès.

Template Twig (templates/cart/index.html.twig) : rendu du formulaire champ par champ avec form_row(), intégration de Bootstrap pour un affichage responsive et esthétique.

-Fonctionnalités

Choix de la quantité du produit

Sélection de la couleur via un menu déroulant

Soumission et validation du formulaire côté serveur

Confirmation via message flash

-Conclusion

Ce TP permet de comprendre la création de formulaires Symfony, leur traitement côté serveur, et leur affichage dynamique avec Twig et Bootstrap. Il constitue une base solide pour la gestion de formulaires plus complexes dans une application web.