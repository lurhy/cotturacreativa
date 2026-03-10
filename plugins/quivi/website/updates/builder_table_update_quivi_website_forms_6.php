<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms6 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->integer('max_results')->nullable()->after('date_to');
            $table->string('submit_label', 255)->nullable()->after('cta');
            $table->text('message')->nullable()->after('send_email');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('max_results');
            $table->dropColumn('submit_label');
            $table->dropColumn('message');
        });
    }
}
