<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Capsule\Manager as Capsule;

class TccAddAuthValue extends Migration
{
    private $tableName = 'tcc';

    public function up()
    {
        $capsule = new Capsule();
        $capsule::schema()->table($this->tableName, function (Blueprint $table) {
            // Apple TCC.db: 0 denied, 1 unknown, 2 allowed, 3 limited.
            // Module extension: 4 = MDM AllowStandardUserToSetSystemService (not a grant/deny).
            $table->integer('auth_value')->nullable();
            $table->index('auth_value');
        });
    }

    public function down()
    {
        $capsule = new Capsule();
        $capsule::schema()->table($this->tableName, function (Blueprint $table) {
            $table->dropColumn('auth_value');
        });
    }
}
