<?php namespace Quivi\Website\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviWebsitePageBlocks extends Migration
{
    public function up()
    {
        Schema::create('quivi_website_page_blocks', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('page_id');
            $table->string('partial', 255);
            $table->text('description');
            $table->text('data')->nullable();
            $table->text('aspect')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quivi_website_page_blocks');
    }
}