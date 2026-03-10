<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviWebsiteFormsSubmissionsMessages extends Migration
{
    public function up()
    {
        Schema::create('quivi_website_forms_submissions_messages', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('form_id')->unsigned();
            $table->integer('submission_id')->unsigned();
            $table->integer('message_id')->unsigned();
            $table->dateTime('sent_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_website_forms_submissions_messages');
    }
}
