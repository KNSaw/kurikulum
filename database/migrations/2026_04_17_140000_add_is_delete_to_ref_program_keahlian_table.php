<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('ref_program_keahlian', function (Blueprint $table) {
        $table->boolean('is_delete')->default(false);
    });
}

public function down()
{
    Schema::table('ref_program_keahlian', function (Blueprint $table) {
        $table->dropColumn('is_delete');
    });
}
};
