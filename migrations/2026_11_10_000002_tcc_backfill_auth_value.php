<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Capsule\Manager as Capsule;

class TccBackfillAuthValue extends Migration
{
    private $tableName = 'tcc';

    public function up()
    {
        $db = Capsule::connection();

        // Legacy rows predating auth_value: map boolean allowed → Apple-style auth_value.
        // Loses unknown/limited distinction for old data until the next client check-in.
        $db->table($this->tableName)
            ->whereNull('auth_value')
            ->where('allowed', 1)
            ->update(['auth_value' => 2]);

        $db->table($this->tableName)
            ->whereNull('auth_value')
            ->where('allowed', 0)
            ->update(['auth_value' => 0]);
    }

    public function down()
    {
        // Do not clear auth_value — may include values written by newer clients.
    }
}
