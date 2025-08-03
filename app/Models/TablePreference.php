<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, mixed $table_name)
 */
class TablePreference extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'table_name',
        'pageable',
        'page_size',
        'sortable',
        'reorderable',
        'resizable',
        'filterable',
        'global_filter',
        'exportable',
        'pdf_export',
        'xls_export',
        'csv_export',
        'cols',
        'selected_cols',
        'user_id',
        'created_by',
        'updated_by',
        'is_active'
    ];

    protected $casts = [
        'pageable' => 'boolean',
        'sortable' => 'boolean',
        'reorderable' => 'boolean',
        'resizable' => 'boolean',
        'filterable' => 'boolean',
        'global_filter' => 'boolean',
        'exportable' => 'boolean',
        'pdf_export' => 'boolean',
        'xls_export' => 'boolean',
        'csv_export' => 'boolean',
        'is_active' => 'boolean'
    ];
}
