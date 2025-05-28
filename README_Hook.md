# Classe Hook - Générateur de templates de hooks Smarty

## Description

La classe `Hook` fait partie du système de scaffold PrestaShop v1.7.7.8_9 et est responsable de la génération automatique des templates Smarty pour les hooks des modules PrestaShop. Cette classe génère un template pour chaque hook défini dans la configuration du module.

## Fonctionnalités

Cette classe génère automatiquement :

1. **Template de hook** (`{hook}.tpl`) - Un fichier template par hook défini

## Structure des fichiers générés

```
views/templates/hook/
├── {hook1}.tpl
├── {hook2}.tpl
└── {hookN}.tpl
```

## Fichiers stubs utilisés

La classe utilise le fichier stub suivant :

- `prestashop-stubs/1.7.7.8_9/views/templates/hook/hook-name.stub`

## Variables de remplacement

### Variables de base (tous les fichiers)
- `AuthorName` - Nom de l'auteur (première lettre en majuscule)
- `ModuleName` - Nom du module (première lettre en majuscule)
- `moduleName` - Nom du module (en minuscules)
- `moduleNameCamelCase` - Nom du module en camelCase

### Variables spécifiques aux hooks
- `HookName` - Nom du hook (première lettre en majuscule)
- `hookName` - Nom du hook (en minuscules)
- `hookNameCamelCase` - Nom du hook en camelCase
- `hookNameSnakeCase` - Nom du hook en snake_case
- `isCustomHook` - Booléen indiquant si c'est un hook personnalisé
- `hookDisplayName` - Nom d'affichage formaté du hook

### Variables spécifiques aux entités (si liées)
- `EntityName` - Nom de l'entité (première lettre en majuscule)
- `entityName` - Nom de l'entité (en minuscules)
- `entityNameCamelCase` - Nom de l'entité en camelCase
- `entityNameSnakeCase` - Nom de l'entité en snake_case
- `entity_name` - Nom de l'entité en snake_case

### Variables de contenu
- `entityFields` - Liste des champs de l'entité (format array)
- `entityFieldsDisplay` - HTML généré pour l'affichage des champs

## Conditions de génération

### Conditions disponibles pour les stubs
- `isCustomHook` - Le hook est personnalisé (`isCustom: true`)
- `hasEntity` - Le hook est lié à une entité
- `displayEntity` - Le hook doit afficher l'entité (`displayEntity: true`)
- `hasImage` - L'entité liée a des champs image
- `hasMultilang` - L'entité liée a des champs multilingues
- `hasPosition` - L'entité liée a un champ position
- `hasActive` - L'entité liée a un champ active
- `hasDescription` - L'entité liée a un champ description/content
- `hasTitle` - L'entité liée a un champ title/name
- `hasDate` - L'entité liée a des champs de type date
- `isDisplayHook` - Le hook commence par "display"
- `isActionHook` - Le hook commence par "action"

## Types de hooks supportés

### Hooks d'affichage (`display*`)
- **Fonction** : Affichent du contenu HTML
- **Template** : Génère du HTML avec CSS et JavaScript intégrés
- **Exemples** : `displayHeader`, `displayFooter`, `displayHome`

### Hooks d'action (`action*`)
- **Fonction** : Exécutent des actions sans affichage
- **Template** : Génère des variables et traitements de données
- **Exemples** : `actionAuthentication`, `actionCart`, `actionOrder`

## Configuration des hooks

### Structure dans la requête
```json
{
  "hooks": [
    {
      "id": "hook1",
      "name": "displayHome",
      "isCustom": false,
      "displayEntity": true,
      "entityId": "product_entity_id"
    },
    {
      "id": "hook2",
      "name": "myCustomHook",
      "isCustom": true,
      "displayEntity": false,
      "entityId": null
    }
  ]
}
```

### Propriétés des hooks
- `name` - Nom du hook (requis)
- `isCustom` - Hook personnalisé (optionnel, défaut: false)
- `displayEntity` - Afficher l'entité liée (optionnel, défaut: false)
- `entityId` - ID de l'entité liée (optionnel)

## Template généré

### Structure du template
Le template généré inclut :

1. **En-tête de documentation** avec métadonnées
2. **Logique conditionnelle** pour hooks d'affichage vs action
3. **Affichage d'entité** si liée et configurée
4. **CSS intégré** pour le styling
5. **JavaScript intégré** pour l'interactivité
6. **Hooks d'extension** pour la personnalisation

### Fonctionnalités pour hooks d'affichage

#### Avec entité liée
- Titre et description de l'entité
- Affichage conditionnel des images
- Champs dynamiques formatés
- Métadonnées (dates, statuts)
- Actions personnalisables

#### Sans entité
- Message d'information du hook
- Contenu personnalisé selon le type (custom/standard)
- Structure extensible

### Fonctionnalités pour hooks d'action
- Variables de données structurées
- Traitement conditionnel selon l'entité
- Pas d'affichage HTML (conforme aux bonnes pratiques)

## Intégration

La classe a été ajoutée au tableau `$_scaffold` dans `app/Prestashop/Scaffold/V1778_9/Main.php` :

```php
use App\Prestashop\Scaffold\V1778_9\Module\Views\Templates\Hook as TemplateHook;

private $_scaffold = [
    // ... autres classes
    TemplateHook::class,
];
```

## Exemple d'utilisation

### Configuration
```json
{
  "hooks": [
    {
      "id": "h1",
      "name": "displayHome",
      "isCustom": false,
      "displayEntity": true,
      "entityId": "product_id"
    },
    {
      "id": "h2",
      "name": "actionProductSave",
      "isCustom": false,
      "displayEntity": false,
      "entityId": null
    }
  ]
}
```

### Fichiers générés
```
views/templates/hook/
├── displayhome.tpl      (hook d'affichage avec entité)
└── actionproductsave.tpl (hook d'action)
```

## Bonnes pratiques intégrées

### Sécurité
- Échappement automatique des données (`escape:'htmlall':'UTF-8'`)
- Protection XSS sur tous les champs
- Validation des paramètres

### Performance
- CSS et JavaScript intégrés pour éviter les requêtes supplémentaires
- Chargement conditionnel selon le type de hook
- Structure HTML optimisée

### Maintenabilité
- Code modulaire et extensible
- Commentaires détaillés dans les templates
- Hooks d'extension pour la personnalisation

### Conformité PrestaShop
- Respect des conventions de nommage
- Utilisation des helpers Smarty standard
- Intégration avec le système de traduction

## Détection intelligente

### Types de hooks
- **Automatique** : Détection par préfixe (`display*`, `action*`)
- **Personnalisés** : Marquage explicite via `isCustom`

### Entités liées
- **Conditionnelle** : Seulement si `displayEntity: true` et `entityId` fourni
- **Intelligente** : Détection des champs spéciaux (image, titre, etc.)

### Formatage des noms
- **Display Name** : Conversion automatique (`displayHome` → "Display Home")
- **CSS Classes** : Génération de classes CSS cohérentes
- **Variables** : Formats multiples (camelCase, snake_case, etc.)

## Destination des fichiers

Tous les fichiers sont générés dans :
`storage/modules/{nom_du_module}/views/templates/hook/`

La classe `Hook` est automatiquement appelée lors de la génération d'un module avec des hooks définis. 