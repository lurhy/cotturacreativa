<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteFormsMessages extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms_messages', function($table)
        {
            $table->dateTime('sent_at')->nullable()->after('send_at');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms_messages', function($table)
        {
            $table->dropColumn('sent_at');
        });
    }
}
