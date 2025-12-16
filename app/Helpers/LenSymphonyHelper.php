<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class LenSymphonyHelper
{
    public static function generateWav(string $xmlPath, string $instrumentNames): bool
    {
        $jarPath = base_path('storage/app/java/jar/LenSymphony.jar');

        if (! file_exists($jarPath)) {
            \Log::error('LenSymphony JAR introuvable', ['jar' => $jarPath]);
            return false;
        }
        if (! file_exists($xmlPath)) {
            \Log::error('Fichier XML introuvable', ['xml' => $xmlPath]);
            return false;
        }

        // Monter la limite à 5 minutes pour cette exécution seulement
        set_time_limit(300); // 300s = 5 min [web:259][web:269]

        $jarPathEsc = escapeshellarg($jarPath);
        $xmlPathEsc = escapeshellarg($xmlPath);
        $instrEsc   = escapeshellarg($instrumentNames);

        $cmd = "java -jar $jarPathEsc $xmlPathEsc $instrEsc";

        $output = [];
        $returnVar = null;

        exec($cmd . " 2>&1", $output, $returnVar);

        \Log::info('LenSymphony exec', [
            'cmd'    => $cmd,
            'code'   => $returnVar,
            'output' => $output,
        ]);

        return $returnVar === 0;
    }
}
