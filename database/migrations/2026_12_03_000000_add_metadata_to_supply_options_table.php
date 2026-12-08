<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supply_options', function (Blueprint $table): void {
            $table->boolean('is_required')->default(false)->after('sort_order');
            $table->string('input_type', 20)->default('select')->after('is_required');
            $table->boolean('allow_multiple')->default(false)->after('input_type');
            $table->boolean('is_active')->default(true)->after('allow_multiple');
            $table->string('description', 255)->nullable()->after('is_active');
            $table->foreignId('updated_by')->nullable()->after('description')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('supply_options', function (Blueprint $table): void {
            $table->dropForeign(['updated_by']);
            $table->dropColumn([
                'is_required',
                'input_type',
                'allow_multiple',
                'is_active',
                'description',
                'updated_by',
            ]);
        });
    }
};
