# SAE3a-base

## Base de donnée

Pour notre SAE, nous avons décidé d'utiliser **ProgreSQL** comme SGBD.
Notre BD a pour nom **sae3_q1c** et comporte 14 tables, 5 triggers et 3 objets types

### Héritages et triggers

(cf au fichier modeleEA.png pour visualisé l'architechture de notre BD)

Les tables Alumni, PREA, Administrateur et AdminDep héritent toutes d'Utilisateur. 
Pour notre site, nous avons décidé qu'un Alumni/PREA/Administrateur/AdminDep devait être obligatoirement un Utilisateur avant tout. 
Egalement, on ne peut avoir deux rôles différents (entre les quatre enfants d'Utilisateur), ce qui correspond à une contrainte d'eXclusion.

Pour vérifier que ces conditions soient respectées, nous avons mis en place un check sur chaque enfant d'Utilisateur. Ces checks sont faits grâce à des **triggers**. Ils vérifient que :
- Le futur élément de la table Alumni/PREA/Administrateur/AdminDep soit déjà un Utilisateur
- Le futur élément n'est pas déjà enregistré dans la table de l'un des trois autres enfants de Utilisateur.

Ces checks ont pour noms :
``` 
check_heritage_admindep 
check_heritage_administrateur
check_heritage_alumni
check_heritage_prea
```
Nous avons également un cinquième check qui va nous servir dans la table **a2f_tokens**, lui aussi créé à partir d'un **trigger**.
Il :
- Efface l'élément si la date d'expiration _expireat_ est passée.
- Modifie la date _expireat_ quand a2f_tokens subit un update.

Ce check a pour nom :
```
verifier_a2f_trigger
```

## Objet types

Pour instancier dans certaines tables comme Utilisateur ou Candidature des colonnes de types Enums, nous avons dû les créer nous-mêmes à l'aide de la documentation de PostgreSQL. 
Nous en avons trois :
```
etatcandidature
etatutilisateur
roleutilisateur
```

