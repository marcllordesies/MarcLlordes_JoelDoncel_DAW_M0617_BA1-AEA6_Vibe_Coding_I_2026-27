<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->boolean('is_penalty')->default(false)->after('type');
            $table->boolean('is_own_goal')->default(false)->after('is_penalty');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->dropColumn(['is_penalty', 'is_own_goal']);
        });
    }
};
