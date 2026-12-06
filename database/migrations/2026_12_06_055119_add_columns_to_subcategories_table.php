<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subcategories', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('nama_subkategori');
            $table->string('kode_subkategori')->unique();
            $table->text('deskripsi');
            $table->string('status');
            $table->integer('urutan');
            $table->string('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('subcategories', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropUnique(['kode_subkategori']);

            $table->dropColumn([
                'category_id',
                'nama_subkategori',
                'kode_subkategori',
                'deskripsi',
                'status',
                'urutan',
                'keterangan',
            ]);
        });
    }
};
