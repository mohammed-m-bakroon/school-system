<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            // Account details shown to the student (account number, wallet number, QR...).
            $table->text('instructions')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('requires_reference')->default(true);
            $table->boolean('requires_receipt')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('payment_method_id')->nullable()->after('amount')->constrained()->nullOnDelete();
            // Now holds the method's name at the time of payment (kept if the method is deleted).
            $table->string('method', 120)->change();
        });

        // Carry over the methods that used to be configured in .env.
        $defaults = [
            'bank_transfer' => ['Bank transfer', env('PAYMENT_BANK_DETAILS'), true, true],
            'palpay' => ['PalPay', env('PAYMENT_PALPAY_DETAILS'), true, true],
            'jawwal_pay' => ['Jawwal Pay', env('PAYMENT_JAWWAL_PAY_DETAILS'), true, true],
            'cash' => ['Cash at the school office', env('PAYMENT_CASH_DETAILS', 'Pay at the school office and keep your receipt. Upload a photo of it here.'), false, false],
        ];

        $order = 0;
        foreach ($defaults as $key => [$name, $instructions, $reference, $receipt]) {
            $id = DB::table('payment_methods')->insertGetId([
                'name' => $name,
                'instructions' => $instructions,
                'requires_reference' => $reference,
                'requires_receipt' => $receipt,
                // A transfer method without account details stays off until an admin fills them in.
                'is_active' => $key === 'cash' || filled($instructions),
                'sort_order' => $order++,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('payments')->where('method', $key)->update(['payment_method_id' => $id, 'method' => $name]);
        }
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_method_id');
        });

        Schema::dropIfExists('payment_methods');
    }
};
