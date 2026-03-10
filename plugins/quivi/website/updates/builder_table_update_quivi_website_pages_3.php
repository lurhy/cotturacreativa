<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsitePages3 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_pages', function($table)
        {
            $table->boolean('is_visible')->default(true)->after('is_pubished');
            $table->renameColumn('is_pubished', 'is_published');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_pages', function($table)
        {
            $table->dropColumn('is_visible');
            $table->renameColumn('is_published', 'is_pubished');
        });
    }
}
