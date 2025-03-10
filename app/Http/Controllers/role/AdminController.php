<?php

namespace App\Http\Controllers\role;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
        // Le constructeur pour appliquer le middleware "role:admin"
        public function __construct()
        {
            $this->middleware('role:admin');
        }
    
        public function dashboard()
        {
            // Logique pour la page de dashboard de l'admin
            return view('admin.dashboard');
        }
}
