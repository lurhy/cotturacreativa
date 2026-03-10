<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteFormsSubmissions3 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms_submissions', function($table)
        {
            $table->boolean('privacy')->default(0)->change();
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms_submissions', function($table)
        {
            $table->boolean('privacy')->default(null)->change();
        });
    }
}
