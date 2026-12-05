<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class IntakeClass extends Model
{
    protected $fillable = ['intake_id', 'name', 'available'];

    protected function casts(): array
    {
        return ['available' => 'boolean'];
    }

    private const SCHOOL_CLASSES = [
        'Day Care' => ['day care', 'daycare'],
        'Baby Class' => ['baby class', 'baby'],
        'Middle Class' => ['middle class', 'middle'],
        'Top Class' => ['top class', 'top'],
        'Primary 1' => ['primary 1', 'p1', 'p.1'],
        'Primary 2' => ['primary 2', 'p2', 'p.2'],
        'Primary 3' => ['primary 3', 'p3', 'p.3'],
        'Primary 4' => ['primary 4', 'p4', 'p.4'],
        'Primary 5' => ['primary 5', 'p5', 'p.5'],
        'Primary 6' => ['primary 6', 'p6', 'p.6'],
        'Primary 7' => ['primary 7', 'p7', 'p.7'],
    ];

    public static function openSchoolClasses(Intake $intake): void
    {
        $existing = $intake->classes()->get();

        foreach (self::SCHOOL_CLASSES as $name => $aliases) {
            $class = $existing->first(fn (self $class) => in_array(Str::lower(trim($class->name)), $aliases, true));
            ($class ?? $intake->classes()->make(['name' => $name]))->fill(['available' => true])->save();
        }
    }

    public static function educationLevel(string $name): string
    {
        return preg_match('/^(primary\s+|p\.?\s*)[1-7]$/i', trim($name)) ? 'Primary' : 'Pre-primary';
    }

    #[Scope]
    protected function inSchoolOrder(Builder $query): void
    {
        $clauses = [];
        $names = [];

        foreach (array_values(self::SCHOOL_CLASSES) as $position => $aliases) {
            foreach ($aliases as $alias) {
                $clauses[] = 'when ? then '.($position + 1);
                $names[] = $alias;
            }
        }

        $query->orderByRaw('case lower(trim(name)) '.implode(' ', $clauses).' else 99 end', $names)->orderBy('name');
    }

    public function intake(): BelongsTo
    {
        return $this->belongsTo(Intake::class);
    }
}
