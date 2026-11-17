# Ender + SQLite

Application autonome **ender/demo-sqlite**, profil **web**, stockage **sqlite** par défaut. Ses dépendances, son espace de noms App et ses données lui appartiennent.

## Démarrage

Depuis ce dossier :

    composer install
    php bin/console about
    composer test

Pour servir l'application :

    php bin/console assets:install
    php -S 127.0.0.1:8082 -t public

## Base de données

SQLite est stocké dans var/storage/notes.sqlite ; pdo_sqlite est requis.

Le démarrage HTTP ne crée pas de table. Initialiser explicitement la démonstration :

    php bin/console migrations:plan
    php bin/console migrations:migrate --execute
    php bin/console demo:notes add "Ma première note"
    php bin/console demo:notes

La page d'accueil affiche les notes via Controller → Service → Repository → Doctrine ORM, avec des identifiants GsId. La saisie en base est disponible par la console. Un retour arrière avec migrations:migrate --target=0 --execute supprime la table et ses notes.

Le test tests/database.php utilise une base SQLite temporaire distincte de la démonstration. Il vérifie migrations, ORM, GsId, rendu HTML et descente, puis nettoie ses propres tables.

## Organisation

- public/index.php : entrée HTTP lorsque le profil en dispose.
- bin/console : entrée CLI commune.
- src/Kernel.php : noyau propre à l'application.
- config/packages/ : paramètres ; config/services.php : services ; config/routes.php et config/routes/ : routes pour les profils HTTP.
- config/bundles.php : modules Ender explicitement activés par environnement.
- src/Controller, Service, Repository, Entity et Command : responsabilités séparées, selon les besoins du profil.
- templates et translations : vues Odyssey et catalogues JSON pour les applications web.
- assets : sources ; public/assets : copie installée avec assets:install.
- var/cache et var/log : données d'exécution ; var/storage : données persistantes à conserver.
- tests/smoke.php : vérifications propres au projet, sans dépendance au projet QualityAssurance.

La configuration PHP est active par défaut. Un fichier packages, services ou routes peut être remplacé par son équivalent .yaml/.yml avec ext-yaml ; ne pas conserver deux formats pour le même nom. Les services YAML utilisent une déclaration class/arguments explicite. Il ne s'agit pas de la syntaxe complète de Symfony DI et aucun autowiring implicite n'est activé.

[Architecture et configuration](../../Php-Ender-Documentation/APPLICATIONS.md). Les versions des dépendances sont conservées dans composer.lock. Les dépôts path locaux ne ciblent que les composants requis.
