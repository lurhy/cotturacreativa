<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostPosts5 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->dropColumn('site_id');
            $table->dropColumn('site_root_id');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->integer('site_id')->nullable();
            $table->integer('site_root_id')->nullable();
            
        });
    }
}