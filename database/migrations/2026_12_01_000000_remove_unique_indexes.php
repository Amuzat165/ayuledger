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
        $foreignKeyColumnsByTable = [];

        foreach ($schemaManager->listTableNames() as $tableName) {
            foreach ($schemaManager->listTableForeignKeys($tableName) as $foreignKey) {
                $foreignKeyColumnsByTable[$tableName][] = $foreignKey->getLocalColumns();
                $foreignKeyColumnsByTable[$foreignKey->getForeignTableName()][] = $foreignKey->getForeignColumns();
            }
        }

        foreach ($schemaManager->listTableNames() as $tableName) {
            foreach ($schemaManager->listTableIndexes($tableName) as $index) {
                if (!$index->isUnique() || $index->isPrimary()) {
                    continue;
                }

                if ($tableName === 'business_settings' && $index->getColumns() === ['tenant_id']) {
                    continue;
                }

                if ($this->supportsForeignKey($index->getColumns(), $foreignKeyColumnsByTable[$tableName] ?? [])) {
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

    private function supportsForeignKey(array $indexColumns, array $foreignKeyColumnSets): bool
    {
        foreach ($foreignKeyColumnSets as $foreignKeyColumns) {
            if ($foreignKeyColumns && array_slice($indexColumns, 0, count($foreignKeyColumns)) === $foreignKeyColumns) {
                return true;
            }
        }

        return false;
    }
}
