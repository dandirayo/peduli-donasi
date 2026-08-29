<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateApprovalYayasanCategoriesTable extends Migration
{
    public function up()
    {
        Schema::create('approval_yayasan_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('approval_yayasan_id');
            $table->unsignedBigInteger('kategori_donasi_id');
            $table->timestamps();

            $table->foreign('approval_yayasan_id', 'ayc_ay_id_foreign')->references('id')->on('approval_yayasan')->onDelete('cascade');
            $table->foreign('kategori_donasi_id', 'ayc_kd_id_foreign')->references('id')->on('kategori_donasi')->onDelete('cascade');
            $table->unique(['approval_yayasan_id', 'kategori_donasi_id'], 'ay_kd_unique');
        });

        // Migrate existing data
        $approvals = DB::table('approval_yayasan')->get();
        foreach ($approvals as $approval) {
            if ($approval->category_food == 1) {
                DB::table('approval_yayasan_categories')->insertOrIgnore(['approval_yayasan_id' => $approval->id, 'kategori_donasi_id' => 1]);
            }
            if ($approval->category_stationary == 1) {
                DB::table('approval_yayasan_categories')->insertOrIgnore(['approval_yayasan_id' => $approval->id, 'kategori_donasi_id' => 3]);
            }
            if ($approval->category_clothes == 1) {
                DB::table('approval_yayasan_categories')->insertOrIgnore(['approval_yayasan_id' => $approval->id, 'kategori_donasi_id' => 2]);
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('approval_yayasan_categories');
    }
}
