<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteFormsSubmissions6 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms_submissions', function($table)
        {
            $table->dateTime('booking_at')->nullable()->after('newsletter');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms_submissions', function($table)
        {
            $table->dropColumn('booking_at');
        });
    }
}
