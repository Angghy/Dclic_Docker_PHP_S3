# Procédure de déploiement

Les commandes se lancent dans `docker-tp-php/`, une fois les deux images construites (voir README).

## 1. Déployer la version 1.1.0

```powershell
$env:APP_VERSION="1.1.0"
docker compose up -d
```

## 2. Vérifier

```powershell
docker compose ps
docker inspect tp-php-web-1 --format "{{.Config.Image}} | {{.Image}}"
Invoke-WebRequest http://localhost:8080 -UseBasicParsing
Invoke-WebRequest http://localhost:8080/info.php -UseBasicParsing
Invoke-RestMethod http://localhost:8080/health.php
```

Attendu : état `healthy`, image `mon-app-php:1.1.0`, `status = ok`.

## 3. Revenir à la version 1.0.0 (rollback)

```powershell
$env:APP_VERSION="1.0.0"
docker compose up -d
```

**Ne pas ajouter `--build`** : l'image 1.0.0 serait reconstruite avec le code actuel.
Refaire ensuite les vérifications de l'étape 2.

## 4. Diagnostiquer

| Problème | Commande |
|---|---|
| Le service ne répond pas | `docker compose ps` puis `docker compose logs --tail 30 web` |
| État `unhealthy` | `docker inspect tp-php-web-1 --format "{{json .State.Health}}"` |
| Port déjà utilisé | Changer `APP_PORT` dans `.env` |
| Mauvaise version affichée | `docker compose config` ; `$env:APP_VERSION` est prioritaire sur `.env` |

## 5. Publier

```powershell
$DockerUser = "<utilisateur>"
docker login --username $DockerUser
docker tag mon-app-php:1.0.0 "$DockerUser/mon-app-php:1.0.0"
docker tag mon-app-php:1.1.0 "$DockerUser/mon-app-php:1.1.0"
docker push "$DockerUser/mon-app-php:1.0.0"
docker push "$DockerUser/mon-app-php:1.1.0"
docker logout
```

## 6. Nettoyer

```powershell
docker compose down
docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
Remove-Item Env:APP_VERSION
```
