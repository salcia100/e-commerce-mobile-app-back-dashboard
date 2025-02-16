<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function afficherPage1() {
        return view('page1');
    }

    public function afficherPage2() {
        return view('page2');
    }

    public function donnees(){
        $name ="sarra";
        $age = 22;
        $names =["nour","ali","nouha"];

        return view('donnees.index')->with('named',$name)->with('age',$age)->with('names',$names);
    }
}
