<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostRegistrations extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_registrations', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->dateTime('datebirth')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('attitudes')->nullable();
            $table->boolean('privacy_policy')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_registrations');
    }
}