<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostPosts7 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->text('spreaker')->nullable()->after('iframe');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->dropColumn('spreaker');
        });
    }
}
