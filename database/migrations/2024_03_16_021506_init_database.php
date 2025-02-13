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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);   // tuong ung voi kieu du lieu varchar
            $table->string('sort', 11);
            $table->text('description')->nullnable(); // nullnable: co the nhap hoac khong
            // kieu du lieu text, toi da 60k ky tu
            $table->timestamps();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);   // tuong ung voi kieu du lieu varchar
            $table->string('info', 255);
            $table->text('description')->nullnable(); // nullnable: co the nhap hoac khong
            // kieu du lieu text, toi da 60k ky tu
            $table->string('qty', 11);
            $table->string('sort', 11)->default(1); // default: gia tri mac dinh khi khong nhap gi\
            $table->string('category_id', 11);
            $table->string('price', 11);
            $table->string('sale_off', 11)->nullable();
            $table->text('social_link')->nullable();
            $table->timestamps();
        });
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->string('product_id', 11); 
            $table->string('image', 255); // chi luu ten hinh anh
            $table->string('sort', 11)->default(1);
            $table->timestamps();
        });
        Schema::create('rates', function (Blueprint $table) {
            $table->id();
            $table->string('rate', 11);   // tu 1 den 5
            $table->string('product_id', 11); 
            $table->string('user_id', 11); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
