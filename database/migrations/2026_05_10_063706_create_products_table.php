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
        //schema::create('products', function (Blueprint $table) {...})は、Laravelのマイグレーションで「productsというテーブルを作成する」ということを示しています。
        //schemaはデータベーススキーマ(テーブルを構成)を操作するクラスです。
        //create('products',_)は新しいテーブルを作るメソッドで、第一引数にテーブル名(ここではproducts)を渡します。
        //第二引数はクロージャで(無名関数)で、Blueprint $tableを引数を取ります。Blueprintはテーブルのカラムやインデックス、外部キーなどを定義するためのビルダーです。
        //クロージャの中で$table -> id();や$table->string('name');と書くと、productsテーブルにidやカラムnameカラムなどが追加されます。
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->timestamps('name', 200));
            $table->interer('price');
            $table->integer('stock')->default(0);
            $table->string('category', 50);
            $table->timestamps();
        });
    
    //DB::table('products')->inserts([[は **Laravelのクエリビルダ(Quary Builder) **を使って、productsというテーブルに新しいレコード(行)を登録するための記述です。
    DB::table('products')->insert([
        //DB::table('products')→productsテーブルを操作対象とするクエリビルダを作成します。
        //->insert([...])→引数に配列を渡すと、その配列のキーをカラム名、値を各カラムの値として[INSERT]クエリを実行します。
        ['name' => 'ノートPC', 'price' => 120000, 'stock' => 10, 'category' => '電子機器', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'マウス', 'price' => 2000, 'stock' => 50, 'category' => '電子機器', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'キーボード', 'price' => 5000, 'stock' => 30, 'category' => '電子機器', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'デスク', 'price' => 25000, 'stock' => 5, 'category' => '家具', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'チェア', 'price' => 15000, 'stock' => 8, 'category' => '家具', 'created_at' => now(), 'updated_at' => now()],
    ]);
}
