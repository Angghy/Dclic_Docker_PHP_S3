# Retour d'expérience

**Ce qui a été réalisé.** J'ai conteneurisé une petite application PHP avec Apache, puis je l'ai livrée en deux versions, 1.0.0 et 1.1.0. Le service est lancé avec Docker Compose et contrôlé par un healthcheck.

**Ce que j'ai compris.** Une image est un modèle figé, alors qu'un conteneur est une instance que l'on peut supprimer et recréer. L'exercice avec Alpine le montre bien : curl, installé dans le conteneur, n'est jamais ajouté à l'image. J'ai aussi vu la différence entre COPY et le bind mount. Le bind mount affiche une modification immédiatement, ce qui est pratique pour développer. COPY fige le code dans l'image, ce qui convient à la livraison.

**Le point de vigilance.** Le rollback demande de l'attention. Si l'on ajoute `--build` en revenant à la version 1.0.0, Docker reconstruit cette image avec le code actuel. Le tag indique alors 1.0.0, mais le contenu est celui de la 1.1.0. Il faut donc relancer Compose sans `--build` et vérifier l'image exécutée avec `docker inspect`.

**Ce que j'en retiens.** Des tags précis sont indispensables pour savoir ce qui tourne et revenir en arrière. Le healthcheck confirme que l'application répond, et pas seulement que le conteneur est démarré. Enfin, le fichier `.env` reste hors du dépôt.

**À améliorer.** La prochaine étape serait d'automatiser la construction, le test de `/health.php` et la publication des images à chaque tag Git.
