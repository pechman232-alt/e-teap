
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Finance Categories
        Schema::create('finance_categories', function (Blueprint $table) {
            $table->id();

            // Null user_id means system default category
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name', 100);
            $table->string('type', 20); // income / expense
            $table->string('icon', 100)->nullable();
            $table->string('color', 20)->default('#16A34A');
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['user_id', 'type', 'is_active']);
        });

        // Payment Methods
        Schema::create('finance_payment_methods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name', 100);
            $table->string('type', 50)->nullable();
            $table->string('icon', 100)->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['user_id', 'is_active']);
        });

        // Currency Exchange Rates
        // rate means how many KHR equals 1 USD
        $tableName = 'finance_exchange_rates';

        Schema::create($tableName, function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('base_currency', 3)->default('USD');
            $table->string('target_currency', 3)->default('KHR');
            $table->decimal('rate', 18, 4);

            $table->date('effective_date');
            $table->timestamps();

            $table->index(['user_id', 'effective_date']);
        });

        // Finance Transactions
        Schema::create('finance_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('finance_categories')
                ->nullOnDelete();

            $table->foreignId('payment_method_id')
                ->nullable()
                ->constrained('finance_payment_methods')
                ->nullOnDelete();

            $table->string('type', 20); // income / expense

            // Original transaction amount and currency
            $table->decimal('amount', 18, 2);
            $table->string('currency', 3)->default('USD');

            // Historical conversion snapshot
            // USD = 1; KHR = KHR per USD
            $table->decimal('exchange_rate_snapshot', 18, 4)->default(1);

            // Historical amount converted into USD
            $table->decimal('amount_usd_snapshot', 18, 2);

            $table->date('transaction_date');

            $table->string('description', 255)->nullable();
            $table->string('reference_number', 100)->nullable();

            $table->string('attachment_path')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'type', 'transaction_date']);
            $table->index(['user_id', 'category_id']);
            $table->index(['user_id', 'payment_method_id']);
            $table->index(['user_id', 'currency']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_transactions');
        Schema::dropIfExists('finance_exchange_rates');
        Schema::dropIfExists('finance_payment_methods');
        Schema::dropIfExists('finance_categories');
    }
};
