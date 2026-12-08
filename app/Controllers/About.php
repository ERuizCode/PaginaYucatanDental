<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\TestimonialModel;

class About extends BaseController
{
    public function index(): string
    {
        return view('pages/about', [
            'team'         => (new TeamModel())->findAll(),
            'testimonials' => (new TestimonialModel())->findAll(),
        ]);
    }
}
