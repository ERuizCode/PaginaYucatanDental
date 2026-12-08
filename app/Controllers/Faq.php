<?php

namespace App\Controllers;

use App\Models\FaqModel;

class Faq extends BaseController
{
    public function index(): string
    {
        return view('pages/faq', [
            'faqs' => (new FaqModel())->findAll(),
        ]);
    }
}
