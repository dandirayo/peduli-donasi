<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ImproveDatabaseConstraintsAndIndexes extends Migration
{
    public function up()
    {
        // Handle pre-existing duplicate user_id in yayasan
        $duplicates = DB::table('yayasan')
            ->select('user_id')
            ->groupBy('user_id')
            ->havingRaw('COUNT(user_id) > 1')
            ->get();
            
        if ($duplicates->count() > 0) {
            // Can't automatically fix this without knowing business rules, we keep the first one
            foreach ($duplicates as $dup) {
                $idsToKeep = DB::table('yayasan')->where('user_id', $dup->user_id)->orderBy('id')->limit(1)->pluck('id');
                DB::table('yayasan')->where('user_id', $dup->user_id)->whereNotIn('id', $idsToKeep)->delete();
            }
        }

        Schema::table('yayasan', function (Blueprint $table) {
            $table->unique('user_id');
        });

        // Handle duplicates in kategori_donasi_yayasan
        $kdyDups = DB::table('kategori_donasi_yayasan')
            ->select('yayasan_id', 'kategori_donasi_id')
            ->groupBy('yayasan_id', 'kategori_donasi_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();
            
        foreach ($kdyDups as $dup) {
            $idsToKeep = DB::table('kategori_donasi_yayasan')
                ->where('yayasan_id', $dup->yayasan_id)
                ->where('kategori_donasi_id', $dup->kategori_donasi_id)
                ->orderBy('id')->limit(1)->pluck('id');
            DB::table('kategori_donasi_yayasan')
                ->where('yayasan_id', $dup->yayasan_id)
                ->where('kategori_donasi_id', $dup->kategori_donasi_id)
                ->whereNotIn('id', $idsToKeep)
                ->delete();
        }

        Schema::table('kategori_donasi_yayasan', function (Blueprint $table) {
            $table->unique(['yayasan_id', 'kategori_donasi_id'], 'kdy_yayasan_kategori_unique');
        });

        Schema::table('kategori_donasi', function (Blueprint $table) {
            $table->unique('name');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->index('status');
            $table->index('user_id');
            $table->index('yayasan_id');
            $table->timestamp('received_at')->nullable();
        });

        Schema::table('approval_yayasan', function (Blueprint $table) {
            $table->index('status');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'isNew']);
        });

        Schema::table('discussions', function (Blueprint $table) {
            $table->index(['theme', 'created_at']);
        });
        
        // Donation status history table
        Schema::create('donation_status_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donation_id');
            $table->string('status');
            $table->unsignedBigInteger('changed_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('donation_id')->references('id')->on('donations')->onDelete('cascade');
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('donation_status_history');
        
        Schema::table('discussions', function (Blueprint $table) {
            $table->dropIndex(['theme', 'created_at']);
        });
        
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'isNew']);
        });
        
        Schema::table('approval_yayasan', function (Blueprint $table) {
            $table->dropColumn(['approved_at', 'rejected_at']);
            $table->dropIndex(['status']);
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('received_at');
            $table->dropIndex(['status']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['yayasan_id']);
        });

        Schema::table('kategori_donasi', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });

        Schema::table('kategori_donasi_yayasan', function (Blueprint $table) {
            $table->dropUnique('kdy_yayasan_kategori_unique');
        });

        Schema::table('yayasan', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });
    }
}
