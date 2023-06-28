<?php

namespace App\Http\Controllers;

use App\Models\coaches;
use Illuminate\Http\Request;

class CoachesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request )
    {
        $coaches=coaches::all();
        return view ('coaches.index',compact('coaches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(coaches $coaches)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(coaches $coaches)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, coaches $coaches)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(coaches $coaches)
    {
        //
    }
}
