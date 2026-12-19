<?php

namespace App\Http\Controllers;

use App\Models\Move;
use Illuminate\Http\Request;

class MoveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $moves = [];
        foreach (Move::all() as $move) {
            $array = [
                $move->id,
                $move->name,
                $move->prerequisite,
                $move->description,
                $move->tier,
                $move->playbook,
                $move->elaboration
            ];
            $moves[] = $array;
        }

        return view('move.overview', ['moves' => $moves]);
    }

    /**
     * Display a --FILTERED-- listing of the resource.
     */
    public function shortList(string $playbook)
    {
        $moves = [];
        foreach (Move::where('playbook', $playbook)->get() as $move) {
            $array = [
                $move->id,
                $move->name,
                $move->prerequisite,
                $move->description,
                $move->tier,
                $move->playbook,
                $move->elaboration
            ];
            $moves[] = $array;
        }

        return view('move.shortlist', ['moves' => $moves]);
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
    public function show(string $playbook, int $id)
    {
        $move = Move::find($id);

        return view('move.show', $move);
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
