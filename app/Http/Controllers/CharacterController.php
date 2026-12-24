<?php

namespace App\Http\Controllers;

use App\Models\Move;
use App\Models\Playbook;
use App\Models\Character;
use App\Http\Controllers\PlaybookController;
use App\Services\PlaybookDataRetrievalService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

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
        $blanks = [];
        $blankString = "";

        switch (true) {
            case isset($request["blank3"]):
                array_push($blanks, $request["blank1"], $request["blank2"], $request["blank3"]);
                break;
            case isset($request["blank2"]):
                array_push($blanks, $request["blank1"], $request["blank2"]);
                break;
            case isset($request["blank1"]):
                $blankString = $request["blank1"];
                break;
            default:
                $blankString = null;
        }
        if (isset($blankString) && $blankString != $request["blank1"]) {
            foreach ($blanks as $blank) {
                $blankString = $blankString . "--" . $blank;
            }
            $blankString = substr($blankString, 2);
        }

        $feats = [];
        $featString = "";

        switch (true) {
            case isset($request["feat4"]):
                array_push($feats, $request["feat1"], $request["feat2"], $request["feat3"], $request["feat4"]);
                break;
            case isset($request["feat3"]):
                array_push($feats, $request["feat1"], $request["feat2"], $request["feat3"]);
                break;
            case isset($request["feat2"]):
                array_push($feats, $request["feat1"], $request["feat2"]);
                break;
            case isset($request["feat1"]):
                $featString = $request["feat1"];
                break;
            default:
                $featString = null;
        }
        if (isset($featString) && $featString != $request["feat1"]) {
            foreach ($feats as $feat) {
                $featString = $featString . "--" . $feat;
            }
            $featString = substr($featString, 2);
        }

//        $character = new Character;
//
//                $character->user_id = 777;
//                $character->availability = $request["availability"];
//                $character->playbook = $request["playbook"];
//                $character->characterName = $request["characterName"];
//                $character->eidolonName = $request["eidolonName"];
//                $character->blanks = $blankString;
//                $character->creationQuestion = $request["creationQuestion"];
//                $character->classFeats = $featString;
//                $character->level = $request["level"];
//                $character->pow = $request["pow"];
//                $character->ele = $request["ele"];
//                $character->gen = $request["gen"];
//                $character->glam = $request["glam"];
//                $character->biz = $request["biz"];
//                $character->resonantCard = $request["resonant"];
//                $character->dissonantCard = $request["dissonant"];
//                $character->chosenAdvanced = $request["chosenAdvanced"];
//                $character->characterBio = $request["characterBio"];



        try {
            $results = Character::create([
//            $results = $character->save();
//            $results = Character::insert([
                'user_id' => 777,
                'availability' => $request["availability"],
                'playbook' => $request["playbook"],
                'characterName' => $request["characterName"],
                'eidolonName' => $request["eidolonName"],
                'blanks' => $blankString,
                'creationQuestion' => $request["creationQuestion"],
                'classFeats' => $featString,
                'level' => $request["level"],
                'pow' => $request["pow"],
                'ele' => $request["ele"],
                'gen' => $request["gen"],
                'glam' => $request["glam"],
                'biz' => $request["biz"],
                'resonantCard' => $request["resonant"],
                'dissonantCard' => $request["dissonant"],
                'chosenAdvanced' => $request["chosenAdvanced"],
                'characterBio' => $request["characterBio"],

//                'created_at' => Character::freshTimestamp(),
//                'updated_at' => Character::freshTimestamp()
            ]);
        } catch (QueryException $ex) {
            dd($ex->getMessage());
        }
        return $results;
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
