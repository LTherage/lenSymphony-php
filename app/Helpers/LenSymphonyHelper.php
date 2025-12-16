<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class LenSymphonyHelper
{
    public static function generateWav(string $xmlPath, string $instrumentNames): bool
    {
        $jarPath = base_path('storage/app/java/jar/LenSymphony.jar');

        if (! file_exists($jarPath)) return false;
        if (! file_exists($xmlPath)) return false;

        $jarPathEsc = escapeshellarg($jarPath);
        $xmlPathEsc = escapeshellarg($xmlPath);
        $instrEsc   = escapeshellarg($instrumentNames);

        $cmd = "java -jar $jarPathEsc $xmlPathEsc $instrEsc";

        $output = [];
        $returnVar = null;
        exec($cmd . " 2>&1", $output, $returnVar);

        return $returnVar === 0;
    }
}
