<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('category');
            $t->unsignedInteger('price');
            $t->unsignedTinyInteger('kitchen')->nullable(); // null = belum ditetapkan, tidak bisa dipesan
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_no')->unique();
            $t->text('note')->nullable();
            $t->unsignedInteger('total');
            $t->enum('payment_method', ['tunai', 'qris', 'transfer']);
            $t->enum('payment_status', ['menunggu', 'berhasil', 'gagal', 'kedaluwarsa'])->default('menunggu');
            $t->unsignedInteger('cash_received')->nullable();
            $t->text('qr_url')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('handed_over_at')->nullable();
            $t->foreignId('handed_over_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index('created_at');
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->unsignedSmallInteger('qty');
            $t->unsignedInteger('price');
            $t->unsignedTinyInteger('kitchen')->nullable();
            $t->timestamps();
        });
        Schema::create('kitchen_jobs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('kitchen');
            $t->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
            $t->timestamp('started_at')->nullable();
            $t->timestamp('finished_at')->nullable();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['order_id', 'kitchen']);
        });
        Schema::create('shift_assignments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            $t->enum('shift', ['pagi', 'sore']);
            $t->timestamps();
            $t->unique(['user_id', 'date']); // mencegah shift ganda/bentrok
        });
        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('user_name')->nullable();
            $t->string('role')->nullable();
            $t->string('action');
            $t->string('object')->nullable();
            $t->string('summary')->nullable();
            $t->timestamps();
            $t->index('created_at');
        });
    }
    public function down(): void
    {
        foreach (['activity_logs', 'shift_assignments', 'kitchen_jobs', 'order_items', 'orders', 'products'] as $x) Schema::dropIfExists($x);
    }
};
