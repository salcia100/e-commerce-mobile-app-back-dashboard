<?php

namespace App\Http\Controllers\role;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:client');
    }

    public function commandes()
    {
        // Logique pour afficher les commandes du client
        return view('client.commandes');
    }
}
