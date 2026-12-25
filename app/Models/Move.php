<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string|null $prerequisite
 * @property string $description
 * @property int $tier
 * @property string|null $playbook
 * @property int $frequency
 * @property string|null $stat
 * @property string|null $elaboration
 * @method static Builder<static>|Move newModelQuery()
 * @method static Builder<static>|Move newQuery()
 * @method static Builder<static>|Move query()
 * @method static Builder<static>|Move whereDescription($value)
 * @method static Builder<static>|Move whereElaboration($value)
 * @method static Builder<static>|Move whereFrequency($value)
 * @method static Builder<static>|Move whereId($value)
 * @method static Builder<static>|Move whereName($value)
 * @method static Builder<static>|Move wherePlaybook($value)
 * @method static Builder<static>|Move wherePrerequisite($value)
 * @method static Builder<static>|Move whereStat($value)
 * @method static Builder<static>|Move whereTier($value)
 * @mixin Eloquent
 */
class Move extends Model
{
    public $timestamps = false;
}
