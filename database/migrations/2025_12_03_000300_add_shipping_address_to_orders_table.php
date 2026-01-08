<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_name')->nullable()->after('product_id');
            $table->string('recipient_phone')->nullable()->after('recipient_name');
            $table->text('recipient_address')->nullable()->after('recipient_phone');
            $table->string('recipient_city')->nullable()->after('recipient_address');
            $table->string('recipient_postal_code')->nullable()->after('recipient_city');
            $table->text('recipient_notes')->nullable()->after('recipient_postal_code');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'recipient_name',
                'recipient_phone',
                'recipient_address',
                'recipient_city',
                'recipient_postal_code',
                'recipient_notes',
            ]);
        });
    }
};
