<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateQuiviWebsiteForms10 extends Migration
{
    public function up()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->boolean('is_booking')->default(0)->after('is_reserved_albo');
            $table->integer('booking_slot')->nullable()->after('date_to');
        });
    }
    
    public function down()
    {
        Schema::table('quivi_website_forms', function($table)
        {
            $table->dropColumn('is_booking');
            $table->dropColumn('booking_slot');
        });
    }
}
