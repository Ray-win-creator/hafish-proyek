<?php

namespace App\Http\Controllers;

use App\Models\Laravellatihan5;
use Illuminate\Http\Request;

class Laravellatihan5Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Laravellatihan5::all();
        return view('laravellatihan5.index', compact('items'));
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
    public function show(Laravellatihan5 $laravellatihan5)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Laravellatihan5 $laravellatihan5)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Laravellatihan5 $laravellatihan5)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laravellatihan5 $laravellatihan5)
    {
        //
    }
}
