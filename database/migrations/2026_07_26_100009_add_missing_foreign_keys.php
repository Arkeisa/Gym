<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function getIndexName(string $table, $columns): string
    {
        if (is_array($columns)) {
            return $table . '_' . implode('_', $columns) . '_index';
        }
        return $table . '_' . $columns . '_index';
    }

    private function getForeignKeyName(string $table, $columns): string
    {
        if (is_array($columns)) {
            return $table . '_' . implode('_', $columns) . '_foreign';
        }
        return $table . '_' . $columns . '_foreign';
    }

    private function indexExists(string $table, $columns): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return true;
        }
        $name = $this->getIndexName($table, $columns);
        return count(DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$name])) > 0;
    }

    private function foreignKeyExists(string $table, $columns): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return true;
        }
        $name = $this->getForeignKeyName($table, $columns);
        return count(DB::select("SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'", [$table, $name])) > 0;
    }

    public function up(): void
    {
        if (!$this->foreignKeyExists('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            });
        }

        if (!$this->foreignKeyExists('subscriptions', 'payment_id')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->foreign('payment_id')->references('id')->on('payments')->nullOnDelete();
            });
        }

        if (!$this->foreignKeyExists('manual_access_grants', 'granted_by')) {
            Schema::table('manual_access_grants', function (Blueprint $table) {
                $table->foreign('granted_by')->references('id')->on('users')->restrictOnDelete();
            });
        }

        if (!$this->foreignKeyExists('manual_access_grants', 'revoked_by')) {
            Schema::table('manual_access_grants', function (Blueprint $table) {
                $table->foreign('revoked_by')->references('id')->on('users')->nullOnDelete();
            });
        }

        if (!$this->indexExists('user_photos', 'user_id')) {
            Schema::table('user_photos', function (Blueprint $table) {
                $table->index('user_id');
            });
        }

        if (!$this->indexExists('user_photos', ['review_status', 'due_date'])) {
            Schema::table('user_photos', function (Blueprint $table) {
                $table->index(['review_status', 'due_date']);
            });
        }

        if (!$this->indexExists('subscriptions', ['user_id', 'package_id'])) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->index(['user_id', 'package_id']);
            });
        }

        if (!$this->indexExists('subscriptions', 'status')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->index('status');
            });
        }

        if (!$this->indexExists('payments', ['user_id', 'status'])) {
            Schema::table('payments', function (Blueprint $table) {
                $table->index(['user_id', 'status']);
            });
        }

        if (!$this->indexExists('payments', 'order_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->index('order_id');
            });
        }

        if (!$this->indexExists('order_items', 'order_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->index('order_id');
            });
        }
    }

    public function down(): void
    {
        if ($this->foreignKeyExists('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        }

        if ($this->foreignKeyExists('subscriptions', 'payment_id')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->dropForeign(['payment_id']);
            });
        }

        if ($this->indexExists('subscriptions', ['user_id', 'package_id'])) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->dropIndex(['user_id', 'package_id']);
            });
        }

        if ($this->indexExists('subscriptions', 'status')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->dropIndex('status');
            });
        }

        if ($this->foreignKeyExists('manual_access_grants', 'granted_by')) {
            Schema::table('manual_access_grants', function (Blueprint $table) {
                $table->dropForeign(['granted_by']);
            });
        }

        if ($this->foreignKeyExists('manual_access_grants', 'revoked_by')) {
            Schema::table('manual_access_grants', function (Blueprint $table) {
                $table->dropForeign(['revoked_by']);
            });
        }

        if ($this->indexExists('user_photos', 'user_id')) {
            Schema::table('user_photos', function (Blueprint $table) {
                $table->dropIndex(['user_id']);
            });
        }

        if ($this->indexExists('user_photos', ['review_status', 'due_date'])) {
            Schema::table('user_photos', function (Blueprint $table) {
                $table->dropIndex(['review_status', 'due_date']);
            });
        }

        if ($this->indexExists('payments', ['user_id', 'status'])) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropIndex(['user_id', 'status']);
            });
        }

        if ($this->indexExists('payments', 'order_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropIndex('order_id');
            });
        }
    }
};
