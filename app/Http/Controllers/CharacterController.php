<?php

namespace App\Http\Controllers;

use App\Models\Move;
use App\Models\Playbook;
use App\Models\Character;
use App\Http\Controllers\PlaybookController;
use App\Models\User;
use App\Services\PlaybookDataRetrievalService;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CharacterController extends Controller
{
    /**
     * Display a --FILTERED-- listing of the user's --OWN-- characters.
     */
    public function shortList()
    {
        $results = Auth::user()->characters;

        $characters = [];
        foreach ($results as $character) {
            $phraseRaw = Playbook::where('name', $character["playbook"])->value('phrase');
            $array = [
                'id' => $character["id"],
                'playbook' => $character["playbook"],
                'characterName' => $character["characterName"],
                'eidolonName' => $character["eidolonName"],
                'blanks' => $character["blanks"],
                'phrase' => $phraseRaw,
                'level' => $character["level"],
                'resonantCard' => $character["resonantCard"],
                'dissonantCard' => $character["dissonantCard"]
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
            'availability' => ['required', 'string', 'alpha'],
            'playbook' => ['required', 'exists:playbooks,name', 'string', 'alpha'],
            'characterName' => ['required', 'string', 'min:3'],
            'eidolonName' => ['required', 'string', 'min:3'],
//            'blanks' => ['nullable', 'filled', 'string'],
            'creationQuestion' => ['required', 'string'],
//            'classFeats' => ['nullable', 'filled', 'string'],
            'level' => ['required', 'min:1', 'max_digits:2', 'numeric', 'integer'],
            'pow' => ['required','numeric', 'between:1,3', 'integer'],
            'ele' => ['required', 'numeric', 'between:1,3', 'integer'],
            'gen' => ['required', 'numeric', 'between:1,3', 'integer'],
            'glam' => ['required', 'numeric', 'between:1,3', 'integer'],
            'biz' => ['required', 'numeric', 'between:1,3', 'integer'],
            'resonant' => ['required', 'string'],
            'dissonant' => ['required', 'string'],
            'chosenAdvanced' => ['required', 'exists:moves,name', 'string', 'min:3'],
            'characterBio' => ['nullable']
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
            Character::create([
                'user_id' => Auth::id(),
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

        Gate::authorize('view-content', [
            'id' => $character['user_id'],
            'availability' => $character['availability']
        ]);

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

        $request->validate([
            'id' => ['required', 'exists:characters,id'],
            'availability' => ['required', 'string', 'alpha'],
            'characterName' => ['required', 'string', 'min:3'],
            'eidolonName' => ['required', 'string', 'min:3'],
//            'blanks' => ['nullable', 'filled', 'string'],
            'creationQuestion' => ['required', 'string'],
//            'classFeats' => ['nullable', 'filled', 'string'],
            'level' => ['required', 'min:1', 'max_digits:2', 'numeric', 'integer'],
            'pow' => ['required','numeric', 'between:1,3', 'integer'],
            'ele' => ['required', 'numeric', 'between:1,3', 'integer'],
            'gen' => ['required', 'numeric', 'between:1,3', 'integer'],
            'glam' => ['required', 'numeric', 'between:1,3', 'integer'],
            'biz' => ['required', 'numeric', 'between:1,3', 'integer'],
            'resonant' => ['required', 'string'],
            'dissonant' => ['required', 'string'],
            'characterBio' => ['nullable']
        ]);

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
         * Reformats the chosen master moves into a single string for simpler storage.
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

        Gate::authorize('view-content', ['id' => $character['user_id'], 'availability' => $character['availability']]);

        try {
            $character->update([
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
        return redirect("/characters/{$id}");
    }

    /**
     * Remove the specified character from storage.
     */
    public function destroy(string $id)
    {
        $character = Character::findOrFail($id);

        Gate::authorize('view-content', ['id' => $character['user_id']]);

        try {
            $character->deleteOrFail();
        } catch (\Throwable $e) {
            dd($e->getMessage());
        }
    }
}
