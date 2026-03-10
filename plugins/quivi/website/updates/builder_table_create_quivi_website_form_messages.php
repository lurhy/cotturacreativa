<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviWebsiteFormMessages extends Migration
{
    public function up()
    {
        Schema::create('quivi_website_forms_messages', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('form_id')->unsigned();
            $table->string('subject', 512);
            $table->text('message');
            $table->string('status')->default('draft');
            $table->dateTime('send_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_website_forms_messages');
    }
}
