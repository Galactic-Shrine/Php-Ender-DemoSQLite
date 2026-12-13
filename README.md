# Ender + SQLite — alpha.16

Application autonome ender/demo-sqlite, profil web. **Configuration active dans sqlite** : paramètres, modules, services, commandes et routes. Chaque projet garde ses dépendances, ses sources et ses données.

## Démarrage

Depuis ce dossier, installer les dépendances :

    composer install

Préparer les coordonnées minimales du stockage dans .env/.env.local ou dans le processus. Dans un nouvel export, initialiser explicitement :

    php bin/console config:init --file=resources/configuration.initial.json --execute
    php bin/console config:status
    php bin/console about

La copie de développement présente sur cette machine est déjà initialisée. config:init refuse d'écraser une configuration existante.

Le fichier resources/configuration.initial.json sert uniquement au premier import. Il ne sera jamais relu au démarrage et peut être retiré après installation. Aucun fichier PHP du dossier config ne fournit de réglages au noyau.

## Modifier la configuration

    php bin/console config:status
    php bin/console config:export --file=var/configuration-edit.json

Après édition du document, utiliser la révision affichée, par exemple :

    php bin/console config:import --file=var/configuration-edit.json --expected-revision=1 --execute

Une révision périmée est refusée. L'export est privé et peut contenir les paramètres de connexion applicatifs ; il refuse un fichier de destination existant.

Les quatre backends MySQL, SQLite, JSON et YAML sont disponibles. Le backend SQL requiert ender/doctrine-dbal et son extension PDO ; YAML requiert ext-yaml. Pour changer de stockage, exporter le document, changer les coordonnées de démarrage puis l'initialiser dans la destination. La source reste conservée.

## SQLite et données métier

La configuration est persistée dans var/storage/config.sqlite ; les notes sont dans var/storage/notes.sqlite. Les deux fichiers sont des données persistantes, distinctes du cache.

Après config:init, appliquer les migrations métier :

    php bin/console migrations:plan
    php bin/console migrations:migrate --execute
    php bin/console demo:notes add "Ma première note"

Les notes passent par Doctrine ORM et utilisent GsId. Le démarrage n'exécute pas de migration métier.

## Serveur local

    php bin/console assets:install
    php bin/console assets:publish
    php -S 127.0.0.1:8082 -t public

## Vérification et organisation

    composer test

tests/smoke.php utilise une configuration JSON temporaire et son propre autoload. Il ne modifie pas les réglages persistés de l'application.

Les profils SQL ont aussi tests/database.php : configuration SQL isolée, migrations, ORM, GsId, rendu et descente. Pour MySQL, fournir ENDER_TEST_APP_DATABASE avec un schéma dédié ender_test_*.

src contient le code ; les fabriques éventuelles sont dans src/Factory. public est la seule racine web. Les templates, traductions et assets restent des ressources. var/config et var/storage contiennent des données persistantes ; var/cache est régénérable.

[Contrat complet de configuration](../../Php-Ender-Documentation/APPLICATIONS.md) · [Validation alpha.16](../../Php-Ender-Documentation/VALIDATION-ALPHA16.md).

## Recettes et développement

Le moteur ender/recipes est installé parmi les dépendances de développement. Utiliser recipes:list, recipes:plan, recipes:apply et recipes:remove ; voir [le guide](../../Php-Ender-Documentation/RECIPES.md).

DevTool est activé pour le développement local. Son interface et sa barre utilisent **OdysseyTE**. L'historique est accessible à /_devtool sur le serveur de cette application. [Fonctions et limites](../../Php-Ender-Documentation/DEVTOOL.md).

## Contrôleurs

Cette application utilise AbstractController de FrameworkBundle. Render passe par OdysseyTE ; les services métier restent injectés par le constructeur. Les définitions correspondantes restent dans le stockage de configuration choisi.

## Profil SQL structuré préparé

Pour une **nouvelle installation** avec les sources Ender courantes, préparer l’environnement depuis `.env.tables.example` puis importer `resources/configuration.tables.initial.json`. Le mode est une base commune par défaut; l’ancien environnement et le modèle historique restent conservés. Pour une base existante, exporter sa configuration et préparer sa conversion au lieu d’importer ce modèle. La fabrique de types/middlewares Doctrine reste en code et utilise le profil protégé.

`tests/database.php --tables` valide dans une base jetable le cycle configuration, migrations, ORM/GsId, HTTP et descente. Le runner `Php-Ender-QualityAssurance/tools/test-configuration.ps1 -DemosOnly` fournit les coordonnées temporaires et teste les deux runtimes configurés. [Guide](../../Php-Ender-Documentation/CONFIGURATION-SQL.md).
