<?php

namespace App\Controllers;

use App\Models\TestimonialModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('pages/home', [
            'testimonials' => (new TestimonialModel())->findAll(),
        ]);
    }
}
