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
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'order_id')) {
                $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('transactions', 'due_date')) {
                $table->date('due_date')->nullable();
            }
            if (!Schema::hasColumn('transactions', 'condition')) {
                $table->enum('condition', ['normal', 'rusak'])->nullable();
            }
            if (!Schema::hasColumn('transactions', 'penalty_amount')) {
                $table->decimal('penalty_amount', 10, 2)->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'order_id')) {
                $table->dropConstrainedForeignId('order_id');
            }
            $columns = [];
            if (Schema::hasColumn('transactions', 'due_date')) $columns[] = 'due_date';
            if (Schema::hasColumn('transactions', 'condition')) $columns[] = 'condition';
            if (Schema::hasColumn('transactions', 'penalty_amount')) $columns[] = 'penalty_amount';
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
