<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostTickets extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_tickets', function($table)
        {
            $table->increments('id')->unsigned();
            
            $table->string('email')->nullable();
            $table->text('content')->nullable();
            $table->text('notes')->nullable();
            
            $table->integer('product_id')->nullable();
            
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_tickets');
    }
}