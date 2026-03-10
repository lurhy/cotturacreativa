<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms14 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->text('extra')->nullable()->after('max_results');
            
            $table->text('categories')->nullable()->after('name');
            $table->string('slug')->nullable()->after('name');
            
            $table->boolean('highlight')->nullable()->after('max_results');
            $table->boolean('published')->nullable()->after('max_results');
            $table->boolean('privacy')->nullable()->after('max_results');
            $table->boolean('newsletter')->nullable()->after('max_results');

            $table->text('content')->nullable()->after('max_results');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('slug');
            $table->dropColumn('published');
            $table->dropColumn('highlight');
            $table->dropColumn('categories');
            $table->dropColumn('extra');
            $table->dropColumn('content');
            $table->dropColumn('privacy');
            $table->dropColumn('newsletter');
        });
    }
}