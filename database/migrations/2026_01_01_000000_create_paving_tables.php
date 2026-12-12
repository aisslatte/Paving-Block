<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone', 20)->nullable()->after('email');
            $t->string('role', 20)->default('pelanggan')->after('password'); // owner|kantor|lapangan|pelanggan
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('type', 40);
            $t->string('color', 40);
            $t->string('color_hex', 9)->default('#9aa0a6');
            $t->string('pattern', 20)->default('kotak');
            $t->string('size', 60);
            $t->string('quality')->nullable();
            $t->text('description')->nullable();
            $t->decimal('base_price', 12, 2);        // harga normal per m2
            $t->decimal('nego_min_price', 12, 2);    // batas nego per m2
            $t->string('image')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code', 30)->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->text('address');
            $t->decimal('lat', 10, 7);
            $t->decimal('lng', 10, 7);
            $t->text('note')->nullable();
            $t->decimal('est_area', 10, 2);
            $t->string('status', 30)->default('baru');
            $t->string('payment_status', 20)->default('belum_bayar');
            $t->date('survey_date')->nullable();
            $t->foreignId('survey_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->decimal('length', 8, 2)->nullable();
            $t->decimal('width', 8, 2)->nullable();
            $t->decimal('area', 10, 2)->nullable();
            $t->string('surface', 30)->nullable();
            $t->text('surface_note')->nullable();
            $t->string('survey_photo')->nullable();
            $t->timestamp('surveyed_at')->nullable();
            $t->decimal('agreed_total', 14, 2)->nullable();
            $t->decimal('approved_floor', 14, 2)->nullable();
            $t->decimal('material_total', 14, 2)->nullable();
            $t->decimal('shipping_fee', 14, 2)->nullable();
            $t->decimal('install_fee', 14, 2)->nullable();
            $t->decimal('grand_total', 14, 2)->nullable();
            $t->decimal('dp_amount', 14, 2)->nullable();
            $t->timestamp('billed_at')->nullable();
            $t->date('install_date')->nullable();
            $t->date('est_finish')->nullable();
            $t->foreignId('install_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('late_notified')->default(false);
            $t->timestamp('finished_at')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->restrictOnDelete();
            $t->decimal('est_area', 10, 2);
            $t->decimal('final_area', 10, 2)->nullable();
            $t->decimal('unit_price', 12, 2);
            $t->timestamps();
        });

        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('kind', 10)->default('chat');   // chat | offer | system
            $t->text('body')->nullable();
            $t->decimal('amount', 14, 2)->nullable();
            $t->boolean('needs_owner')->default(false);
            $t->string('decision', 10)->nullable();    // approved | rejected | accepted
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type', 12);                    // dp | pelunasan
            $t->decimal('amount', 14, 2);
            $t->string('bank', 40)->nullable();
            $t->string('sender', 80)->nullable();
            $t->date('paid_on');
            $t->string('proof')->nullable();
            $t->string('status', 10)->default('pending'); // pending | verified | rejected
            $t->string('reject_note')->nullable();
            $t->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('verified_at')->nullable();
            $t->timestamps();
        });

        Schema::create('notices', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('body')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['notices', 'payments', 'messages', 'order_items', 'orders', 'products'] as $tb) Schema::dropIfExists($tb);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['phone', 'role']));
    }
};
