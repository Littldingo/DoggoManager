<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FilesModel;

class FilesController extends Controller
{
    public function load(){
        $files= FilesModel::all();

        
        
        return $files;
    }


}
