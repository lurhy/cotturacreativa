<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostPostsCategories extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_posts_categories', function($table)
        {
            $table->integer('post_id')->unsigned();
            $table->integer('category_id')->unsigned();
            $table->primary(['post_id','category_id']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_posts_categories');
    }
}