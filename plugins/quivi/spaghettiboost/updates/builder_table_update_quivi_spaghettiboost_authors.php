<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostAuthors extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_authors', function($table)
        {
            $table->text('extra')->nullable()->after('social');
            $table->string('posts_link')->nullable()->after('social');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_authors', function($table)
        {
            $table->dropColumn('posts_link');
            $table->dropColumn('extra');
        });
    }
}
