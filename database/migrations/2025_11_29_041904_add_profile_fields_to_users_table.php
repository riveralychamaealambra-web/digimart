<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Personal info
            $table->string('phone')->nullable()->after('email');
            $table->date('birthdate')->nullable()->after('phone');

            // Address info
            $table->string('address_line')->nullable()->after('birthdate');
            $table->string('city')->nullable()->after('address_line');
            $table->string('province')->nullable()->after('city');
            $table->string('zip')->nullable()->after('province');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'birthdate',
                'address_line',
                'city',
                'province',
                'zip'
            ]);
        });
    }
};
