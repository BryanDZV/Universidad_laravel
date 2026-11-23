<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdministradorController extends Controller
{
    //panel
    public function panel()
    {
        return view('administradors.panel');
    }
}
