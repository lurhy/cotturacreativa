<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostCalls extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_calls', function($table)
        {
            $table->text('spaghetti_meta_title')->nullable()->after('extra');
            $table->text('spaghetti_meta_description')->nullable()->after('extra');
            $table->text('spaghetti_keywords')->nullable()->after('extra');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_calls', function($table)
        {
            $table->dropColumn('123');
        });
    }
}
