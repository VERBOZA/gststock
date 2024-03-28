<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class IdeaController extends Controller
{
    public function show(Idea $idea)
    {
        return view('idea.show',compact('idea'));
    }

    public function store()
    {
        request()->validate([
            'idea' =>'required|min:5|max:240'
        ]);
        $idea = Idea::create([
            'content' => request()->get('idea', ''),
        ]);


        return redirect()->route('dashboard')->with('success','Idea was created successfully!');
    }

    public function destroy(Idea $id)
    {

       $id->delete();


       return redirect()->route('dashboard')->with('success','Idea was deleted successfully!');
    }
}
