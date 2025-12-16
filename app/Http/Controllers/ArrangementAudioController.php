<?php

namespace App\Http\Controllers;

use App\Models\Arrangement;
use Illuminate\Support\Facades\Storage;

class ArrangementAudioController extends Controller
{
    public function generate(Arrangement $arrangement)
    {
        $partition = $arrangement->partition;

        if (!$partition || !$partition->xml_path) {
            return back()->with('error', 'Aucun fichier XML associé.');
        }

        $xmlPath = storage_path('app/public/' . $partition->xml_path);
        $wavDir  = storage_path('app/public/wav');
        $wavPath = $wavDir . '/arrangement_' . $arrangement->id . '.wav';

        if (!file_exists($wavDir)) {
            mkdir($wavDir, 0755, true);
        }

        $jarPath = base_path('LenSymphony.jar');

        // Commande compatible Windows / Linux
        $command = 'java -jar '
            . escapeshellarg($jarPath) . ' '
            . escapeshellarg($xmlPath) . ' '
            . escapeshellarg($wavPath);

        // Exécution ASYNCHRONE (ne bloque pas Laravel)
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            pclose(popen("start /B " . $command, "r"));
        } else {
            exec($command . " > /dev/null 2>&1 &");
        }

        return back()->with('success', 'Génération du fichier audio lancée.');
    }

    public function generateWav(Arrangement $arrangement)
    {
        // Chemins
        $jarPath = base_path('LenSymphonyCLI.jar');

        $xmlPath = storage_path(
            'app/public/partition/' . $arrangement->partition->fichier_xml
        );

        $wavDir = storage_path('app/public/wav');
        $wavPath = $wavDir . '/arrangement_' . $arrangement->id . '.wav';

        // Sécurité
        if (!file_exists($jarPath)) {
            return back()->withErrors('LenSymphony introuvable.');
        }

        if (!file_exists($xmlPath)) {
            return back()->withErrors('Fichier XML introuvable.');
        }

        if (!file_exists($wavDir)) {
            mkdir($wavDir, 0777, true);
        }

        // Commande JAVA (Windows / Linux compatible)
        $command = 'java -jar '
            . escapeshellarg($jarPath) . ' '
            . escapeshellarg($xmlPath) . ' '
            . escapeshellarg($wavPath);

        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            return back()->withErrors('Erreur lors de la génération audio.');
        }

        return back()->with('success', 'Fichier audio généré.');
    }

}
