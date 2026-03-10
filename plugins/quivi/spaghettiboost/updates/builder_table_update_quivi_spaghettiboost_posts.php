<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostPosts extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->integer('category_id')->nullable()->after('published_date');
            $table->dropColumn('category');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->dropColumn('category_id');
            $table->text('category')->nullable();
        });
    }
}
