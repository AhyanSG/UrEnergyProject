<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('admin_hrd') && Schema::hasColumn('admin_hrd', 'username')) { return; }
        Schema::dropIfExists('admin_hrd');
        Schema::create('admin_hrd', function(Blueprint $table){ $table->id(); $table->string('username',50)->unique(); $table->string('password_hash'); $table->string('foto',100)->nullable(); $table->timestamp('dibuat')->useCurrent(); });
    }
    public function down(): void { Schema::dropIfExists('admin_hrd'); }
};
