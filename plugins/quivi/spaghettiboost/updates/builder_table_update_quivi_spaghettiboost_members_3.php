<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostMembers3 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_members', function($table)
        {
            $table->text('spaghetti_keywords')->nullable()->after('extra');
            $table->text('spaghetti_meta_description')->nullable()->after('extra');
            $table->text('spaghetti_meta_title')->nullable()->after('extra');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_members', function($table)
        {
            $table->dropColumn('spaghetti_keywords');
            $table->dropColumn('spaghetti_meta_description');
            $table->dropColumn('spaghetti_meta_title');
        });
    }
}
