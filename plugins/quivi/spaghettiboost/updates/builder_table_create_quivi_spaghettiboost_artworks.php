<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostArtworks extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_artworks', function($table)
        {
            $table->increments('id')->unsigned();

            $table->string('title')->nullable();
            $table->string('slug')->nullable();

            $table->date('date')->nullable();
            $table->string('size')->nullable();
            $table->text('description')->nullable();
            
            $table->boolean('published')->nullable();
            $table->boolean('highlight')->nullable();

            $table->text('extra')->nullable();

            $table->integer('product_id')->nullable();

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_artworks');
    }
}