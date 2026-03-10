<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms11 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dateTime('booking_date')->nullable()->after('date_to');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('booking_date');
        });
    }
}
