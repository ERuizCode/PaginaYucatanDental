<?php

namespace App\Controllers;

class Accessibility extends BaseController
{
    public function index(): string
    {
        return view('pages/accessibility');
    }
}
