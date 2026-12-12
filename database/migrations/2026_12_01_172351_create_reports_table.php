<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->enum('type', ['lost', 'found']);

            $table->string('title');
            $table->text('description');
            $table->text('private_details')->nullable();

            $table->string('location');
            $table->date('incident_date');

            $table->string('image_path')->nullable();

            $table->enum('status', [
                'menunggu',
                'dipublikasikan',
                'dalam_klaim',
                'selesai',
                'ditolak'
            ])->default('menunggu');

            $table->text('admin_note')->nullable();

            $table->dateTime('received_at')->nullable();
            $table->string('storage_location')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'status']);
            $table->index('title');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
