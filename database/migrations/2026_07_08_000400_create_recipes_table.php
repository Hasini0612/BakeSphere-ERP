<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('recipes', function (Blueprint $table) { $table->id(); $table->foreignId('product_id')->constrained()->cascadeOnDelete(); $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete(); $table->decimal('qty_required',10,3); $table->string('unit',20); $table->timestamps(); }); } public function down(): void { Schema::dropIfExists('recipes'); } };
