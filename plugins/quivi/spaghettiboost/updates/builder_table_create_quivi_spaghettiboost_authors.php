<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostAuthors extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_authors', function($table)
        {
            $table->increments('id')->unsigned();
            $table->integer('user_id')->nullable()->unsigned();
            $table->string('firstname', 255);
            $table->string('lastname', 255);
            $table->string('slug', 255);
            $table->string('email', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('social')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_authors');
    }
}
