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
        Schema::table('orders', function (Blueprint $table) {
            // PI (Proforma Invoice)
            $table->string('pi_file')->nullable()->after('total_amount');
            $table->string('pi_link')->nullable()->after('pi_file');

            // Invoice
            $table->string('invoice_file')->nullable()->after('pi_link');
            $table->string('invoice_link')->nullable()->after('invoice_file');

            // Docket No
            $table->string('docket_file')->nullable()->after('invoice_link');
            $table->string('docket_link')->nullable()->after('docket_file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['pi_file', 'pi_link', 'invoice_file', 'invoice_link', 'docket_file', 'docket_link']);
        });
    }
};
