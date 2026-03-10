<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostPosts extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_posts', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('title')->nullable();
            $table->string('slug')->nullable();
            $table->string('published_date')->nullable();
            $table->text('category')->nullable();
            $table->text('content')->nullable();
            $table->text('iframe')->nullable();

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
        Schema::dropIfExists('quivi_spaghettiboost_posts');
    }
}