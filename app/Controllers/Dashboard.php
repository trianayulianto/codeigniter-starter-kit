<?php

namespace App\Controllers;

use Inertia\Inertia;

class Dashboard extends BaseController
{
    public function index(): string
    {
        return Inertia::render('dashboard');
    }
}
