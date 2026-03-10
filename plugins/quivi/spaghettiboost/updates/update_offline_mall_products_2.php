<?php namespace Quivi\Spaghettiboost\Updates;

use October\Rain\Database\Updates\Migration;
use Schema;

class UpdateOfflineMallProducts2 extends Migration
{
    public function up()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->boolean('spaghetti_show_related')->nullable();
            $table->boolean('spaghetti_show_others')->nullable();
        });
    }

public function down()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->dropColumn('spaghetti_show_related');
            $table->dropColumn('spaghetti_show_others');
        });
    }
}