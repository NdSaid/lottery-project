# 🚀 Préparation à l'Entretien Technique - Data Engineer (Scal-e)

Ce document récapitule les points clés pour présenter le moteur de tirage du Loto lors de ton entretien.

## 1. Introduction (Le Concept)
"Pour répondre au besoin du client, j'ai conçu un moteur de tirage modulaire en PHP 8.2. Mon objectif était de créer une chaîne de traitement robuste : importation CSV, validation stricte, moteur de calcul performant et export prêt à l'emploi."

## 2. Architecture Logicielle (Responsabilité Unique)
Explique la séparation des dossiers et classes :
- **`CsvParser` / `CsvWriter`** : Isolation des flux d'I/O. Permet de changer de format (JSON, SQL) sans impacter la logique métier.
- **`Validator`** : Étape cruciale du Data Engineer. Vérification du schéma (7 numéros distincts, plages 1-49, chance 1-10) avant traitement.
- **`LotoEngine`** : Cœur du système gérant le tirage et l'attribution des rangs.

## 3. Focus Technique & Algorithmique
- **Sécurité** : Utilisation de `random_int()` (cryptographiquement sûr) au lieu de `rand()`.
- **Efficacité** : Utilisation d' `array_intersect()` pour comparer les grilles (très performant en PHP pour la manipulation d'ensembles).
- **Modernité** : Utilisation du `match()` (PHP 8) pour une gestion des rangs lisible et facile à faire évoluer.

## 4. Vision "Data Engineer" (Ton expertise)
- **Scalabilité** : "Pour des volumes massifs (millions de lignes), je passerais d'un chargement mémoire à un système de **Streaming** (lecture ligne à ligne avec `fgetcsv`)."
- **Automatisation** : Script conçu pour être orchestré par une tâche **Cron**.
- **Observabilité** : Gestion des erreurs via des logs (`logs/`) pour tracer les lignes CSV corrompues sans interrompre le processus global.

## 5. Démonstration
1. Montrer `input/joueurs.csv`.
2. Exécuter : `php run_tirage.php`.
3. Montrer le résultat dans `output/`.
4. Souligner la documentation dans le `README.md`.

---

## 💡 Questions Pièges Potentielles

| Question | Réponse Suggérée |
| :--- | :--- |
| **Pourquoi PHP ?** | "C'est le stack demandé. PHP 8 est aujourd'hui performant, typé et parfaitement adapté pour du scripting batch de données." |
| **Gestion des doublons ?** | "Actuellement, chaque ligne est traitée comme une grille unique. Une V2 pourrait agréger par `joueur_id` pour limiter à 5 grilles max." |
| **Et si le fichier est énorme ?** | "J'utiliserais un `Generator` PHP pour lire le fichier sans charger tout l'objet en RAM (méthode `yield`)." |
| **Comment tester la fiabilité ?** | "En implémentant des tests unitaires (PHPUnit) sur la méthode `calculerRang` pour couvrir tous les cas de figure." |

---
**Conseil :** Reste focalisé sur la **qualité de la donnée** et la **modularité** de ton code. Bonne chance !
