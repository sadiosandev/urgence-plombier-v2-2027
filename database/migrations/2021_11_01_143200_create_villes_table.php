<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateVillesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('villes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('ville_name');
            $table->string('link_label');
            $table->string('slug');
            $table->boolean('is_ville');
            $table->integer('parent')->nullable();
            $table->string('metatags')->nullable();
            $table->text('metadescription')->nullable();
            $table->boolean('is_plomberie')->default(false);
            $table->boolean('is_serrurerie')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('villes');
    }
}
