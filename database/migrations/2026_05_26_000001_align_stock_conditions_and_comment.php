<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('stock', 'quantity_good')) {
            Schema::table('stock', function (Blueprint $table) {
                $table->unsignedInteger('quantity_new')->nullable()->after('condition');
                $table->unsignedInteger('quantity_repaired')->nullable()->after('quantity_new');
                $table->unsignedInteger('quantity_reused')->nullable()->after('quantity_repaired');
            });

            DB::table('stock')->whereNull('serial_number')->update([
                'quantity_new' => DB::raw('quantity_good'),
                'quantity_reused' => DB::raw('quantity_defective'),
                'quantity_repaired' => 0,
            ]);

            DB::table('stock')->where('condition', 'good')->update(['condition' => 'new']);
            DB::table('stock')->where('condition', 'defective')->update(['condition' => 'reused']);

            Schema::table('stock', function (Blueprint $table) {
                $table->dropColumn(['quantity_good', 'quantity_defective']);
            });

            DB::statement("ALTER TABLE `stock` MODIFY COLUMN `condition` ENUM('new', 'repaired', 'reused') NULL");
        }

        if (! Schema::hasColumn('stock', 'comment')) {
            Schema::table('stock', function (Blueprint $table) {
                $table->text('comment')->nullable()->after('quantity_reused');
            });
        }

        if (Schema::hasColumn('supplies', 'quantity_good')) {
            Schema::table('supplies', function (Blueprint $table) {
                $table->unsignedInteger('quantity_new')->nullable()->after('condition');
                $table->unsignedInteger('quantity_repaired')->nullable()->after('quantity_new');
                $table->unsignedInteger('quantity_reused')->nullable()->after('quantity_repaired');
            });

            DB::table('supplies')->whereNull('serial_number')->update([
                'quantity_new' => DB::raw('quantity_good'),
                'quantity_reused' => DB::raw('quantity_defective'),
                'quantity_repaired' => 0,
            ]);

            DB::table('supplies')->where('condition', 'good')->update(['condition' => 'new']);
            DB::table('supplies')->where('condition', 'defective')->update(['condition' => 'reused']);

            Schema::table('supplies', function (Blueprint $table) {
                $table->dropColumn(['quantity_good', 'quantity_defective']);
            });

            DB::statement("ALTER TABLE `supplies` MODIFY COLUMN `condition` ENUM('new', 'repaired', 'reused') NULL");
        }

        if (! Schema::hasColumn('users', 'last_seen_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('last_seen_at')->nullable()->after('is_active');
            });
        }

        DB::table('spares')->where('unit', 'pièce')->update(['unit' => 'piece']);
    }

    public function down(): void
    {
        // Migration de données : pas de retour arrière automatique.
    }
};
