# sae3a-base

# Installation 

Copié/collé dans le docker public_html

**un système de cache a été mit en place, il faut donc donner les droits d'accès à ce dossier**
Dans le conteneur lancé : exécutez ces deux commandes
```
docker exec -u root sae3a_web chown -R www-data:www-data /var/www/html/var
docker exec -u root sae3a_web chmod -R 775 /var/www/html/var
```
## Configuration du site en local

### Template Configuration BD
- nommage : ConfigurationBaseDeDonnees.ini dans src/Configuration   
```
nomHote = "162.38.222.142"
nomBaseDeDonnees = "iut"
port = "5673"
login = "<login>"
motDePasse = "<mot_de_passe>"
schema = "SAE3_Q1C"
```

### Configuration général du site
- nommage : ConfigApp.ini dans src/Configuration
```
; Doit correspondre au poivre utilisé lors de la création des mots de passe
; pour se connecter aux comptes existants (à récupérer auprès de nous,
; ou à définir librement si vous créez un nouveau compte sur une base vide).
poivre = "<poivre_equipe_ou_dev>""

; Mode debug (recharge le cache à chaque requête), false sur le webInfo
isDebug = true

; Chemins et URL de base
srcPath = "/src"
cacheDir = "/var/cache"
; eulement en local pour les mails
baseUrl = "http://localhost:8080"

; Routage et sécurité 
canAccessWithUri = false
routeSecurity = true
```
### Mail
l'application utilise Mailpit, il est associé au port suivant : 8025

## Lien du site 

https://webinfo.iutmontp.univ-montp2.fr/~ponczekfloresr

## users login & password
 * Par simplicité, tous les utilisateurs de test suivants ont le même mot de passe : AdminIut2026!
### Admin
 - Login : admin@etu.umontpellier.fr
### Alumni
 - login : sjuju34660@gmail.com (Julien Segura)
 - login : eau.feu@gmail.com (Eau Feu)
### Département 
 - login : departement@umontpellier.fr
### PREA
 - login : prea@umontpellier.fr

***Vous pouvez créer des utilisateurs depuis le compte Admin***

# Fonctionnalités techniques
## Routeurs 
- ``Routeur``
- ### Config interne
  le boolean dans la ConfigApp.ini, canAccessWithUri :
    - true : localhost::8080/{controleur}/{action} (exemple : localhost::8080/hub/index ou encore localhost::8080/{hub}/{utilisateur/profil/modifier?id=...})
    - false : façon vu en tp avec l'injection dans l'url du controleur et de l'action (localhost::8080/index.php?controlleur=hub&action=utilisateur/profil/modifier&id=...)
  ###
Le système de routage repose sur la reflection sur les attributs PHP se trouvant au dessus des méthodes des contrôleurs (fortement inspiré de SpringBoot pour les noms.. GetMapping, PostMapping, RouteMapping...)
 - vérifie si l'url saisite (GET) ou via un form (POST) existe, et si l'utilisateur connecté possède l'un des rôles autorisés et de même pour l'état
 - Met de cache, une seule fois, pour éviter de refaire la reflection sur toutes les routes à chaque requête.

## Forms
### Front
- Le Framework Bulma permet la vérification de certains champs avant de publier sur la route (email, password, non vide...).
### Back 
- Les attributs PHP font aussi les vérifications côté PHP, permettant d'hydraté le ``$_POST`` en un objet typé.

## Injection de dépendance
- Par reflection, les propriétés privées des contrôleurs de manière récursive sont injectés automatiquement (``ServiceLoader``) et sont stockées dans une map de singleton

## Permissions/Accès
- Les permissions sont gérées directements en back-end avec des ```RuleInterface```, qu'un manager (par injection d'une liste dans son constructeur) appliquera selon l'utilisateur et ce qu'il vise

# Fonctionnalités
 ## Authentification 
 - Connexion (par email et mot de passe)
 - A2F (reçoit un code sur la boîte mail, cookie)
 - Début de RGPD (form, valider)
 - Changement de mot de passe
 ## Annuaires
 - Annuaire des utilisateurs accessible seulement par l'admin (créer, supprimer, voir le profil, changé son état...)
 - Annuaire des candidatures accessible seulement par Admin, Préa, Département (valider, refuser, doublon, fusionner, filtré..), filtré d'office pour les comptes départements 
 ## Candidatures
 - Formulaire de candidature (créer, suivre par un token privé...)
 ## Profil
 - Voir son profil ou les profils des autres (les vérifications d'accès pour les profils ne sont pas encore définit)
 - Modifier un profil ou les profils des autres (les vérifications d'accès essentiels sont définit)

### Chemin possible selon l'utilisateur
- Compte Admin -> Connexion -> A2F(si jamais connecté sur ce navigateur) -> HUB -> un des Annuaires (actions) -> déconnexion 
- Compte Alumni -> Connexion -> A2F -> HUB -> mon profil (modifier) -> déconnexion
- Compte Invité -> Connexion(avec login et mot de passe reçu par mail) -> A2F -> Changement de mot de passe -> Rgpd -> hub...
- Compte Departement | PREA -> ... -> HUB -> Annuaires candidatures -> actions -> ...
- Compte Archivé | Suspendu -> Refus de connexion

### Bugs possibles | non prévus
- Redirection qui renvoie sur un erreur 404, lors de la modification d'un profil utilisateur (compte admin)
- Redirection qui renvoie sur une erreur 403, lors de la modification de son propre profil (compte alumni, prea, departement car la route de redirection est AdminOnly)
- Décalement du layout à l'affichage de la page de création d'un utilisateur (compte admin)
- Lien vers la modification de l'image de profil qui provoque une erreur 404

# Répartition de travail
 
### Julien (29%)
- Creation du Routeur
- Refactors pour respecter les principes SOLID
- Mise en place du Loader
- Ajout du systeme de mail
- Backend de la connexion/deconnexion et A2F
- Backend suivie de candidature
- Backend de l'affichage du profil
- L'admin peut ajouter/supprimer des comptes
- Mise en place d'un routeLoader
 
### Rachel (PO, 12%)
- Backend et UI de l'integration des droits RGPD
- Backend pour modifier les informations des comptes à travers le compte Admin

### Tiphaine (15%)
- Mise en place de la BD dans le projet
- Creation des tables et des triggers dans la BD (hormis a2f_tokens, alumni_parcours et verifier_a2f_trigger)
- Backend du changement de mot de passe
- Backend pour qu'un Alumni peut modifier les informations de son compte
- Mise en place des nonces (fonctionnalité pas encore terminée/utilisée)

### Matis (21%)
- Configuration de l'environnement Docker (Dockerfile, docker-compose avec PostgreSQL)
- Intégration de la charte graphique (charte.css, layouts, hub)
- Formulaire de candidature spontanée (sélection dynamique diplômes/parcours, page de suivi)
- Formulaire de connexion et blocage progressif anti brute-force
- Interface de révision des candidatures (recherche, filtres, tri, pagination, modales)
- Entité AlumniParcours et gestion complète des doublons (comparaison, fusion multi-départements, fiche distincte)

### Clément (13%)
- Initialisation technique du projet (.gitignore, .htaccess, autoloader PSR-4)
- Premières implémentations de Utilisateur et UtilisateurRepository
- Création de CookieService
- Interface de double authentification (a2f.php)
- Back-end de révision des candidatures (ControleurRevision, validation/refus individuel et groupé, création automatique du compte Alumni)

### Mayeul (10%)
- Premières vues d'administration et de consultation paginée des comptes
- Interface et routage du changement de mot de passe (changementMDP.php)
- Interfaces de modification des informations utilisateur et PREA (formulaire.php et partials alumni / département)
