<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        Schema::create(config('optionbuilder.db_prefix').'settings', function (Blueprint $table) {
            $table->string('section',191);
            $table->string('key',191);
            $table->text('value')->nullable();
//            $table->primary(['section', 'key']);
//            $table->unique(['section', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(config('optionbuilder.db_prefix').'settings');
    }
};
