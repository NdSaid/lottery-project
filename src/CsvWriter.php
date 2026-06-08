<?php

declare(strict_types=1);

class CsvWriter
{
    public function ecrire(string $filePath, array $data): void
    {
        $directory = dirname($filePath);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException("Impossible de créer le répertoire de sortie : $directory");
        }

        if (empty($data)) {
            // Optionnel : on peut décider de ne pas créer de fichier si pas de gagnants
            // ou créer un fichier avec juste l'entête.
            file_put_contents($filePath, "Aucun gagnant pour ce tirage.\n");
            return;
        }

        $handle = fopen($filePath, "w");
        if ($handle === false) {
            throw new RuntimeException("Impossible d'ouvrir le fichier de sortie : $filePath");
        }

        // Entêtes basées sur les clés du premier élément
        fputcsv($handle, array_keys($data[0]), ";");

        foreach ($data as $row) {
            fputcsv($handle, $row, ";");
        }

        fclose($handle);
    }
}
