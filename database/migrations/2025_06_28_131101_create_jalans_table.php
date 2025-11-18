<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jalans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asset_id')->unique();
            $table->string('name', 100);
            $table->text('alamat');
            $table->string('foto_jalan', 150)->nullable();
            $table->double('panjang')->nullable();
            $table->json('coordinates');
            $table->timestamps();

            $table->foreign('asset_id')
                ->references('id')->on('assets')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jalans');
    }
};
