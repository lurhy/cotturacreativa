<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostTags extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_tags', function($table)
        {
            $table->string('slug', 255)->nullable()->after('name');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_tags', function($table)
        {
            $table->dropColumn('slug');
        });
    }
}
