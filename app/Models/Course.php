<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
/**
 * @method static where(string $string, mixed $table_name)
 * @method static create(array $array)
 * @property false|mixed $is_enabled
 * @property false|mixed $deleted_by
 * @property mixed $tags
 */
class Course extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'modality',
        'total_seats',
        'available_seats',
        'start_date',
        'end_date',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_enabled',
        'tags',
        'period'
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    /**
     * Relación con los módulos o planes de estudio.
     */
    public function studyPlans(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CourseStudyPlan::class);
    }

    /**
     * Slug automático si no se pasa en el seeder o en formularios.
     */
    protected static function booted(): void
    {
        static::creating(function ($course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->name);
            }
        });
    }
}
