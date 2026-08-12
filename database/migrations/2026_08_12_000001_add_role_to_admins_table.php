<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddRoleToAdminsTable extends Migration
{
    public function up()
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('role', 50)->default('editor')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
        });

        DB::table('admins')->update([
            'role' => 'super_admin',
            'is_active' => true,
        ]);
    }

    public function down()
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
}
