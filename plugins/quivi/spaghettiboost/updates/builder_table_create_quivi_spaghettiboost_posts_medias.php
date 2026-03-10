<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostPostsMedias extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_posts_medias', function($table)
        {
                $table->integer('post_id')->unsigned();
                $table->integer('media_id')->unsigned();
                $table->unique(['post_id', 'media_id'], 'post_media');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_posts_medias');
    }
}
