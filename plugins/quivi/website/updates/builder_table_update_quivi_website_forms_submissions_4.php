<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteFormsSubmissions4 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms_submissions', function($table)
        {
            $table->string('codfis', 45)->nullable()->after('email');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms_submissions', function($table)
        {
            $table->dropColumn('codfis');
        });
    }
}
