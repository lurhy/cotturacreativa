<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsitePages4 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_pages', function($table)
        {
            $table->string('og_image', 255)->nullable()->after('meta_keywords');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_pages', function($table)
        {
            $table->dropColumn('og_image');
        });
    }
}
