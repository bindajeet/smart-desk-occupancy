<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->enum('type', ['debit', 'credit']);
            $table->decimal('amount', 10, 2);
            $table->text('description');
            $table->decimal('balance_after', 10, 2);
            $table->timestamps();

            $table->index(['tenant_id', 'type', 'created_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('transactions');
    }
};