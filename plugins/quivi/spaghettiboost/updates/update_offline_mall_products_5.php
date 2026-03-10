<?php namespace Quivi\Spaghettiboost\Updates;

use October\Rain\Database\Updates\Migration;
use Schema;

class UpdateOfflineMallProducts5 extends Migration
{
    public function up()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->integer('spaghetti_sort_order')->default(1)->nullable();
        });
    }

public function down()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->dropColumn('spaghetti_sort_order');
        });
    }
}