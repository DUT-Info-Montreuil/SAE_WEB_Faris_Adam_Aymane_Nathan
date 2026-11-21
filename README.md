# 0gaspi

Application anti-gaspillage : les commerçants publient leurs paniers invendus, les habitants les réservent et les retirent avec un code.

## Lancer (depuis ce dossier)
```
php bdscript/creer-base.php        # crée data/0gaspi.sqlite (schéma + données de test)
php -S localhost:8000              # puis http://localhost:8000
php bdscript/test-modele-offre.php # test du modèle
```
Mot de passe de tous les comptes de test : `test1234` (thomas@test.fr, sophie@test.fr…).

## Structure (même organisation que FreshBreak)
- `index.php` : point d'entrée, `?module=…` choisit le module (switch)
- `modules/mod_X/` : `mod_X.php` (switch sur `?action=…`), `cont_X.php`, `modele_X.php`, `vue_X.php`
- `composants/` : morceaux d'affichage réutilisables (menu, info connexion)
- `connexion.php` : classe `connexion` (PDO), parent de tous les modèles
- `vue_generique.php` : `Vue_generique` (ob_start) + fonction `e()` anti-XSS
- `template.php` / `template.css` : page commune (Bootstrap)
- `template_files/` : gabarits à copier pour créer un module ou un composant
- `bdscript/` : schema.sql, seed.sql, creer-base.php
- Modules déjà créés vides : `mod_offre` (exemple complet), `mod_connexion` (Faris), `mod_reservation` (Adam). Ils sont déjà branchés dans `index.php` : personne n’a besoin de le modifier.

## Règles
- Requêtes préparées uniquement ; `e()` sur toute donnée affichée ; POST + `csrf_token` pour toute écriture.
- Git : `main` stable, `dev`, une branche par UC (ex. `uc03-v1-publier-offre`).
