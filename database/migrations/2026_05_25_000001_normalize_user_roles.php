<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('users')) {
            return;
        }

        $map = [
            '' => 'technician',
            'superadmin' => 'admin',
            'magasinier' => 'storekeeper',
            'technicien' => 'technician',
        ];

        foreach ($map as $from => $to) {
            DB::table('users')->where('role', $from)->update(['role' => $to]);
        }

        DB::table('users')
            ->whereNull('role')
            ->update(['role' => 'technician']);
    }

    public function down(): void
    {
        //
    }
};
