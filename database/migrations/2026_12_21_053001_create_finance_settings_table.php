
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_settings', function (Blueprint $table) {
            $table->id();

            // One shared finance settings row owned by user ID 1.
            $table->foreignId('owner_id')
                ->unique()
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('opening_balance_usd', 18, 2)
                ->default(0);

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_settings');
    }
};
