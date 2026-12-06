<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('role', 20)->default('admin');
                $table->rememberToken();
                $table->timestamps();
            });
        } else {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'email_verified_at')) {
                    $table->timestamp('email_verified_at')->nullable();
                }

                if (! Schema::hasColumn('users', 'remember_token')) {
                    $table->rememberToken();
                }
            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('slug', 150)->unique();
                $table->string('short_description', 255)->nullable();
                $table->text('description')->nullable();
                $table->unsignedInteger('price');
                $table->string('image_path', 2048)->nullable();
                $table->boolean('is_active')->default(true);
                $table->boolean('is_available')->default(true);
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();

                $table->index(['is_active', 'is_available', 'sort_order']);
            });
        } else {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'slug')) {
                    $table->string('slug', 150)->nullable()->unique();
                }

                if (! Schema::hasColumn('products', 'short_description')) {
                    $table->string('short_description', 255)->nullable();
                }

                if (! Schema::hasColumn('products', 'description')) {
                    $table->text('description')->nullable();
                }

                if (! Schema::hasColumn('products', 'price')) {
                    $table->unsignedInteger('price')->default(0);
                }

                if (! Schema::hasColumn('products', 'image_path')) {
                    $table->string('image_path', 2048)->nullable();
                }

                if (! Schema::hasColumn('products', 'is_active')) {
                    $table->boolean('is_active')->default(true);
                }

                if (! Schema::hasColumn('products', 'is_available')) {
                    $table->boolean('is_available')->default(true);
                }

                if (! Schema::hasColumn('products', 'sort_order')) {
                    $table->unsignedSmallInteger('sort_order')->default(0);
                }
            });

            $hasProductStatusIndex = collect(Schema::getIndexes('products'))
                ->contains(fn (array $index): bool => $index['name'] === 'products_active_available_sort_index');

            if (! $hasProductStatusIndex) {
                Schema::table('products', function (Blueprint $table) {
                    $table->index(['is_active', 'is_available', 'sort_order'], 'products_active_available_sort_index');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('users');
    }
};
