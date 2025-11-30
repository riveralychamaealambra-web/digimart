<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // ADD ONLY THESE — since phone & birthdate already exist
            if (!Schema::hasColumn('users', 'address_line')) {
                $table->string('address_line')->nullable()->after('birthdate');
            }

            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('address_line');
            }

            if (!Schema::hasColumn('users', 'province')) {
                $table->string('province')->nullable()->after('city');
            }

            if (!Schema::hasColumn('users', 'zip')) {
                $table->string('zip')->nullable()->after('province');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'address_line',
                'city',
                'province',
                'zip',
            ]);
        });
    }
};
