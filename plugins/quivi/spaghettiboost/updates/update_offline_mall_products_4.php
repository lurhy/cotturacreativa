<?php namespace Quivi\Spaghettiboost\Updates;

use October\Rain\Database\Updates\Migration;
use Schema;

class UpdateOfflineMallProducts4 extends Migration
{
    public function up()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->text('spaghetti_external')->nullable();
        });
    }

public function down()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->dropColumn('spaghetti_external');
        });
    }
}