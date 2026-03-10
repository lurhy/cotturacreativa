<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostCallsCallscategories extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_calls_callscategories', function($table)
        {
            $table->integer('call_id')->unsigned();
            $table->integer('callcategory_id')->unsigned();
            $table->primary(['call_id','callcategory_id']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_calls_callscategories');
    }
}
