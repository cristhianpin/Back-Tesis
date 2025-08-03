<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('table_preferences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('table_name')->index();
            $table->boolean('pageable')->default(true);
            $table->integer('page_size')->default(5);
            $table->boolean('sortable')->default(true);
            $table->boolean('reorderable')->default(true);
            $table->boolean('resizable')->default(true);
            $table->boolean('filterable')->default(true);
            $table->boolean('global_filter')->default(true);
            $table->boolean('exportable')->default(true);
            $table->boolean('pdf_export')->default(true);
            $table->boolean('xls_export')->default(true);
            $table->boolean('csv_export')->default(true);
            $table->text('cols')->nullable();
            $table->text('selected_cols')->nullable();
            $table->uuid('user_id');
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps(2);

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_preferences');
    }
};
