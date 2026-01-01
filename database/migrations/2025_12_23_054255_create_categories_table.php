<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                        // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->string('title', 200)->unique(); // VARCHAR(200)
            $table->char('code', 10)->nullable();   // CHAR(10)
            $table->text('description')->nullable(); // TEXT
            $table->integer('quantity')->default(0); // INT
            $table->tinyInteger('rating')->nullable(); // TINYINT
            $table->smallInteger('small_number')->nullable(); // SMALLINT
            $table->bigInteger('big_number')->nullable(); // BIGINT
            $table->unsignedInteger('views')->default(0); // UNSIGNED INT
            $table->decimal('price', 10, 2)->nullable(); // DECIMAL(10,2)
            $table->float('discount', 5, 2)->nullable(); // FLOAT(5,2)
            $table->double('weight', 8, 2)->nullable(); // DOUBLE(8,2)
            $table->boolean('status')->default(true); // BOOLEAN / TINYINT(1)
            $table->date('available_from')->nullable(); // DATE
            $table->dateTime('published_at')->nullable(); // DATETIME
            $table->time('delivery_time')->nullable(); // TIME
            $table->timestamp('last_viewed_at')->nullable(); // TIMESTAMP
            $table->year('year_created')->nullable(); // YEAR
            $table->enum('type', ['physical', 'digital'])->default('physical'); // ENUM
            $table->string('image_path')->nullable(); // store file path instead of BLOB
            $table->softDeletes(); // deleted_at TIMESTAMP nullable
            $table->timestamps(); // created_at & updated_at TIMESTAMP
        });
    }

    public function down()
    {
        Schema::dropIfExists('categories');
    }
};
