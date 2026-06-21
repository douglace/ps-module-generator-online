# Lessons

## 2026-06-21 — Génération de module en prod : 419 puis 500 (casse de fichier) puis 500 (proc_open composer)

**Symptôme** : sur le site déployé, cliquer « Générer » échouait en chaîne — d'abord `POST /prestashop-generator/generate → 419`, puis `500` (stub introuvable), puis `500` (`proc_open`).

**Cause** : trois bugs distincts, tous invisibles en dev macOS.
1. **419 (CSRF)** : aucune config axios globale (`axios.defaults` jamais défini). L'envoi automatique du cookie `XSRF-TOKEN` par axios 1.9 ne se déclenchait pas derrière Cloudflare → les `axios.post` partaient **sans token** → `TokenMismatch` (419).
2. **500 (stub manquant)** : le code lit `stubs/9/src/Install/installer.stub` (minuscule) mais le fichier versionné était `Installer.stub` (majuscule). **macOS est insensible à la casse → marche en dev ; Linux est sensible → fichier introuvable en prod.** Idem `Database.stub`.
3. **500 (proc_open)** : `installComposerDependencies()` lance `proc_open(['composer', ...])`, mais `composer` n'est pas dans le PATH de PHP-FPM → `posix_spawn() failed: No such file or directory`. Ce **warning PHP est converti en exception** par Laravel → 500, alors que l'étape devrait être best-effort.

**Correction** :
- CSRF : `resources/js/standalone-generator.tsx` — `axios.defaults.headers.common['X-CSRF-TOKEN']` depuis `<meta name="csrf-token">` + `axios.defaults.withXSRFToken = true`.
- Casse : `git mv` des 4 stubs `Installer.stub`/`Database.stub` → minuscule (v8 + v9). Renommage en 2 étapes (tmp) à cause de macOS case-insensitive.
- proc_open : `ModuleGenerator.php` — `@proc_open(...)` (le `@` empêche la conversion warning→exception) + le garde `is_resource()` existant rend l'étape best-effort.

**Pour la prochaine fois** : « marche en dev mais 500 en prod sur un fichier » → **soupçonner la casse** (macOS vs Linux) avant tout. « 419 sur un POST axios Laravel » → vérifier que l'en-tête CSRF est bien envoyé (pas d'`axios.defaults`). « proc_open posix_spawn No such file or directory » → binaire absent du PATH FPM ; rendre l'appel best-effort avec `@`. Un warning PHP non supprimé = 500 en prod (Laravel transforme les warnings en `ErrorException`).


## 2026-06-19 — Déploiement Virtualmin : 500 « No application encryption key » masqué par un log non inscriptible

**Symptôme** : après mise en place de la connexion DB, la page renvoyait `500 Server Error` **sans aucune ligne dans `storage/logs/laravel.log`**. En activant `APP_DEBUG=true`, la réponse révélait : `exception occurred while attempting to log: The stream or file ".../storage/logs/laravel.log" could not be opened in append mode: Permission denied`. Une fois ce point corrigé, la vraie erreur apparaissait : `No application encryption key has been specified`.

**Cause** : double piège en cascade.
1. En lançant des commandes `php artisan ...` **en SSH en tant que `vexi`** (le compte de déploiement), les fichiers `storage/logs/laravel.log` et `bootstrap/cache/*` ont été (re)créés avec le propriétaire `vexi:vexi`. Or **PHP-FPM tourne en tant que `ps-generator`** (l'utilisateur du virtual server). FPM ne pouvait donc plus écrire dans `storage/logs` → exception au moment de logguer, qui **masquait l'erreur réelle** et produisait un 500 « muet » (rien dans le log, justement parce que le log était inaccessible).
2. L'erreur réelle masquée : `APP_KEY` vide. Lors d'une réécriture du `.env`, la préservation de `APP_KEY` via `KEY=$(grep ^APP_KEY= .env)` avait capturé une ligne vide.

**Correction** :
- `sudo chown -R ps-generator:ps-generator storage bootstrap/cache` (rendre les fichiers à l'utilisateur FPM).
- Régénérer la clé **en tant que `ps-generator`** : `sudo -u ps-generator bash -c 'cd .../public_html && php artisan key:generate --force'` (et non en tant que `vexi`, sinon on recrée des fichiers `vexi`).
- Le `change_permission.sh` du déploiement fait déjà ce `chown` après rsync ; le problème ne venait que des commandes manuelles lancées en `vexi`.

**Pour la prochaine fois** : « 500 sans ligne de log », « could not be opened in append mode », « Permission denied storage/logs ». Toujours exécuter les commandes artisan **en tant que l'utilisateur FPM du virtual server** (`sudo -u ps-generator`), jamais en `vexi`. Un 500 sans log = soupçonner d'abord les permissions de `storage/`.

## 2026-06-19 — PostgreSQL Virtualmin : le login a un tiret (`ps-generator`) mais le nom de base a un underscore (`ps_generator`)

**Symptôme** : `SQLSTATE[08006] FATAL: password authentication failed for user "ps_generator"` malgré le bon mot de passe. En `sudo -u postgres psql`, `ALTER USER ps_generator ...` renvoyait `role "ps_generator" does not exist`.

**Cause** : Virtualmin crée le **rôle de login** PostgreSQL avec le nom système du virtual server, **tiret compris** (`ps-generator`), mais le **nom de la base** ne peut pas contenir de tiret donc il est converti en underscore (`ps_generator`). On avait donc mis `DB_USERNAME=ps_generator` (underscore) au lieu de `ps-generator` (tiret). Piège supplémentaire : avec l'auth `md5/scram`, PostgreSQL renvoie « password authentication failed » même quand c'est en réalité le **rôle qui n'existe pas** — le message ne distingue pas les deux cas.

**Correction** : `.env` → `DB_USERNAME=ps-generator` (tiret), `DB_DATABASE=ps_generator` (underscore). Vérifier les noms réels via `sudo -u postgres psql -tAc "SELECT rolname FROM pg_roles"` et `... pg_database`.

**Pour la prochaine fois** : « password authentication failed » Virtualmin + PostgreSQL → vérifier d'abord que le **rôle existe** (tiret vs underscore) avant de soupçonner le mot de passe. Login = nom système (tiret), base = nom converti (underscore).

## 2026-06-19 — Changement de `.env` sans effet : OPcache de PHP-FPM sert l'ancien `config.php` caché

**Symptôme** : après avoir corrigé `DB_CONNECTION` (sqlite → pgsql) dans `.env` et lancé `php artisan optimize`, le web continuait d'afficher l'erreur SQLite, alors que `php artisan db:show` (CLI) se connectait correctement en PostgreSQL.

**Cause** : un premier `php artisan optimize` avait mis la config **en cache** (`bootstrap/cache/config.php`) figée sur SQLite. Le CLI relit `.env` mais le **process PHP-FPM** garde l'ancien `config.php` compilé en **OPcache**. Modifier `.env` ne suffit pas : il faut purger le cache de config ET recharger FPM.

**Correction** : `php artisan optimize:clear` (supprime `bootstrap/cache/config.php`) puis `sudo systemctl reload php8.4-fpm` (purge OPcache). Identifier la bonne version FPM via le pool du domaine : `grep -rl <socket> /etc/php/*/fpm/pool.d/`.

**Pour la prochaine fois** : « CLI marche mais le web garde l'ancienne config », « .env modifié sans effet en prod ». Réflexe : `optimize:clear` + `reload phpX.Y-fpm`. Le pool FPM du domaine Virtualmin est dans `/etc/php/<version>/fpm/pool.d/<socket>.conf`.

## 2026-06-19 — CI/CD : `ERR_PNPM_OUTDATED_LOCKFILE` alors que le projet est maintenu en npm

**Symptôme** : le job de déploiement échouait sur `pnpm install --frozen-lockfile` : `pnpm-lock.yaml is not up to date with package.json` (paquets `@dnd-kit/*` manquants).

**Cause** : le workflow avait été copié depuis un autre projet (jcstore) qui utilise **pnpm**, mais ce projet est maintenu en **npm** : `package-lock.json` était à jour (contenait `@dnd-kit`), tandis que `pnpm-lock.yaml` traînait, périmé, jamais régénéré. Deux lockfiles concurrents = incohérence garantie.

**Correction** : workflow repassé en `npm ci`, et **suppression de `pnpm-lock.yaml`** pour éliminer toute ambiguïté (rien dans Docker/Makefile ne référençait pnpm).

**Pour la prochaine fois** : ne jamais laisser deux lockfiles (`package-lock.json` + `pnpm-lock.yaml`). En cas de copie de workflow inter-projets, vérifier le gestionnaire de paquets réellement utilisé.
