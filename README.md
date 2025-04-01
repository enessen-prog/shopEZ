# Shopez - Application de Comparaison de Prix

## Présentation

Shopez est une application web qui permet aux utilisateurs 
de comparer les prix des produits entre différents magasins. 
Les utilisateurs peuvent consulter les articles disponibles, 
créer des listes d'achat et voir les prix proposés dans 
différentes enseignes.

## Installation et configuration

### Prérequis
- PHP 8.0 ou supérieur
- Composer
- Symfony CLI
- MySQL/MariaDB
- npm (Node Package Manager)

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone https://forge.univ-lyon1.fr/p2308770/shopez.git
   cd shopez

2. **Installer les dépendances PHP**
   ```bash
   composer install

3. **Installer les dépendances JavaScript**
   ```bash
   npm install

4. **Créer la base de données**
   ```bash
   php bin/console doctrine:database:create

5. **Créer le fichier de migration**
   ```bash
   php bin/console doctrine:migrations:diff
   
6. **Migrer la structure de la base de donnée**
   ```bash
   php bin/console doctrine:migrations:migrate

7. **Charger les fixtures (données de démonstration)**
   ```bash
   php bin/console doctrine:fixtures:load

8. **Lancer le serveur**
   ```bash
   php -S localhost:8000 -t public

9. **Sur un autre terminal, compiler le projet**
   ```bash
   npm run watch
   
10. **Accéder à l'application**
    Ouvrez votre navigateur et accédez à `http://localhost:8000`.

## Utilisateurs de démonstration

L'application est livrée avec plusieurs comptes utilisateurs pré-configurés:

| Pseudo           | Email                | Mot de passe   | Rôle  |
|------------------|----------------------|----------------|-------|
| Admin            | minh@ad.fr           | AdminShopez69  | ADMIN |
| MurielleRobuchon | murielle@robuchon.fr | 123456789      | USER  |
| Ernestin         | ernestin@testin.fr   | 123456789      | USER  |
| Stephane         | stephane@robuchon.fr | 123456789      | USER  |

Vous pouvez utiliser ces comptes pour tester les différentes fonctionnalités de l'application.