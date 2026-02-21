<?php

namespace App\Http\Controllers;

use App\Models\coaching;
use Illuminate\Http\Request;

class CoachingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('caoching.coaching');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $formFields= $request->validate([
            'nom_patient'=>'required',
            'telephone'=>'required',
            'email'=>'required',
            'coach'=>'required',
            'Weight'=>'',
            'Height'=>'',
            'age'=>'',
             
            
         ]);   
         
         
         
         coaching::create($formFields);
         return redirect()->route('exercice.index')->with('success','votre profile a ete bien ajouter');
    }

    /**
     * Display the specified resource.
     */
    public function show(coaching $coaching)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(coaching $coaching)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, coaching $coaching)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(coaching $coaching)
    {
        //
    }
}
