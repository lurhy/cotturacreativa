<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteFormsSubmissions2 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms_submissions', function($table)
        {
            $table->string('phone', 45)->nullable()->after('email');
            $table->integer('matricola')->nullable()->after('phone');
            $table->integer('user_id')->nullable()->unsigned()->after('form_id');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms_submissions', function($table)
        {
            $table->dropColumn('phone');
            $table->dropColumn('matricola');
            $table->dropColumn('user_id');
        });
    }
}
