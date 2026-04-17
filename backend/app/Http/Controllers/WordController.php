<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWordRequest;
use App\Http\Requests\UpdateWordRequest;
use App\Models\Word;
use App\Models\Theme;

class WordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Word::all();
    }



    public function wordsOfTheme(Theme $theme)
    {
        // A témához tartozó szavak lekérdezése
        $wordsOfTheme = Word::all()->where('theme_id', $theme->id);

        return $wordsOfTheme;
    }























    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWordRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Word $word)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWordRequest $request, Word $word)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Word $word)
    {
        //
    }
}
