<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('semester')->nullable()->after('code');
            $table->unsignedTinyInteger('sks')->default(0)->after('semester');
            $table->string('jenis')->nullable()->after('sks');
            $table->text('syarat')->nullable()->after('jenis');
            // remove color column if exists
            if (Schema::hasColumn('courses', 'color')) {
                $table->dropColumn('color');
            }
        });
    }

    public function down()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('color',7)->nullable()->after('code');
            $table->dropColumn(['semester','sks','jenis','syarat']);
        });
    }
};
