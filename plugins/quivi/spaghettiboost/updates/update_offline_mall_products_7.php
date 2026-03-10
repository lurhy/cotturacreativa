<?php namespace Quivi\Spaghettiboost\Updates;

use October\Rain\Database\Updates\Migration;
use Schema;

class UpdateOfflineMallProducts7 extends Migration
{
    public function up()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->text('spaghetti_keywords')->nullable();
            $table->text('spaghetti_meta_description')->nullable();
            $table->text('spaghetti_meta_title')->nullable();
        });
    }

public function down()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->dropColumn('spaghetti_meta_title');
            $table->dropColumn('spaghetti_meta_description');
            $table->dropColumn('spaghetti_keywords');
        });
    }
}