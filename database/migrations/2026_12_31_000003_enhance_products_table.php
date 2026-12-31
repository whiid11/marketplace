<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->foreignId('category_id')->nullable()->after('category')->constrained('categories')->nullOnDelete();
            $table->text('rejection_reason')->nullable()->after('status');
            $table->unsignedInteger('weight_grams')->default(500)->after('quantity');
            $table->unsignedInteger('sold_count')->default(0)->after('weight_grams');
            $table->boolean('is_featured')->default(false)->after('sold_count');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropForeign(['category_id']);
            $table->dropColumn([
                'slug',
                'category_id',
                'rejection_reason',
                'weight_grams',
                'sold_count',
                'is_featured',
            ]);
        });
    }
};
