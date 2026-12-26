# TP Docker PHP/Apache

Application PHP servie par Apache, livrée en deux versions : `1.0.0` et `1.1.0`.

| Page | Rôle |
|---|---|
| `/` | Accueil et version |
| `/info.php` | Informations non sensibles |
| `/health.php` | État du service (JSON) |

## Prérequis

Docker Desktop (moteur Linux / WSL 2), PowerShell et Git.

## Lancer (version 1.1.0)

```powershell
Copy-Item .env.example .env
docker compose up -d --build
docker compose ps
Invoke-RestMethod http://localhost:8080/health.php
```

Puis ouvrir http://localhost:8080. Si le port est pris, changer `APP_PORT` dans `.env`.

## Construire les deux images

Chaque image se construit depuis son tag Git.

```powershell
git checkout v1.0.0
docker build -t mon-app-php:1.0.0 .
git checkout v1.1.0
docker build -t mon-app-php:1.1.0 .
git checkout main
```

## Documentation

- [Procédure de déploiement](docs/procedure-deploiement.md) : mise à jour, rollback, diagnostic, nettoyage
- [Retour d'expérience](docs/retour-experience.md)
- Captures : dossier `preuves/`
