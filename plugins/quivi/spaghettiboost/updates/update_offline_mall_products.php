<?php namespace Quivi\Spaghettiboost\Updates;

use October\Rain\Database\Updates\Migration;
use Schema;

class UpdateOfflineMallProducts extends Migration
{
    public function up()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->dateTime('spaghetti_producted_at')->nullable();
            $table->string('spaghetti_size_category')->nullable();
            $table->integer('spaghetti_material_id')->nullable();
            $table->integer('spaghetti_format_id')->nullable();
        });
    }

public function down()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->dropColumn('spaghetti_producted_at');
            $table->dropColumn('spaghetti_size_category');
            $table->dropColumn('spaghetti_material_id');
            $table->dropColumn('spaghetti_format_id');
        });
    }
}