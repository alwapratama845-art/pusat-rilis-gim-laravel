
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id('id_game');

            $table->unsignedBigInteger('id_category');

            $table->string('nama_game');
            $table->text('deskripsi');
            $table->string('cover')->nullable();
            $table->string('link_itchio')->nullable();
            $table->string('link_github')->nullable();

            $table->timestamps();

            $table->foreign('id_category')
                ->references('id_category')
                ->on('categories')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
