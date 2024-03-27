<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
        $idea= new Idea([
            'content'=>'helloo guyss!!',
        ]);
        $idea->save();

        return  view('dashboard',[
          'ideas'=>idea::orderby('created_at','DESC')->get()
        ]);
    }
}
