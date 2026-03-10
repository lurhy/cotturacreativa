<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms8 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->string('sender', 191)->nullable()->after('email');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('sender');
        });
    }
}
