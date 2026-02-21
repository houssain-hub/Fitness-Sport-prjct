<?php

namespace App\Http\Controllers;

use App\Models\exercice;
use Illuminate\Http\Request;

class ExerciceController extends Controller
{
  

    public function __construct()
    {
        $this->middleware('auth')->only('create');
    }
    public function index($categorie=null)
    {
        
        $exercices=array();
        if($categorie==null)
        {$exercices = exercice::all();}
        else {$exercices=exercice::where("categorie","=",$categorie)->get();}
        return view ("exercice.index",compact('exercices'));
        
    }

    
    public function create()
    {
        return view ('exercice.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $formFields= $request->validate([
            'exercise_name'=>'required',
            'categorie'=>'required',
            'description'=>'required',
            'image_url'=>'image' ,
         ]);   
         if($request->hasFile('image_url')){
            $formFields['image_url']=$request->file('image_url')->store('exercices','public');
          }
        
         
         exercice::create($formFields);
         return redirect()->route('exercice.index')->with('success','votre profile a ete bien ajouter');
       
   }
    
    /**
     * Display the specified resource.
     */
    public function show(exercice $exercice)
    {
        return view('exercice.show',compact('exercice')) ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(exercice $exercice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, exercice $exercice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(exercice $exercice)
    {
        //
    }
}
