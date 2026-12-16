<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('profiles', 'uuid')) {
                $table->uuid('uuid')->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('profiles', 'reference_code')) {
                $table->string('reference_code')->nullable()->unique()->after('uuid');
            }
            if (! Schema::hasColumn('profiles', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('reference_code')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('profiles', 'first_name')) {
                $table->string('first_name')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('profiles', 'last_name')) {
                $table->string('last_name')->nullable()->after('first_name');
            }
            if (! Schema::hasColumn('profiles', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('last_name');
            }
            if (! Schema::hasColumn('profiles', 'place_of_birth')) {
                $table->string('place_of_birth')->nullable()->after('date_of_birth');
            }
            if (! Schema::hasColumn('profiles', 'nationality')) {
                $table->string('nationality')->nullable()->after('place_of_birth');
            }
            if (! Schema::hasColumn('profiles', 'passport_number')) {
                $table->string('passport_number')->nullable()->index()->after('nationality');
            }
            if (! Schema::hasColumn('profiles', 'passport_expires_at')) {
                $table->date('passport_expires_at')->nullable()->after('passport_number');
            }
            if (! Schema::hasColumn('profiles', 'phone')) {
                $table->string('phone')->nullable()->index()->after('passport_expires_at');
            }
            if (! Schema::hasColumn('profiles', 'email')) {
                $table->string('email')->nullable()->index()->after('phone');
            }
            if (! Schema::hasColumn('profiles', 'city')) {
                $table->string('city')->nullable()->after('email');
            }
            if (! Schema::hasColumn('profiles', 'country')) {
                $table->string('country')->nullable()->after('city');
            }
            if (! Schema::hasColumn('profiles', 'address')) {
                $table->text('address')->nullable()->after('country');
            }
            if (! Schema::hasColumn('profiles', 'data_consent_at')) {
                $table->timestamp('data_consent_at')->nullable()->after('address');
            }
            if (! Schema::hasColumn('profiles', 'agent_notes')) {
                $table->text('agent_notes')->nullable()->after('data_consent_at');
            }
            if (! Schema::hasColumn('profiles', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $columns = [
                'uuid', 'reference_code', 'user_id', 'first_name', 'last_name',
                'date_of_birth', 'place_of_birth', 'nationality', 'passport_number',
                'passport_expires_at', 'phone', 'email', 'city', 'country',
                'address', 'data_consent_at', 'agent_notes', 'deleted_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('profiles', $column)) {
                    if ($column === 'user_id') {
                        $table->dropConstrainedForeignId('user_id');
                    } else {
                        $table->dropColumn($column);
                    }
                }
            }
        });
    }
};
