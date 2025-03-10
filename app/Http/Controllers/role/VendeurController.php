<?php

namespace App\Http\Controllers\role;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VendeurController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:vendeur');
    }

    public function produits()
    {
        // Logique pour la gestion des produits par le vendeur
        return view('vendeur.produits');
    }
}
