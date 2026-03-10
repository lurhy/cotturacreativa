<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostPostcategories2 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_postcategories', function($table)
        {
            // La traduzione verrà gestita con il metodo standard translatable di Rainlab e non Multisites
            $table->dropColumn('site_id');
            $table->dropColumn('site_root_id');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_postcategories', function($table)
        {
            $table->integer('site_id')->nullable();
            $table->integer('site_root_id')->nullable();
        });
    }
}
