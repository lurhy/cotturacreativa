<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostMembers2 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_members', function($table)
        {
            $table->text('subtitle')->nullable()->after('lastname');
            $table->text('social')->nullable()->after('bio');
        });
    }

    public function down()
    {
        Schema::table('quivi_spaghettiboost_members', function($table)
        {
            $table->dropColumn('social');
            $table->dropColumn('subtitle');
        });
    }
}