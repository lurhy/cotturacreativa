<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostCalls extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_calls', function($table)
        {
            $table->increments('id')->unsigned();
                $table->string('title', 255)->nullable();
                $table->string('slug', 255)->nullable();
                $table->text('subtitle')->nullable();
                $table->text('content')->nullable();
                $table->text('links')->nullable();
                $table->date('date_from')->nullable();
                $table->date('date_to')->nullable();
                $table->boolean('highlight')->nullable();
                $table->boolean('published')->nullable();
                $table->text('extra')->nullable();
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_calls');
    }
}