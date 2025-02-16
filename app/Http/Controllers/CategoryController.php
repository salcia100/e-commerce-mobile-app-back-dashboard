<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;

class CategoryController extends Controller
{
    public function AddCategory(Request $request){

        //dd ($request->description);
        //$c = new Category();
        //$c->name= $request->nom;
        /*$c->description =$request->description;
        if($c->save()){
            return ' categorie ajoutee avec sucees !';
        }else{
            return 'error d\'ajout';
        }*/
        $c =new category();
        $c->name=$request->nom;
        $c->description=$request->description;
        $c->save();
        return ' categorie ajoutee avec sucees !';

    }
    public function ShowFormCategory(){
        return view('form');
    }
}
