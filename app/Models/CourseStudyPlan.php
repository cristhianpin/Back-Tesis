<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @method static create(array $array)
 * @property false|mixed $is_enabled
 * @method static where(string $string, mixed $id)
 */
class CourseStudyPlan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'id',
        'course_id',
        'title',
        'description',
        'order',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_enabled',
    ];

    protected $casts = [
        'is_enabled' => 'boolean'
    ];


    public function course(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
