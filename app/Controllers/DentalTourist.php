<?php

namespace App\Controllers;

class DentalTourist extends BaseController
{
    public function index(): string
    {
        return view('pages/dental-tourist');
    }
}
