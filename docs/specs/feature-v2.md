# Générateur de modules prestashop v2

## Description
Ce générateur permet de générer des modules prestashop pour les version 1.7.8 et 9.0.1. avec toutes les fonctionnalités de la v1 et de nouvelle features.

## Scaffolding 

/ moduleName/
├── composer.json
├── moduleName.php
├── config/
│   └── admin/
│       └── services.yml
│   └── front/
│       └── services.yml
│   └── routes/
│       └── entity-defined.yml
│   └── common.yml
│   └── routes.yml
├── controllers/
│   └── front/
│       └── ModuleNameController.php
├── src/
│   ├── Command/
│   │   └── AbstractBulk{EntityName}Command.php
│   │   └── Abstract{EntityName}Command.php
│   │   └── Add{EntityName}Command.php
│   │   └── Delete{EntityName}Command.php
│   │   └── Edit{EntityName}Command.php
│   │   └── BulkDelete{EntityName}Command.php
│   │   └── {EntityName}CommandInterface.php
│   │   └── {EntityName}IdentifierCommandInterface.php
│   │   └── {EntityName}IdentifierCommandTrait.php
│   ├── CommandBuilder/
│   │   └── {EntityName}CommandBuilder.php
│   │   └── {EntityName}CommandBuilderInterface.php
│   ├── CommandHandler/
│   │   └── Add{EntityName}CommandHandler.php
│   │   └── Add{EntityName}CommandHandlerInterface.php
│   │   └── Delete{EntityName}CommandHandler.php
│   │   └── Delete{EntityName}CommandHandlerInterface.php
│   │   └── Edit{EntityName}CommandHandler.php
│   │   └── Edit{EntityName}CommandHandlerInterface.php
│   │   └── BulkDelete{EntityName}CommandHandler.php
│   │   └── BulkDelete{EntityName}CommandHandlerInterface.php
│   ├── Controller/
│   │   └── ModuleNameAdminController.php
│   ├── Entity/
│   │   └── EntityName.php
│   │   └── EntityNameLang.php
│   ├── Form/
│   │   └── DataHandler/
│   │       └── EntityNameFormDataHandler.php
│   │   └── Provider/
│   │       └── EntityNameFormDataProvider.php
│   │   └── Type/
│   │       └── EntityNameType.php
│   ├── Grid/
│   │   └── Data/
│   │       └── Factory/
│   │           └── {EntityName}GridDataFactory.php
│   │   └── Definition/
│   │       └── Factory/
│   │           └── {EntityName}DefinitionFactory.php
│   │   └── Filters/
│   │       └── {EntityName}Filters.php
│   │   └── Query/
│   │       └── {EntityName}QueryBuilder.php
│   ├── Query/
│   │   └── Get{EntityName}State.php
│   ├── QueryHandler/
│   │   └── Get{EntityName}StateHandler.php
│   │   └── Get{EntityName}StateHandlerInterface.php
│   ├── Hook/
│   │   └── AbstractHook.php
│   │   └── HookName.php
│   ├── Install/
│   │   └── Database.php
│   │   └── Install.php
│   ├── Repository/
│   │   └── EntityNameRepository.php
│   ├── ValueObject/
│   │   └── EntityNameId.php
│   └── HookDispatcher.yml
├── views/
│   └── assets/
│       └── js/
│           └── entity-name-grid.bundle.js
│           └── form.bundle.js
│       └── css/
│           └── entity-name.css
│   └── templates/
│       └── front/
│           └── entity-name.tpl
│       └── admin/
│           └── entity-name-list.html.twig
│           └── entity-name-create.html.twig
│           └── entity-name-form.html.twig
│       └── hook/
│           └── hook-name.tpl
└── README.md

## Features
- Toutes les fonctionnalités de la v1
- Définir les propriétés de l'entité et les types de l'entité
  - Ajouter un champ de type langue
  - Ajouter un champ de type texte
  - Ajouter un champ de type textarea
  - Ajouter un champ de type entier
  - Ajouter un champ de type décimal
  - Ajouter un champ de type date
  - Ajouter un champ de type booléen
  - Ajouter un champ de type textarea
- Associer un controller à une entité
- Definir un controller simple ou un controller crud lier à une entité
- Générer un controller crud avec les fonctionnalités suivantes :
    - Liste
    - Ajout
    - Modification
    - Suppression
