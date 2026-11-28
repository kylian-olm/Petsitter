# 🐾 PetSitter Local

Application web de mise en relation entre **propriétaires d'animaux** et **gardiens bénévoles** du quartier, réalisée en PHP orienté objet avec une architecture **MVC**.

Projet d'équipe réalisé en BTS SIO (option SLAM) par 3 étudiants en 2026. Chaque membre a contribué à l'ensemble des modules (annonces, candidatures, avis et administration).

![Maquette](docs/maquette.png)

## Le besoin

L'association « PetSitter Local » faisait circuler ses demandes de garde sur un groupe de messagerie, sans suivi, sans garantie qu'une seule personne s'engage et sans moyen de savoir si un gardien est fiable. L'application permet de publier une demande, de candidater, de valider un gardien, puis de se noter mutuellement pour construire une réputation de confiance.

## Fonctionnalités

**Propriétaire**
- Publier une annonce de garde (titre, type d'animal, ville, dates, description)
- Consulter les candidatures reçues et valider un gardien (les autres candidatures sont refusées automatiquement)
- Suivre ses annonces et leur statut : Ouverte, Pourvue, Terminée

**Gardien**
- Parcourir les annonces ouvertes, filtrables par ville et par type d'animal
- Postuler avec un message de motivation (une seule candidature par annonce)
- Suivre ses candidatures : En attente, Acceptée, Refusée

**Avis et administration**
- Noter l'autre partie (1 à 5 + commentaire) une fois la garde terminée
- Espace administrateur : statistiques globales et modération des avis

**Sécurité**
- Mots de passe hachés (`password_hash` / `password_verify`)
- Requêtes préparées PDO contre les injections SQL
- Jeton CSRF sur les formulaires, échappement des données dans les vues
- Régénération de l'identifiant de session à la connexion, contrôle d'accès admin

## Stack technique

| Couche | Technologies |
| --- | --- |
| Back-end | PHP 8.1+ (POO, namespaces, autoload), PDO |
| Base de données | MySQL / MariaDB |
| Front-end | HTML5, CSS3 |
| Architecture | MVC avec routeur unique (`public/index.php`) |
| Outils | XAMPP / WAMP, phpMyAdmin, VS Code |

## Structure du projet

```
PetSitter/
├── app/
│   ├── Controllers/   # Annonce, Auth, Candidature, Avis, Admin
│   ├── Core/          # Router, Database (PDO), Auth (session + CSRF)
│   ├── Models/        # Utilisateur, Annonce, Candidature, Avis
│   └── Views/         # Gabarits PHP
├── assets/css/        # Feuille de style
├── config/            # Paramètres de connexion MySQL
├── database/          # Script SQL de création + migration admin
├── docs/              # Maquette, MCD, diagramme de classes
└── public/index.php   # Point d'entrée et routeur
```

## Conception

| MCD | Diagramme de classes |
| --- | --- |
| ![MCD](docs/mcd.png) | ![Diagramme de classes](docs/diag_classes.png) |

## Lancer le projet en local (XAMPP ou WAMP)

1. **Cloner** le dépôt dans le dossier web du serveur :
   - XAMPP : `C:/xampp/htdocs/`
   - WAMP : `C:/wamp64/www/`
   ```bash
   git clone https://github.com/kylian-olm/Petsitter.git
   ```
2. **Démarrer** Apache et MySQL depuis le panneau XAMPP ou WAMP.
3. **Importer la base** dans phpMyAdmin (`http://localhost/phpmyadmin`), onglet *Importer* :
   1. `database/petsitter.sql` (crée la base `petsitter` et ses tables)
   2. `database/admin_migration.sql` (ajoute la colonne `is_admin`)
4. **Vérifier la connexion** dans `config/database.php`. Les valeurs par défaut (`root` sans mot de passe) correspondent à XAMPP/WAMP ; adaptez-les si votre MySQL utilise d'autres identifiants.
5. **Ouvrir** `http://localhost/Petsitter/public/index.php`.
6. Créer un compte, publier une annonce, puis postuler avec un second compte.

**Accès administrateur** : après inscription, exécutez dans phpMyAdmin :
```sql
UPDATE Utilisateur SET is_admin = TRUE WHERE email = 'votre@email.fr';
```

## Équipe

Projet réalisé à trois. Dépôt publié par Kylian Oulmou, étudiant en BTS SIO. [GitHub](https://github.com/kylian-olm) · [LinkedIn](https://www.linkedin.com/in/kylian-oulmou-09997327a/)
