<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms5 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dateTime('date_from')->nullable()->after('email');
            $table->dateTime('date_to')->nullable()->after('date_from');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('date_from');
            $table->dropColumn('date_to');
        });
    }
}
