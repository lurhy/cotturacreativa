<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostProductsMaterials extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_products_materials', function($table)
        {
            $table->integer('product_id')->unsigned();
            $table->integer('material_id')->unsigned();
            $table->integer('sort_order')->default(1);
            $table->primary(['product_id','material_id']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_products_materials');
    }
}
