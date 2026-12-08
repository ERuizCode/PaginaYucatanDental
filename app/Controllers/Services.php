<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class Services extends BaseController
{
    public function index(): string
    {
        return view('pages/services', [
            'services' => (new ServiceModel())->findAll(),
        ]);
    }
}
