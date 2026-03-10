<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostMaterials extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_materials', function($table)
        {
            $table->increments('id')->unsigned();
            
            $table->string('name')->nullable();
            
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_materials');
    }
}
