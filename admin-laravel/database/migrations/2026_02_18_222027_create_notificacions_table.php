<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id');
            $table->string('titulo');
            $table->text('mensaje');
            $table->string('tipo');
            $table->string('icono')->nullable();
            $table->boolean('leida')->default(false);
            $table->string('accion_url')->nullable();
            $table->string('accion_texto')->nullable();
            $table->timestamp('fecha_programada')->nullable();
            $table->timestamps();
            
            $table->index(['usuario_id', 'leida']);
            $table->index('fecha_programada');
        });

        // Agregar foreign key manualmente (MySQL específico)
        DB::statement('ALTER TABLE `notificaciones` ADD CONSTRAINT `notificaciones_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;');
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};