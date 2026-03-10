<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsitePages extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_pages', function($table)
        {
            $table->string('template', 255)->after('page_id')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_pages', function($table)
        {
            $table->dropColumn('template');
        });
    }
}
