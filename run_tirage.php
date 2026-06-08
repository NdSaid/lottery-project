<?php

declare(strict_types=1);

require_once __DIR__ . '/src/LotoEngine.php';

$inputPath = __DIR__ . '/input/joueurs.csv';
$outputPath = __DIR__ . '/output/gagnants_' . date('Ymd_His') . '.csv';

if (!file_exists($inputPath)) {
    echo "Erreur : Le fichier d'entrée $inputPath est introuvable.\n";
    exit(1);
}

echo "Lancement du moteur de tirage...\n";

try {
    $engine = new LotoEngine();
    $gagnants = $engine->traiter($inputPath, $outputPath);

    echo "Tirage effectué !\n";
    echo "Numéros gagnants : " . implode(', ', $engine->getNumerosGagnants()) . "\n";
    echo "Numéro chance : " . $engine->getChanceGagnant() . "\n";
    echo "Nombre de gagnants trouvés : " . count($gagnants) . "\n";
    echo "Résultats enregistrés dans : $outputPath\n";

} catch (Exception $e) {
    echo "Une erreur est survenue : " . $e->getMessage() . "\n";
    exit(1);
}
