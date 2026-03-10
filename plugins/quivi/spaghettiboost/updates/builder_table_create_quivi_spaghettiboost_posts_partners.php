<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostPostsPartners extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_posts_partners', function($table)
        {
                $table->integer('post_id')->unsigned();
                $table->integer('partner_id')->unsigned();
                $table->unique(['post_id', 'partner_id'], 'post_partner');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_posts_partners');
    }
}