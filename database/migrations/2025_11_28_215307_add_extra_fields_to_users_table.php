<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('users', function (Blueprint $table) {

        $table->integer('streak')->default(0)->after('bio');
        $table->integer('max_streak')->default(0)->after('streak');
        $table->timestamp('streak_updated_at')->nullable()->after('max_streak');

        $table->boolean('verified')->default(false)->after('streak_updated_at');
        $table->string('role')->default('user')->after('verified');
        $table->timestamp('last_seen')->nullable()->after('role');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'avatar',
            'bio',
            'streak',
            'max_streak',
            'streak_updated_at',
            'verified',
            'role',
            'last_seen'
        ]);
    });
}
};
