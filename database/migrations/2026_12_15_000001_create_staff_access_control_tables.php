<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffAccessControlTables extends Migration
{
    public function up()
    {
        Schema::create('staff_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::create('staff_role_permissions', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('staff_roles')->cascadeOnDelete();
            $table->string('permission');
            $table->primary(['role_id', 'permission']);
        });
        Schema::create('staff_access_assignments', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->foreignId('role_id')->nullable()->constrained('staff_roles')->nullOnDelete();
            $table->timestamps();
        });
        Schema::create('staff_permission_overrides', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->string('permission');
            $table->boolean('allowed');
            $table->primary(['user_id', 'permission']);
        });
        Schema::create('staff_access_audit', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_id');
            $table->string('action');
            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id');
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('staff_access_audit');
        Schema::dropIfExists('staff_permission_overrides');
        Schema::dropIfExists('staff_access_assignments');
        Schema::dropIfExists('staff_role_permissions');
        Schema::dropIfExists('staff_roles');
    }
}
