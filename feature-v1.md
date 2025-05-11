# Générateur de modules prestashop v1

## Description
Ce générateur permet de générer des modules prestashop pour les version 1.7.8 et 9.0.1. 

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
│   ├── Controller/
│   │   └── ModuleNameAdminController.php
│   ├── Entity/
│   │   └── EntityName.php
│   │   └── EntityNameLang.php
│   ├── Hook/
│   │   └── AbstractHook.php
│   │   └── HookName.php
│   ├── Install/
│   │   └── Database.php
│   │   └── Install.php
│   ├── Repository/
│   │   └── EntityNameRepository.php
│   └── HookDispatcher.yml
├── views/
│   └── assets/
│       └── js/
│           └── app.js
│       └── css/
│           └── app.css
│   └── templates/
│       └── front/
│           └── entity-name.tpl
│       └── admin/
│           └── entity-name.tpl
│       └── hook/
│           └── hook-name.tpl
└── README.md

## Features
- Génération d'un module de base prestashop
- Ajout des hooks automatiquement
- Ajout des entités (sans les propriétés)
- Ajout d'un controller en admin (avec juste la méthode index)
- Ajout d'un controller en front (avec juste la méthode pour afficher un hello world)
- Ajout d'un template en admin (hello world)
- Ajout d'un template en front (hello world)
- Ajout d'un fichier de configuration admin et front
- Ajout d'un fichier de configuration de routes
- Ajout d'un répository lier à l'entité