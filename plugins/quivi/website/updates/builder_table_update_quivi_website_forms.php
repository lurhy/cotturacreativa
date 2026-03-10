<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->mediumtext('fields')->nullable()->after('description');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('fields');
        });
    }
}
