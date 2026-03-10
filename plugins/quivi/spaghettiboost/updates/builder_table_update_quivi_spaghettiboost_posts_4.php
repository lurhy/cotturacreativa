<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostPosts4 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->string('subtitle')->nullable()->after('title');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->dropColumn('subtitle');
        });
    }
}
