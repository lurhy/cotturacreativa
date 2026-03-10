<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms3 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->boolean('is_reserved_user')->nullable()->after('email');
            $table->boolean('is_reserved_albo')->nullable()->after('is_reserved_user');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('is_reserved_user');
            $table->dropColumn('is_reserved_albo');
        });
    }
}
