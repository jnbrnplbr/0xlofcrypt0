<?php

namespace App\Http\Controllers\Crm;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;    
use Inertia\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

class SocialMediaController
{
    public function index ()
    {
        return Inertia::render('SocialMedia/Index');
    }
}
