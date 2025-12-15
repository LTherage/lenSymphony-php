<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Vérifier si l'utilisateur peut effectuer une action sur un modèle
     */
    public function authorize(string $ability, $model = null)
    {
        if (is_null($model)) {
            return auth()->user() && auth()->user()->can($ability);
        }
        return auth()->user() && auth()->user()->can($ability, $model);
    }
}

