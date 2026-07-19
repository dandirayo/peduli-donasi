<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddThemeToDiscussionsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('discussions', 'theme')) {
            Schema::table('discussions', function (Blueprint $table) {
                $table->string('theme')->default('question')->after('title');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('discussions', 'theme')) {
            Schema::table('discussions', function (Blueprint $table) {
                $table->dropColumn('theme');
            });
        }
    }
}
