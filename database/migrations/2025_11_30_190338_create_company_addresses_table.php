<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // STEP 1 — Create company_addresses table FIRST
        Schema::create('company_addresses', function (Blueprint $table) {
            $table->id();
            $table->string('address');
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->timestamps();
        });

        // STEP 2 — Drop old FK + column from orders
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'pickup_address_id')) {
                try { $table->dropForeign(['pickup_address_id']); } catch (\Exception $e) {}
                $table->dropColumn('pickup_address_id');
            }
        });

        // STEP 3 — Drop old restaurant_addresses
        Schema::dropIfExists('restaurant_addresses');

        // STEP 4 — Add pickup_address_id back
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('pickup_address_id')->nullable()->after('delivery_address_id');
        });

        // STEP 5 — Add FK now that company_addresses exists
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('pickup_address_id')
                  ->references('id')
                  ->on('company_addresses')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            try { $table->dropForeign(['pickup_address_id']); } catch (\Exception $e) {}
            $table->dropColumn('pickup_address_id');
        });
        Schema::dropIfExists('company_addresses');
    }
};