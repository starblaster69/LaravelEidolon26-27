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
    public function shortList(string $id)
    {
        $characters = [];
        foreach (Character::where('user_id', $id)->get() as $character) {
            $phraseRaw = Playbook::where('name', $character["playbook"])->value('phrase');
            $array = [
                $character["id"],
                $character["playbook"],
                $character["characterName"],
                $character["eidolonName"],
                $character["blanks"],
                $phraseRaw,
                $character["level"],
                $character["resonantCard"],
                $character["dissonantCard"]
            ];
            $characters[] = $array;
        }
        return view('characters.shortlist', ['characters' => $characters]);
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
        $request->validate([
            'user_id' => [],
            'availability' => ['required'],
            'playbook' => ['required'],
            'characterName' => ['required'],
            'eidolonName' => ['required'],
            'blanks' => [],
            'creationQuestion' => ['required'],
            'classFeats' => [],
            'level' => ['required'],
            'pow' => ['required'],
            'ele' => ['required'],
            'gen' => ['required'],
            'glam' => ['required'],
            'biz' => ['required'],
            'resonantCard' => ['required'],
            'dissonantCard' => ['required'],
            'chosenAdvanced' => ['required'],
            'characterBio' => []
        ]);

        $blanks = [];
        $blankString = "";
        $feats = [];
        $featString = "";

        /**
         * Reformats the powerphrase blanks into a single string for simpler storage. OR nulling it if there are none.
         */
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

        /**
         * Reformats the varying feat responses into a single string for simpler storage. OR nulling it if there are none.
         */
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

        try {
            $results = Character::create([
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
                'characterBio' => $request["characterBio"]
            ]);
        } catch (QueryException $ex) {
            dd($ex->getMessage());
        }
        return redirect('/playbooks');
    }

    /**
     * Gets the requested character for both Show and Edit functions.
     */
    protected function getCharacter(string $id) {
        $character = Character::findOrFail($id);

        $character["blanks"] = explode("--", $character["blanks"]);
        $character["classFeats"] = explode("--", $character["classFeats"]);

        $character["chosenAdvanced"] = explode("--", $character["chosenAdvanced"]);
        $character["chosenMaster"] = explode("--", $character["chosenMaster"]);

        $playbook = $this->playbookDataRetrievalService->obtain($character["playbook"]);

        return ['character' => $character, 'playbook' => $playbook];
    }

    /**
     * Display the specified character.
     */
    public function show(string $id)
    {
        $results = $this->getCharacter($id);

        return view('characters.show', $results);
    }

    /**
     * Show the form for editing the specified character.
     */
    public function edit(string $id)
    {
        $results = $this->getCharacter($id);

        return view('characters.edit', $results);
    }

    /**
     * Update the specified character in storage.
     */
    public function update(Request $request, string $id)
    {
        $blanks = [];
        $blankString = "";
        $feats = [];
        $featString = "";

        $advMoves = [];
        $advMovesString = "";
        $masterMoves = [];
        $masterMovesString = "";

        /**
         * Reformats the powerphrase blanks into a single string for simpler storage. OR nulling it if there are none.
         */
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

        /**
         * Reformats the varying feat responses into a single string for simpler storage. OR nulling it if there are none.
         */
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


        /**
         * Reformats the chosen advanced moves into a single string for simpler storage.
         */
        $i = 0;
        while ($i <= 15) {
            if ($request["advMove$i"]){
                array_push($advMoves, $request["advMove$i"]);
            }
            $i++;
        }
        foreach ($advMoves as $move) {
            $advMovesString = $advMovesString . "--" . $move;
        }
        $advMovesString = substr($advMovesString, 2);

        /**
         * Reformats the chosen advanced moves into a single string for simpler storage.
         */
        $i = 0;
        while ($i <= 15) {
            if ($request["masterMove$i"]){
                array_push($masterMoves, $request["masterMove$i"]);
            }
            $i++;
        }
        foreach ($masterMoves as $move) {
            $masterMovesString = $masterMovesString . "--" . $move;
        }
        $masterMovesString = substr($masterMovesString, 2);

        $character = Character::findOrFail($id);

        try {
            $character->updateOrFail([
                'availability' => $request["availability"],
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
                'chosenAdvanced' => $advMovesString,
                'chosenMaster' => $masterMovesString,
                'characterBio' => $request["characterBio"]
            ]);
        } catch (\Throwable $e) {
            dd($e->getMessage());
        }
        return redirect("/characters/${id}");
    }

    /**
     * Remove the specified character from storage.
     */
    public function destroy(string $id)
    {
        $character = Character::find($id);

        try {
            $character->deleteOrFail();
        } catch (\Throwable $e) {
            dd($e->getMessage());
        }
    }
}
