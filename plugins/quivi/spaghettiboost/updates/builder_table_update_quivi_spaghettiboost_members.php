<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostMembers extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_members', function($table)
        {
            $table->integer('site_root_id')->nullable()->after('extra');
            $table->integer('site_id')->nullable()->after('extra');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_members', function($table)
        {
            $table->dropColumn('site_id');
            $table->dropColumn('site_root_id');
        });
    }
}