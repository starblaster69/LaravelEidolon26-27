<?php

namespace App\Http\Controllers;

use App\Models\Move;
use App\Models\Playbook;
use App\Services\PlaybookDataRetrievalService;
use Illuminate\Http\Request;

class PlaybookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $playbooks = [];
        foreach (Playbook::all() as $playbook) {
            $array = [
                $playbook->name,
                $playbook->phrase,
                $playbook->intro
            ];
            $playbooks[] = $array;
        }

        return view('playbook.overview', ['playbooks' => $playbooks]);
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
     * Injects the playbook model call service via constructor (used by 'show' function).
     */
    protected $playbookDataRetrievalService;
    public function __construct(PlaybookDataRetrievalService $playbookDataRetrievalService)
    {
        $this->playbookDataRetrievalService = $playbookDataRetrievalService;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $name)
    {
        $playbook = $this->playbookDataRetrievalService->obtain($name);

        return view('playbook.show', $playbook);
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
