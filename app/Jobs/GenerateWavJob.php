<?php

use App\Models\Arrangement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateWavJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $arrangement;

    public function __construct(Arrangement $arrangement)
    {
        $this->arrangement = $arrangement;
    }

    public function handle()
    {
        // Exemple : commande système pour LenSymphony
        $xmlFile = storage_path('app/public/'.$this->arrangement->partition->xml_path);
        $wavFile = 'arrangements/'.$this->arrangement->id.'.wav';
        $command = "java -jar /chemin/LenSymphonyCLI.jar $xmlFile ".storage_path('app/public/'.$wavFile);

        exec($command); // bloquant
        $this->arrangement->update(['wav_path' => $wavFile]);
    }
}

