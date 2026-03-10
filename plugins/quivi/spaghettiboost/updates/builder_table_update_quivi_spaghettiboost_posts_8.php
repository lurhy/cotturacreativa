<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviSpaghettiboostPosts8 extends Migration
{
    public function up()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->text('spaghetti_keywords')->nullable()->after('site_root_id');
            $table->text('spaghetti_meta_description')->nullable()->after('site_root_id');
            $table->text('spaghetti_meta_title')->nullable()->after('site_root_id');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_spaghettiboost_posts', function($table)
        {
            $table->dropColumn('spaghetti_keywords');
            $table->dropColumn('spaghetti_meta_description');
            $table->dropColumn('spaghetti_meta_title');
        });
    }
}
