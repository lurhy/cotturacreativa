<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteFormsSubmissionsMessages extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms_submissions_messages', function($table)
        {
            $table->dateTime('error_at')->nullable()->after('sent_at');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms_submissions_messages', function($table)
        {
            $table->dropColumn('error_at');
        });
    }
}
