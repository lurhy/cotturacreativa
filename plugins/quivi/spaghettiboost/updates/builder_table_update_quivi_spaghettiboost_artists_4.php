<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostArtists4 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_artists', function($table)
        {
            $table->boolean('enable_focus')->after('in_roster')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_artists', function($table)
        {
            $table->dropColumn('enable_focus');
        });
    }
}
