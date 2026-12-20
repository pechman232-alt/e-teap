
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_gifts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('guest_id')
                ->unique()
                ->constrained('guests')
                ->cascadeOnDelete();

            $table->foreignId('payment_method_id')
                ->nullable()
                ->constrained('finance_payment_methods')
                ->nullOnDelete();

            $table->foreignId('finance_transaction_id')
                ->nullable()
                ->unique()
                ->constrained('finance_transactions')
                ->nullOnDelete();

            $table->decimal('amount_usd', 18, 2)->default(0);
            $table->decimal('amount_khr', 18, 2)->default(0);

            $table->decimal('exchange_rate_snapshot', 18, 4);
            $table->decimal('total_usd_snapshot', 18, 2);

            $table->date('gift_date');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'gift_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_gifts');
    }
};
