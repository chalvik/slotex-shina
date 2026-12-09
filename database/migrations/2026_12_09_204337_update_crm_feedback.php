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
        Schema::table('crm_feedback', function (Blueprint $table) {
            $table->string('pdf')->nullable()->after('image');
            $table->string('site')->nullable()->after('pdf');
            $table->renameColumn('content', 'message');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_feedback', function (Blueprint $table) {
            $table->dropColumn('pdf');
            $table->dropColumn('site');
            $table->renameColumn('message', 'content');
        });
    }
};
