<div align="center">

# 🌐 ALOUS FRANCE

**Application web & espace client d’ALОUS FRANCE : présentation des services numériques, actualités, générateur de devis et gestion de compte.**

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4)
![Base de données](https://img.shields.io/badge/base%20de%20donn%C3%A9es-MySQL-4479A1)
![Interface](https://img.shields.io/badge/interface-responsive-278B73)
![Licence](https://img.shields.io/badge/licence-propri%C3%A9taire-lightgrey)

![Capture du site ALOUS FRANCE](www/db/content/image/projects/image.png)

</div>

---

## Sommaire

- [Présentation](#présentation)
- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Démarrage et configuration](#démarrage-et-configuration)
- [Parcours et architecture](#parcours-et-architecture)
- [Structure du dépôt](#structure-du-dépôt)
- [Déploiement](#déploiement)
- [Auteur et licence](#auteur-et-licence)

## Présentation

ALОUS FRANCE est un site web d’entreprise qui présente ses services et ses réalisations, publie des actualités et propose un espace client. Les visiteurs peuvent consulter les pages publiques et demander un devis; les utilisateurs inscrits peuvent gérer leur compte et leurs demandes. Le dépôt contient le code du site dans `www/` et un dossier `archives/` à la racine pour les fichiers associés aux commandes.

## Fonctionnalités

- Présenter l’entreprise, ses services, ses projets et son équipe.
- Publier des actualités, articles, documents et informations légales.
- Créer un compte et se connecter avec vérification Cloudflare Turnstile.
- Gérer les informations personnelles et celles de l’entreprise depuis l’espace utilisateur.
- Préparer et consulter des demandes de devis, leurs options, leur statut et les fichiers associés.
- Envoyer les courriels de réinitialisation de mot de passe via SMTP avec PHPMailer.
- Télécharger le fichier associé à la commande active après vérification de la session.
- Proposer un plan du site, un flux robots/sitemap et des pages d’erreur dédiées.

## Stack technique

| Partie | Technologies et rôle |
| --- | --- |
| Serveur | PHP, avec `www/index.php` comme contrôleur frontal et rendu des pages côté serveur. |
| Base de données | MySQL via PDO; requêtes préparées pour les opérations sur les utilisateurs, devis et commandes. |
| Sessions | Sessions PHP avec cookies `HttpOnly`, mode strict et politique `SameSite=Strict`. |
| Interface | HTML, CSS et JavaScript natifs, avec navigation partiellement chargée par `fetch` et historique du navigateur. |
| Bibliothèques front-end | jQuery 3.6.0, lozad, Font Awesome 6.2.0, Google Fonts et Material Symbols chargés depuis des CDN. |
| Courriel | PHPMailer inclus dans `www/tools/PHPMailer/`, configuré pour un serveur SMTP. |
| Protection anti-robot | Cloudflare Turnstile, avec validation serveur via cURL. |
| Persistance navigateur | `localStorage` pour certaines préférences d’affichage et le consentement aux cookies. |
| Serveur web | Configuration `.htaccess` prévue pour Apache : HTTPS, URLs sans extension et pages d’erreur. |

Le dépôt ne fournit pas de gestionnaire de dépendances pour l’application principale. La bibliothèque PHPMailer est embarquée dans `www/tools/PHPMailer/`. La base MySQL et les paramètres d’accès doivent être fournis par l’environnement de déploiement.

## Démarrage et configuration

### Prérequis

- PHP avec PDO et le pilote MySQL (`pdo_mysql`) activés.
- Une base MySQL configurée avec les tables utilisées par le site (`users`, `orders` et `devis`). Le schéma n’est pas défini ni initialisé automatiquement par les fichiers suivis dans ce dépôt.
- Un serveur SMTP pour l’envoi des courriels.
- Un compte/site Cloudflare Turnstile avec ses clés de site et secrète.
- Apache avec `mod_rewrite` et la prise en charge des fichiers `.htaccess`, ou une configuration équivalente du serveur web.

### Configuration requise

Le dépôt contient `www/config/database.php`, `www/config/smtp.php` et `www/config/cloudflares.php` avec des valeurs de remplacement. Renseignez les paramètres de connexion à MySQL, SMTP et Turnstile dans l’environnement de déploiement avant d’utiliser les fonctions correspondantes. Ne publiez pas de vrais mots de passe ni de clés secrètes dans Git.

### Lancer en local

Depuis la racine du dépôt, vous pouvez servir le répertoire web avec le serveur PHP intégré :

```sh
php -S 127.0.0.1:8000 -t www
```

Ouvrez <http://127.0.0.1:8000>. Le serveur intégré sert les fichiers PHP, mais ne reproduit pas automatiquement les règles Apache de `www/.htaccess`. La base MySQL, l’envoi SMTP et la vérification Turnstile nécessitent une configuration valide; l’image et les autres ressources statiques restent consultables sans ces services.

## Parcours et architecture

`www/index.php` sélectionne une page à partir du paramètre `page`, démarre la session, charge la connexion à la base et les composants partagés, traite plusieurs actions de formulaire puis inclut le contenu demandé depuis `www/db/html/`. Les pages reconnues sont `home`, `estimate`, `works`, `developers`, `news`, `services`, `user`, `forgot` et `reset`; les autres renvoient vers la page 404.

Les opérations d’authentification en AJAX sont déléguées à `www/config/components/login.php`, qui renvoie du JSON. Les fonctions communes, dont l’enregistrement d’un devis, sont regroupées dans `fonctions.php`. Les formulaires et pages de contenu se trouvent dans `db/html/`; les scripts les chargent ou gèrent leurs interactions côté navigateur. `download.php` contrôle la session et la commande avant de lire un fichier dans `../archives/`.

### Pages et routes principales

| URL | Contenu |
| --- | --- |
| `/` ou `/index?page=home` | Accueil et présentation |
| `/index?page=services` | Services et options |
| `/index?page=works` | Réalisations |
| `/index?page=developers` | Équipe de développement |
| `/index?page=news` | Actualités |
| `/index?page=estimate` | Formulaire de demande de devis |
| `/index?page=user` | Connexion, inscription et espace utilisateur |
| `/index?page=forgot` / `/index?page=reset` | Réinitialisation du mot de passe |
| `/documents` | Documents, articles, textes légaux, FAQ et plan du site |

Les URLs sans extension reposent sur les règles Apache et les routes définies dans le site. Leur fonctionnement local peut nécessiter d’utiliser les chemins `.php` correspondants ou de configurer des règles équivalentes.

## Structure du dépôt

```text
.
├── archives/                       # Fichiers téléchargeables associés aux commandes
├── www/                            # Racine web à publier
│   ├── config/
│   │   ├── components/
│   │   │   ├── login.php           # Inscription et connexion en réponse JSON
│   │   │   └── fonctions.php       # Fonctions partagées, dont sauvegarde de devis
│   │   ├── cloudflares.php         # Configuration Turnstile
│   │   ├── database.php            # Connexion MySQL via PDO
│   │   └── smtp.php                # Configuration SMTP
│   ├── db/
│   │   ├── css/                    # Styles communs, pages et composants
│   │   ├── html/                   # Pages PHP, articles et fragments de contenu
│   │   ├── js/                     # Navigation, formulaires, recherche et affichage
│   │   └── content/                # Images, documents et ressources du site
│   ├── error/                      # Pages d’erreur HTTP
│   ├── profil/                     # Page de profil publique
│   ├── src/                        # Logo et widgets intégrés
│   ├── tools/PHPMailer/            # Bibliothèque d’envoi de courriels embarquée
│   ├── documents.php               # Page de documents et contenus éditoriaux
│   ├── download.php                # Téléchargement contrôlé des fichiers de commande
│   ├── index.php                   # Contrôleur frontal et gabarit principal
│   ├── robots.txt                  # Directives pour les robots d’indexation
│   └── sitemap.xml                 # Plan des URLs publiques
├── .gitignore                      # Exclusions Git du dépôt
├── license.md                      # Conditions de consultation du dépôt
└── README.md                       # Ce document
```

## Déploiement

Configurez la racine publique du domaine sur `www/`. Le répertoire `archives/` se trouve en dehors de cette racine et est utilisé par `download.php`; conservez cette disposition pour que les fichiers ne soient pas accessibles directement par URL. Configurez MySQL, SMTP et Turnstile, puis vérifiez les permissions nécessaires au serveur PHP.

Le fichier `www/.htaccess` définit les redirections HTTPS, des alias vers des ressources publiques, la réécriture des URLs sans extension et les pages d’erreur. Adaptez les règles au serveur cible; elles nécessitent Apache et `mod_rewrite`.

## Auteur et licence

**RIBOTE--MORAL Noa** — [Portfolio](https://noaribote.fr) · [GitHub](https://github.com/noaribote) · [LinkedIn](https://www.linkedin.com/in/ribote-noa)

Le dépôt est soumis à une licence propriétaire avec droits réservés. Le fichier [license.md](license.md) autorise uniquement la consultation et la lecture; toute utilisation, exécution, modification, redistribution ou création d’œuvre dérivée nécessite une autorisation écrite préalable. La bibliothèque PHPMailer embarquée dispose de sa propre licence, consultable dans [www/tools/PHPMailer/LICENSE](www/tools/PHPMailer/LICENSE).
