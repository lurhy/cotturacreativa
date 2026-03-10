<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostPostsTags extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_posts_tags', function($table)
        {
            $table->integer('post_id')->unsigned();
            $table->integer('tag_id')->unsigned();
            $table->primary(['post_id','tag_id']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_posts_tags');
    }
}