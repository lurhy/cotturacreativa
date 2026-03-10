<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostMembers extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_members', function($table)
        {
            $table->increments('id')->unsigned();

            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('slug')->nullable();
            $table->string('role')->nullable();
            
            $table->text('bio')->nullable();
            
            $table->boolean('highlight')->nullable();
            
            $table->text('extra')->nullable();

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_members');
    }
}