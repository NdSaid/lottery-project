<?php

declare(strict_types=1);

require_once __DIR__ . '/CsvParser.php';
require_once __DIR__ . '/CsvWriter.php';
require_once __DIR__ . '/Validator.php';

class LotoEngine
{
    private array $numerosGagnants = [];
    private int   $chanceGagnant  = 0;

    /** Effectue le tirage aléatoire sécurisé */
    public function tirer(): void
    {
        // Fisher-Yates avec random_int() cryptographiquement sûr
        $pool = range(1, 49);
        for ($i = 48; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$pool[$i], $pool[$j]] = [$pool[$j], $pool[$i]];
        }
        $this->numerosGagnants = array_slice($pool, 0, 7);
        sort($this->numerosGagnants);
        $this->chanceGagnant   = random_int(1, 10);
    }

    /** Calcule le rang d'une grille vs le tirage */
    public function calculerRang(array $numeros, int $chance): ?int
    {
        $nbCorrects = count(array_intersect($numeros, $this->numerosGagnants));
        $chanceOk = ($chance === $this->chanceGagnant);

        return match($nbCorrects) {
            5     => $chanceOk ? 1 : 2,
            4     => 3,
            3     => 4,
            2     => 5,
            1, 0  => $chanceOk ? 6 : null,
            default => null,
        };
    }

    /** Traitement complet : entrée → gagnants */
    public function traiter(string $fichierEntree, string $fichierSortie): array
    {
        $this->tirer();
        $parser = new CsvParser();
        $joueurs = $parser->lire($fichierEntree);
        $gagnants = [];
        $dateTirage = date('Y-m-d H:i:s');
        $grillesParJoueur = [];

        foreach ($joueurs as $grille) {
            $joueurId = $grille['joueur_id'] ?? 'inconnu';

            if (!Validator::validerGrille($grille)) {
                error_log("Grille invalide pour le joueur ID " . $joueurId);
                continue;
            }

            // Gestion de la limite de 5 grilles par joueur
            $grillesParJoueur[$joueurId] = ($grillesParJoueur[$joueurId] ?? 0) + 1;
            if ($grillesParJoueur[$joueurId] > 5) {
                error_log("Limite de 5 grilles dépassée pour le joueur ID " . $joueurId . ". Grille ignorée.");
                continue;
            }

            $numeros = [
                (int)$grille['n1'], (int)$grille['n2'], (int)$grille['n3'],
                (int)$grille['n4'], (int)$grille['n5'], (int)$grille['n6'], (int)$grille['n7']
            ];
            $chance = (int)$grille['chance'];

            $rang = $this->calculerRang($numeros, $chance);

            if ($rang !== null) {
                $gagnants[] = [
                    'joueur_id'          => $grille['joueur_id'],
                    'joueur_nom'         => $grille['joueur_nom'],
                    'joueur_prenom'      => $grille['joueur_prenom'],
                    'joueur_email'       => $grille['joueur_email'],
                    'grille_num'         => $grille['grille_num'],
                    'rang'               => $rang,
                    'nb_numeros_corrects'=> count(array_intersect($numeros, $this->numerosGagnants)),
                    'chance_correcte'    => $chance === $this->chanceGagnant ? 1 : 0,
                    'grille_jouee'       => implode('-', $numeros),
                    'numeros_tires'      => implode('-', $this->numerosGagnants),
                    'chance_jouee'       => $chance,
                    'chance_tiree'       => $this->chanceGagnant,
                    'date_tirage'        => $dateTirage,
                ];
            }
        }

        (new CsvWriter())->ecrire($fichierSortie, $gagnants);
        return $gagnants;
    }

    public function getNumerosGagnants(): array
    {
        return $this->numerosGagnants;
    }

    public function getChanceGagnant(): int
    {
        return $this->chanceGagnant;
    }
}
