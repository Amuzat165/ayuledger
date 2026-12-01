<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsTenantUserToUsers extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'is_tenant_user')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_tenant_user')->default(false);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'is_tenant_user')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_tenant_user');
            });
        }
    }
}
