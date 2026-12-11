# Séance 6 · Corrections des deux synthèses

Le code de chaque projet est celui du support formateur (`seance-06-mvc-formulaires-mail-formateur.html`), à l'état de fin de tutoriel ou de TP. Les défis « Pour aller plus loin » ne sont pas inclus : leur corrigé est dans le support.

## Synthèse 1 · La Matériothèque en MVC, jusqu'au formulaire

Dossier `synthese-1-materiotheque-mvc/`. C'est le projet de fin de séance 5 (`exo/materiotheque`) avec les étapes 1 à 13 du tutoriel appliquées.

Ce qui change par rapport à la séance 5 :

| Fichier | |
|---|---|
| `composer.json` | + `"files": ["src/helpers.php"]` |
| `src/helpers.php` | nouveau : `e()` |
| `src/Core/Router.php`, `src/Core/Csrf.php` | nouveaux (fournis) |
| `src/Controller/` | nouveau : `AbstractController` (fourni), `EquipementController`, `ErreurController` |
| `src/Service/ValidateurEquipement.php` | nouveau |
| `src/Service/FabriqueEquipement.php` | + `depuisSaisie()` |
| `templates/` | nouveau : `layout.php`, `equipement/` (index, show, form), `erreur/404.php` |
| `public/index.php` | remplacé par le front controller |
| `public/style.css` | + les règles de l'étape 7 |

Les entités, les repositories et `Database` sont inchangés.

Lancer :

```
composer install                      (si vendor/ manque)
php -S localhost:8000 -t public
```

La base `materiotheque` vient de `materiotheque.sql` (séance 5). Le fichier `.env` (DB_HOST, DB_NAME, DB_USER, DB_PASS) est celui de la séance 5. Si MySQL n'écoute pas sur le port 3306 : `DB_HOST=127.0.0.1;port=3308`.

Tests : étapes 8 et 12 du support (404 sur `/equipements/99`, 422 sur une saisie refusée, 302 puis « Équipement ajouté » une seule fois, 403 sans jeton).

## Synthèse 2 · TP : le contact du café

Dossier `synthese-2-cafe/`, en PHP glissé, sans base de données.

Lancer Mailpit (boîte de réception : http://localhost:8025), puis :

```
Windows : php -d SMTP=localhost -d smtp_port=1025 -S localhost:8000 -t public
Mac     : php -d sendmail_path="$(which mailpit) sendmail" -S localhost:8000 -t public
```

Tests : les neuf tests de l'étape 7 du support.

## Vérifications faites (10/12/2026, Windows, PHP 8.4)

- Synthèse 1 : base jetable créée depuis `materiotheque.sql`, tests des étapes 8 et 12 rejoués avec curl (cookie de session et jeton lus dans la page) : 15 vérifications sur 15.
- Synthèse 2 : chemin Windows (`-d SMTP=localhost -d smtp_port=1025`) testé avec un faux serveur SMTP à la place de Mailpit : les neuf tests passent, plus le refus d'une adresse contenant un `Bcc:`. Les deux mails partent avec le sujet encodé et `Reply-To`. Mailpit lui-même n'a pas été lancé.
