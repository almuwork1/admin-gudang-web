<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSoftDeletesToProductsTable extends Migration
{
    public function up()
    {
        // Variabel di sini kita ganti jadi $table
        Schema::table('products', function (Blueprint $table) {
            $table->softDeletes(); // Ini akan membuat kolom 'deleted_at'
        });
    }

    public function down()
    {
        // Variabel di sini juga kita ganti jadi $table
        Schema::table('products', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
