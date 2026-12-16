
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->string('album')->default('Couple')->after('caption');
            $table->boolean('is_featured')->default(false)->after('album');
            $table->boolean('is_cover')->default(false)->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->dropColumn([
                'album',
                'is_featured',
                'is_cover',
            ]);
        });
    }
};
