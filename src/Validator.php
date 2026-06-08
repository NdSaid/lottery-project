<?php

declare(strict_types=1);

class Validator
{
    public static function validerGrille(array $row): bool
    {
        $requiredKeys = ['joueur_id', 'grille_num', 'n1', 'n2', 'n3', 'n4', 'n5', 'n6', 'n7', 'chance'];
        foreach ($requiredKeys as $key) {
            if (!isset($row[$key])) return false;
        }

        // Validation du numéro de grille (1-5)
        $grilleNum = (int)$row['grille_num'];
        if ($grilleNum < 1 || $grilleNum > 5) return false;

        $numeros = [
            (int)$row['n1'], (int)$row['n2'], (int)$row['n3'],
            (int)$row['n4'], (int)$row['n5'], (int)$row['n6'], (int)$row['n7']
        ];
        $chance = (int)$row['chance'];

        // 7 numéros distincts entre 1 et 49
        if (count(array_unique($numeros)) !== 7) return false;
        foreach ($numeros as $n) {
            if ($n < 1 || $n > 49) return false;
        }

        // Chance entre 1 et 10
        return $chance >= 1 && $chance <= 10;
    }
}
