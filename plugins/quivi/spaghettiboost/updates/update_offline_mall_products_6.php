<?php namespace Quivi\Spaghettiboost\Updates;

use October\Rain\Database\Updates\Migration;
use Schema;

class UpdateOfflineMallProducts6 extends Migration
{
    public function up()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->boolean('spaghetti_is_preorder')->default(false);
            $table->text('spaghetti_preorder_info')->nullable();
            $table->text('spaghetti_preorder_disclaimer')->nullable();
            $table->date('spaghetti_preorder_deadline')->nullable();
            $table->string('spaghetti_preorder_delivery',255)->nullable();
        });
    }

public function down()
    {
        Schema::table('offline_mall_products', function($table)
        {
            $table->dropColumn('spaghetti_is_preorder');
            $table->dropColumn('spaghetti_preorder_info');
            $table->dropColumn('spaghetti_preorder_disclaimer');
            $table->dropColumn('spaghetti_preorder_deadline');
            $table->dropColumn('spaghetti_preorder_delivery');
        });
    }
}