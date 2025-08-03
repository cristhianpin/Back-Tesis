<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("CREATE SEQUENCE IF NOT EXISTS enrollments_order_id_seq START 1;");

        Schema::create('enrollments', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->unsignedBigInteger('order_id')->unique()->default(DB::raw("nextval('enrollments_order_id_seq')"));

            $table->foreignUuid('user_detail_id')->constrained('user_details')->onDelete('cascade');
            $table->foreignUuid('course_id')->constrained('courses')->onDelete('cascade');

            $table->timestamp('enrolled_at')->nullable();
            $table->string('status')->default('PENDIENTE');
            $table->string('receipt_path')->nullable();
            $table->string('contract_path')->nullable();
            $table->string('pre_contract_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
        DB::statement("DROP SEQUENCE IF EXISTS enrollments_order_id_seq;");
    }
};

