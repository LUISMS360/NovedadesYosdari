<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoriaController
{
    
    public function index()
    {
        return view('pages.categorias');
    }
    
    public function mostrar()
    {        
        
    }
    
   
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
