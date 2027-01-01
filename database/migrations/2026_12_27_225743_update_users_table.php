<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'firstname');
            $table->string('lastname', 60)->after('firstname');
            $table->string('login', 30)->after('id');
            $table->string('langue', 2);
            $table->enum('role', ['admin','member','affiliate','press',])->default('member');
            $table->unique('login', 'users_login_unique');
        });

       Schema::table('users', function (Blueprint $table) {
            $table->string('firstname', 60)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_login_unique');
            $table->dropColumn(['role', 'langue', 'login', 'lastname']);
            $table->string('firstname', 255)->change();
            $table->renameColumn('firstname', 'name');
        });
    }
};
