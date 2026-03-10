<?php namespace Quivi\Spaghettiboost\Updates;

use October\Rain\Database\Updates\Migration;
use Schema;

class UpdateOfflineMallProducts3 extends Migration
{
    public function up()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->boolean('spaghetti_hide_price')->nullable();
        });
    }

public function down()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->dropColumn('spaghetti_hide_price');
        });
    }
}