<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSensorsTable extends Migration
{
    public function up()
    {
        Schema::create('sensors', function (Blueprint $table) {
            $table->id();
            $table->string('Tipe');
            $table->text('Deskripsi')->nullable();
            $table->decimal('Latitude', 10,7);
            $table->decimal('Longitude', 10,7);
            $table->string('Alamat');
            $table->integer('Nilai');
            $table->date('Tanggal');
            $table->time('Jam');
            $table->boolean('is_alarm')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sensors');
    }
}
