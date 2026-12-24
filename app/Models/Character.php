<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    public int $user_id;
    public string $availability;
    public string $playbook;
    public string $characterName;
    public string $eidolonName;
    public mixed $blanks;
    public string $creationQuestion;
    public mixed $classFeats;
    public int $level;
    public int $pow;
    public int $ele;
    public int $gen;
    public int $glam;
    public int $biz;
    public string $resonantCard;
    public string $dissonantCard;
    public string $chosenAdvanced;
    public mixed $characterBio;
//    public mixed $created_at;
//    public mixed $updated_at;

    protected $fillable = [
        'user_id',
        'availability',
        'playbook',
        'characterName',
        'eidolonName',
        'blanks',
        'creationQuestion',
        'classFeats',
        'level',
        'pow',
        'ele',
        'gen',
        'glam',
        'biz',
        'resonantCard',
        'dissonantCard',
        'chosenAdvanced',
        'characterBio'
   ];
}
