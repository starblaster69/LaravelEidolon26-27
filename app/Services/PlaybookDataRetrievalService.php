<?php

namespace App\Services;

use App\Models\Move;
use App\Models\Playbook;

class PlaybookDataRetrievalService
{
    /**
     * Does the actual database call for static playbook information, used by both PlaybookController and CharacterController.
     */
    public function obtain(string $name)
    {
        $playbook = Playbook::find($name);

        $moveTiers = [$playbook['startMoves'], $playbook['advMoves'], $playbook['masterMoves']];

        for ($i = 0; $i < 3; $i++) {
            $moveNames = explode("--" , $moveTiers[$i]);
            $moves = [];

            /**Requests the further move information associated with the playbook**/
            foreach ($moveNames as $moveName) {
                foreach (Move::where("name", $moveName)->get() as $move) {
                    $array = [
                        $move->id,
                        $move->name,
                        $move->prerequisite,
                        $move->description
                    ];
                    $moves[] = $array;
                }
            }
            /**Replaces the moves value in the model with its respective move information **/
            switch ($i) {
                case 0: $playbook['startMoves'] = $moves;
                case 1: $playbook['advMoves'] = $moves;
                case 2: $playbook['masterMoves'] = $moves;
                    break;
            }
        }
        return $playbook;
    }

}
