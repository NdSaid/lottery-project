#  Moteur de Tirage Loto - Projet Backend PHP

Ce projet est une solution complète pour la gestion hebdomadaire des tirages du Loto, développée dans le cadre d'un exercice technique. Il permet d'importer les grilles des joueurs via un fichier CSV, de simuler un tirage aléatoire sécurisé, et de générer un rapport des gagnants classés par rangs.

##  Architecture & Technologies
- **Langage** : PHP 8.2+
- **Architecture** : Orientée Objet (SOLID)
- **Composants** :
  - `LotoEngine` : Cœur de la logique (tirage, calcul des rangs).
  - `CsvParser` / `CsvWriter` : Gestion des flux de données.
  - `Validator` : Validation des règles métiers (7 numéros distincts, plages de valeurs).
- **Sécurité** : Utilisation de `random_int()` pour des tirages cryptographiquement sûrs.

##  Installation et Utilisation

### Prérequis
- PHP 8.2 ou supérieur installé sur votre machine.

### Installation
1. Clonez le dépôt :
   ```bash
   git clone https://github.com/VOTRE_PSEUDO/loto-engine-php.git
   cd loto-engine-php
   ```

### Lancer un tirage
1. Placez votre fichier de données joueurs dans `input/joueurs.csv` (délimiteur `;`).
2. Exécutez le script via le terminal :
   ```bash
   php run_tirage.php
   ```
3. Les résultats seront générés dans le dossier `output/` avec un horodatage.

### Planification avec cron

Pour exécuter le tirage automatiquement chaque samedi matin, vous pouvez utiliser un script shell et ajouter une ligne dans la crontab.

1. Rendre le script exécutable :
   ```bash
   chmod +x run_tirage.sh
   ```

2. Éditer la crontab de l’utilisateur :
   ```bash
   crontab -e
   ```

3. Ajouter cette ligne (adaptée au chemin absolu du projet) :
   ```cron
   0 6 * * 6 /home/hussein/lottery-project/lottery-project/run_tirage.sh >> /home/hussein/lottery-project/lottery-project/cron.log 2>&1
   ```

   - `0 6 * * 6` : chaque samedi à 06:00.
   - `cron.log` : journalise la sortie et les erreurs.

##  Format des Données

### Entrée (`joueurs.csv`)
Le fichier doit contenir les colonnes suivantes :
`joueur_id;joueur_nom;joueur_prenom;joueur_email;grille_num;n1;n2;n3;n4;n5;n6;n7;chance`

### Rangs de gain
- **Rang 1** : 5 numéros + numéro chance
- **Rang 2** : 5 numéros sans numéro chance
- **Rang 3** : 4 numéros (+ ou - chance)
- **Rang 4** : 3 numéros (+ ou - chance)
- **Rang 5** : 2 numéros (+ ou - chance)
- **Rang 6** : 1 numéro + chance OU Aucun numéro + chance

## Organisation du Code
- `/src` : Classes métiers.
- `/input` : Fichiers sources fournis par le client.
- `/output` : Historique des fichiers gagnants générés.
- `/tests` : (À venir) Tests unitaires PHPUnit.

---
*Développé par Said - 2026*
