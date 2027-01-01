<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $availability
 * @property string $playbook
 * @property string $characterName
 * @property string $eidolonName
 * @property string|null $blanks
 * @property string $creationQuestion
 * @property string|null $classFeats
 * @property int $level
 * @property int $pow
 * @property int $ele
 * @property int $gen
 * @property int $glam
 * @property int $biz
 * @property string $resonantCard
 * @property string $dissonantCard
 * @property string $chosenAdvanced
 * @property string|null $chosenMaster
 * @property string|null $characterBio
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder<static>|Character newModelQuery()
 * @method static Builder<static>|Character newQuery()
 * @method static Builder<static>|Character query()
 * @method static Builder<static>|Character whereAvailability($value)
 * @method static Builder<static>|Character whereBiz($value)
 * @method static Builder<static>|Character whereBlanks($value)
 * @method static Builder<static>|Character whereCharacterBio($value)
 * @method static Builder<static>|Character whereCharacterName($value)
 * @method static Builder<static>|Character whereChosenAdvanced($value)
 * @method static Builder<static>|Character whereChosenMaster($value)
 * @method static Builder<static>|Character whereClassFeats($value)
 * @method static Builder<static>|Character whereCreatedAt($value)
 * @method static Builder<static>|Character whereCreationQuestion($value)
 * @method static Builder<static>|Character whereDissonantCard($value)
 * @method static Builder<static>|Character whereEidolonName($value)
 * @method static Builder<static>|Character whereEle($value)
 * @method static Builder<static>|Character whereGen($value)
 * @method static Builder<static>|Character whereGlam($value)
 * @method static Builder<static>|Character whereId($value)
 * @method static Builder<static>|Character whereLevel($value)
 * @method static Builder<static>|Character wherePlaybook($value)
 * @method static Builder<static>|Character wherePow($value)
 * @method static Builder<static>|Character whereResonantCard($value)
 * @method static Builder<static>|Character whereUpdatedAt($value)
 * @method static Builder<static>|Character whereUserId($value)
 * @mixin Eloquent
 */

class Character extends Model
{
    protected $guarded = [];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
