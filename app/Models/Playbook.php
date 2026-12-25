<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $name
 * @property string $phrase
 * @property string|null $range
 * @property string $intro
 * @property string $atCreation
 * @property string|null $classFeats
 * @property int $pow
 * @property int $ele
 * @property int $gen
 * @property int $glam
 * @property int $biz
 * @property string $resonant
 * @property string|null $dissonant
 * @property string $startMoves
 * @property string $advMoves
 * @property string $masterMoves
 * @property string $about
 * @property string|null $examples
 * @method static Builder<static>|Playbook newModelQuery()
 * @method static Builder<static>|Playbook newQuery()
 * @method static Builder<static>|Playbook query()
 * @method static Builder<static>|Playbook whereAbout($value)
 * @method static Builder<static>|Playbook whereAdvMoves($value)
 * @method static Builder<static>|Playbook whereAtCreation($value)
 * @method static Builder<static>|Playbook whereBiz($value)
 * @method static Builder<static>|Playbook whereClassFeats($value)
 * @method static Builder<static>|Playbook whereDissonant($value)
 * @method static Builder<static>|Playbook whereEle($value)
 * @method static Builder<static>|Playbook whereExamples($value)
 * @method static Builder<static>|Playbook whereGen($value)
 * @method static Builder<static>|Playbook whereGlam($value)
 * @method static Builder<static>|Playbook whereIntro($value)
 * @method static Builder<static>|Playbook whereMasterMoves($value)
 * @method static Builder<static>|Playbook whereName($value)
 * @method static Builder<static>|Playbook wherePhrase($value)
 * @method static Builder<static>|Playbook wherePow($value)
 * @method static Builder<static>|Playbook whereRange($value)
 * @method static Builder<static>|Playbook whereResonant($value)
 * @method static Builder<static>|Playbook whereStartMoves($value)
 * @mixin Eloquent
 */
class Playbook extends Model
{
    protected $primaryKey = 'name';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}
