<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, mixed $table_name)
 * @property mixed $id
 * @property mixed $receipt_path
 * @property mixed $status
 */
class Enrollment extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_detail_id',
        'course_id',
        'enrolled_at',
        'receipt_path',
        'contract_path',
        'pre_contract_path',
        'status',
        'order_id'
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
    ];

    public function userDetail(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }

    public function course(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
