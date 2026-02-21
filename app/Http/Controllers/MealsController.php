<?php

namespace App\Http\Controllers;

use App\Models\meals;
use Illuminate\Http\Request;

class MealsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only('meals.create');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $meals=meals::all();
        return view('meals.index',compact('meals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view(('meals.create'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $formFields= $request->validate([
            'image_meals'=>'required',
            'meal_name'=>'required',
            'recipe'=>'required',
           
         ]);   
         
        
         
         meals::create($formFields);
         return redirect()->route('exercice.index')->with('success','votre profile a ete bien ajouter');
    }

    /**
     * Display the specified resource.
     */
    public function show(meals $meals)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(meals $meals)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, meals $meals)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(meals $meals)
    {
        //
    }
}
