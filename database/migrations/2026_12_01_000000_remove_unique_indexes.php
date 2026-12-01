<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RemoveUniqueIndexes extends Migration
{
    public function up()
    {
        $schemaManager = DB::connection()->getDoctrineSchemaManager();

        foreach ($schemaManager->listTableNames() as $tableName) {
            foreach ($schemaManager->listTableIndexes($tableName) as $index) {
                if (!$index->isUnique() || $index->isPrimary()) {
                    continue;
                }

                $indexName = $index->getName();
                Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                    $table->dropUnique($indexName);
                });
            }
        }
    }

    public function down()
    {
        throw new RuntimeException('Unique indexes cannot be restored after duplicate values may have been inserted.');
    }
}
