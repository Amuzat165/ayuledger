<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeInventoryTypeNameUniquePerBusiness extends Migration
{
    public function up()
    {
        Schema::table('inventory_types', function (Blueprint $table) {
            $table->dropUnique('inventory_types_name_unique');
            $table->unique(['business_id', 'name'], 'inventory_types_business_name_unique');
        });
    }

    public function down()
    {
        Schema::table('inventory_types', function (Blueprint $table) {
            $table->dropUnique('inventory_types_business_name_unique');
            $table->unique('name', 'inventory_types_name_unique');
        });
    }
}
