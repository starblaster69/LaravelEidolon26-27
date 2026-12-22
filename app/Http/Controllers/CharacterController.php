<?php

namespace App\Http\Controllers;

use App\Models\Move;
use App\Models\Playbook;
use App\Http\Controllers\PlaybookController;
use App\Services\PlaybookDataRetrievalService;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    /**
     * Display a --FILTERED-- listing of the user's --OWN-- characters.
     */
    public function shortList()
    {
        //
    }

    /**
     * Display a --FILTERED-- listing of characters in groups of twenty per page. with optional filtering.
     */
    public function search()
    {

    }

    /**
     * Injects the playbook model call service via constructor (used by 'show' function).
     */
    protected $playbookDataRetrievalService;
    public function __construct(PlaybookDataRetrievalService $playbookDataRetrievalService)
    {
        $this->playbookDataRetrievalService = $playbookDataRetrievalService;
    }

    /**
     * Show the form for creating a new character.
     */
    public function create(string $name)
    {
        $playbook = $this->playbookDataRetrievalService->obtain($name);

        return view('characters.new', $playbook);
    }

    /**
     * Store a newly created character in storage.
     */
    public function store(Request $request)
    {
        return $request;
    }

    /**
     * Display the specified character.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified character.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified character in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified character from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
