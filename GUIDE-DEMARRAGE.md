# HelpDesk Express — guide de démarrage

## Prérequis
- PHP 8.3 ou supérieur avec les extensions SQLite/PDO SQLite activées.
- Composer.
- Node.js et npm (uniquement si vous voulez compiler les assets Laravel fournis).

## Installation (Windows / PowerShell)
1. Ouvrir le dossier du projet dans VS Code.
2. Exécuter `composer install`.
3. Copier `.env.example` vers `.env` : `Copy-Item .env.example .env`.
4. Générer la clé : `php artisan key:generate`.
5. Créer le fichier SQLite si nécessaire : `New-Item database/database.sqlite -ItemType File`.
6. Vérifier dans `.env` : `DB_CONNECTION=sqlite` et `QUEUE_CONNECTION=database`.
7. Exécuter `php artisan migrate`.
8. Lancer le serveur : `php artisan serve`.
9. Dans un deuxième terminal, lancer le worker : `php artisan queue:work`.
10. Ouvrir `http://127.0.0.1:8000`.

## Tester le Job
- Créer une demande depuis le formulaire.
- Avant le worker, la page détail affiche qu'aucun événement n'est encore enregistré (le Job est dans `jobs`).
- Lancer `php artisan queue:work`.
- Actualiser la page détail : le message « La demande a été créée automatiquement. » apparaît dans l'historique.

## Git
`git switch -c feature/helpdesk-express`
`git add .`
`git commit -m "Build HelpDesk Express ticket management and queue job"`
`git push -u origin feature/helpdesk-express`
Puis ouvrir une Pull Request vers `main` sur GitHub.
