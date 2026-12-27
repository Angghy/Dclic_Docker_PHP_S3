# Retour d'expérience

J'ai conteneurisé une petite application PHP avec Apache et je l'ai livrée en deux versions, 1.0.0 et 1.1.0. Le service se lance avec Docker Compose et un healthcheck le contrôle.

J'ai compris qu'une image est un modèle figé et qu'un conteneur est une instance que l'on peut supprimer et recréer. Dans l'exercice avec Alpine, curl est installé dans le conteneur mais pas dans l'image. J'ai aussi vu la différence entre COPY et le bind mount. Avec le bind mount, une modification s'affiche tout de suite, c'est pratique pour développer. Avec COPY, le code est figé dans l'image, ce qui convient mieux à la livraison.

Je retiens qu'il faut des tags précis pour savoir quelle version tourne et pouvoir revenir en arrière. Le healthcheck permet de vérifier que l'application répond. Le fichier .env ne doit pas être mis dans le dépôt.
