<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostPosts3 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->dateTime('publish_date')->nullable()->after('extra');
            $table->dropColumn('published_date');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->dropColumn('publish_date');
            $table->string('published_date', 255)->nullable();
        });
    }
}