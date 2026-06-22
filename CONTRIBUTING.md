# Contribuer à PrestaShop Module Generator

Merci de votre intérêt ! Ce document décrit les règles à suivre pour contribuer.

## Modèle de branches

| Branche      | Rôle                                                         |
|--------------|-------------------------------------------------------------|
| `main`       | Production. **Protégée.** Déclenche le déploiement. Merge réservé au mainteneur. |
| `develop`    | Branche d'intégration. **Cible de toutes les Pull Requests.** |
| `feature/*`  | Vos branches de travail, créées depuis `develop`.           |

> ⚠️ **N'ouvrez jamais de Pull Request vers `main`.** Toute contribution se fait
> vers `develop`. Le passage de `develop` vers `main` (et donc le déploiement)
> est assuré **exclusivement par le mainteneur**.

## Flux de contribution

1. **Forkez** le dépôt et clonez votre fork.
2. Créez une branche depuis `develop` :
   `git checkout develop && git checkout -b feature/ma-fonctionnalite`
3. Développez, en respectant le style de code et en ajoutant des tests.
4. Vérifiez que tout passe (voir [Qualité](#qualité)).
5. Poussez votre branche et ouvrez une **Pull Request vers `develop`**.
6. Répondez aux retours de revue. Le mainteneur effectuera le merge.

## Convention de commits

Le projet suit les [Conventional Commits](https://www.conventionalcommits.org/) :

```
feat: ajoute la génération de contrôleurs front
fix: corrige la casse des stubs Install sous Linux
docs: complète le README d'installation
ci: ajuste le workflow de déploiement
refactor: extrait le CommandBuilder
test: couvre la génération multilangue
```

Types courants : `feat`, `fix`, `docs`, `ci`, `refactor`, `test`, `chore`.

## Qualité

Avant d'ouvrir une PR, assurez-vous que :

```bash
# PHP — formatage (Laravel Pint)
./vendor/bin/pint

# JS/TS — lint et formatage
npm run lint
npm run format:check

# Tests
php artisan test
```

Tout doit être **vert**. Une PR sans tests pertinents ou cassant la CI ne sera
pas mergée.

## Checklist de Pull Request

- [ ] La PR cible la branche `develop`.
- [ ] Les commits suivent la convention Conventional Commits.
- [ ] `pint`, `npm run lint` et les tests passent.
- [ ] Des tests couvrent le changement (si applicable).
- [ ] La documentation est mise à jour si nécessaire.
- [ ] **Aucun secret** (clé, token, mot de passe, `.env`) n'est inclus.

## Signaler un bug / proposer une fonctionnalité

Ouvrez une [issue](https://github.com/douglace/ps-module-generator-online/issues)
en utilisant le template approprié. Pour les **vulnérabilités de sécurité**,
suivez plutôt [SECURITY.md](SECURITY.md).

## Code de conduite

Toute participation au projet est régie par notre
[Code de conduite](CODE_OF_CONDUCT.md).
