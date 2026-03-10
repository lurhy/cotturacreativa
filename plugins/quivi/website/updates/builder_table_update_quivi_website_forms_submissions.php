<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteFormsSubmissions extends Migration
{
    public function up()
    {
        Schema::rename('quivi_website_forms_data', 'quivi_website_forms_submissions');
    }
    
    public function down()
    {
        Schema::rename('quivi_website_forms_submissions', 'quivi_website_forms_data');
    }
}
