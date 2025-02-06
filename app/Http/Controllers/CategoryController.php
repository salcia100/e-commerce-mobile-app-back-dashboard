<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;

class CategoryController extends Controller
{
    public function AddCategory(){

        $c = new Category();
        $c->name= "dress";
        $c->description ="description de dress";
        $c->save();


        return ' categorie ajoutee avec sucees !';
    }
}
