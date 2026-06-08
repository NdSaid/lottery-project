<?php

declare(strict_types=1);

class CsvParser
{
    public function lire(string $filePath): array
    {
        if (!file_exists($filePath)) {
            throw new Exception("Le fichier d'entrée n'existe pas : $filePath");
        }

        $data = [];
        if (($handle = fopen($filePath, "r")) !== false) {
            $header = fgetcsv($handle, 1000, ";");
            while (($row = fgetcsv($handle, 1000, ";")) !== false) {
                if (count($header) === count($row)) {
                    $data[] = array_combine($header, $row);
                }
            }
            fclose($handle);
        }
        return $data;
    }
}
