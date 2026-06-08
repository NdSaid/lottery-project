#!/bin/sh

# Se placer dans le dossier du projet pour que les chemins relatifs fonctionnent.
cd "$(dirname "$0")"

# Exécuter le script PHP de tirage.
php run_tirage.php
