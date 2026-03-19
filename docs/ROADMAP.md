# PrestaShop Module Generator — Roadmap stratégique

## Vision

Transformer le générateur de modules PrestaShop d'un "outil jetable" en une **plateforme avec mémoire** : historique, templates, collaboration, et intelligence.

---

## Sprint 1 — Dashboard + Historique + Import/Export (P0)

### 1. Historique de génération côté serveur
- Table `generated_modules` avec config JSON, taille ZIP, user_id
- Sauvegarde automatique à chaque génération
- API CRUD pour l'historique (index, show, regenerate, destroy)

### 2. Dashboard utilisateur
- Statistiques : total modules, ce mois-ci, template favori
- Derniers modules générés avec actions (re-download, charger, supprimer)
- Configs locales (Zustand/localStorage) visibles depuis le dashboard

### 3. Import/Export de configurations
- Export JSON de la config courante
- Import avec validation Zod + drag & drop
- Actions dans la command palette (Cmd+K)
- Partage par URL (base64 compressé)

---

## Sprint 2 — Templates + Multi-version (P0)

### 4. Bibliothèque de templates enrichie
- Templates catégorisés (e-commerce, blog, API, multi-tenant)
- Preview des fichiers générés avant application
- Système de favoris et notation

### 5. Support PrestaShop 8 + 9 unifié
- Scaffold V8 et V9 avec différences clairement documentées
- Toggle de version dans l'UI avec preview des différences
- Migration guide intégré

---

## Sprint 3 — Qualité + DX (P1)

### 6. Validation en temps réel avancée
- Vérification des noms de hooks contre la base PS officielle
- Détection de conflits de nommage inter-modules
- Suggestions automatiques basées sur les conventions PS

### 7. Preview de code en direct
- Afficher le code généré en temps réel pendant la configuration
- Syntax highlighting pour PHP, Twig, YAML, JS
- Diff view quand on change un paramètre

### 8. Tests générés automatiquement
- Générer des tests PHPUnit/Pest pour chaque module
- Tests d'installation/désinstallation
- Tests des hooks et controllers

---

## Sprint 4 — Collaboration (P1)

### 9. Partage de configurations
- URLs de partage avec configs encodées
- Galerie publique de configurations communautaires
- Fork et modification de configs partagées

### 10. Comptes utilisateurs enrichis
- Profil avec modules générés
- Favoris et collections
- Notifications de mise à jour des templates

---

## Sprint 5 — Intelligence (P2)

### 11. Assistant IA contextuel
- Suggestions de hooks basées sur la description du module
- Auto-complétion des entités depuis une description naturelle
- Revue de la config avant génération

### 12. Analyse de modules existants
- Upload d'un module PS existant → extraction de la config
- Reverse engineering de la structure
- Suggestion d'améliorations

---

## Sprint 6 — Écosystème (P2)

### 13. Marketplace de templates
- Templates créés par la communauté
- Système de review et notation
- Monétisation optionnelle

### 14. Intégration CI/CD
- Webhook pour régénérer un module quand sa config change
- GitHub Action pour générer depuis un fichier JSON
- Versionning des configs

### 15. Multi-format d'export
- Export comme module PS classique (ZIP)
- Export comme projet Composer
- Export comme module Symfony bundle

---

## Sprint 7 — Performance + Scale (P3)

### 16. Génération asynchrone
- Queue Laravel pour les gros modules
- Notification quand le module est prêt
- Téléchargement différé

### 17. Cache intelligent
- Cache des stubs compilés
- Invalidation fine par version PS
- Pre-warming des templates populaires

---

## Priorités

| Priorité | Fonctionnalités | Sprint |
|----------|----------------|--------|
| **P0** | Historique, Dashboard, Import/Export, Templates, Multi-version | 1-2 |
| **P1** | Validation avancée, Preview code, Tests auto, Collaboration | 3-4 |
| **P2** | IA, Analyse modules, Marketplace, CI/CD, Multi-export | 5-6 |
| **P3** | Async, Cache | 7 |
