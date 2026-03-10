<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms9 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->string('feedback', 1024)->nullable()->after('template');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('feedback');
        });
    }
}
