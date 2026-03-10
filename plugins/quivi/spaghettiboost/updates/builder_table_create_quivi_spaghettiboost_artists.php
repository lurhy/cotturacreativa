<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostArtists extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_artists', function($table)
        {
            $table->increments('id')->unsigned();
            
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();

            $table->string('nickname')->nullable();

            $table->string('slug')->nullable();

            $table->string('birthdate')->nullable();
            $table->string('birthplace_country')->nullable();
            $table->string('birthplace_city')->nullable();
            $table->string('gender')->nullable();

            $table->text('bio')->nullable();
            $table->text('content')->nullable();
            $table->text('cv_entries')->nullable();
            $table->text('cv_articles')->nullable();
            $table->string('email')->nullable();
            $table->boolean('in_roster')->nullable();
            
            $table->boolean('privacy_policy')->nullable();
            $table->boolean('newsletter')->nullable();
            
            $table->boolean('published')->nullable();
            $table->boolean('highlight')->nullable();
            
            $table->integer('call_id')->nullable();

            $table->text('extra')->nullable();

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_artists');
    }
}