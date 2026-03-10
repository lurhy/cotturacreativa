<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsitePages2 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_pages', function($table)
        {
            $table->boolean('breadcrumb_enabled')->default(1)->after('meta_keywords');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_pages', function($table)
        {
            $table->dropColumn('breadcrumb_enabled');
        });
    }
}
