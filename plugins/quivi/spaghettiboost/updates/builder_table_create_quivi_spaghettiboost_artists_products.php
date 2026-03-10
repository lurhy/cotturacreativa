<?php namespace Quivi\Spaghettiboost\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateQuiviSpaghettiboostArtistsProducts extends Migration
{
    public function up()
    {
        Schema::create('quivi_spaghettiboost_artists_products', function($table)
        {
            $table->integer('artist_id')->unsigned();
            $table->integer('product_id')->unsigned();
            $table->primary(['artist_id','product_id']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quivi_spaghettiboost_artists_products');
    }
}