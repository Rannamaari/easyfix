<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sign-ups that start with an email code have no phone number yet.
        Schema::table('signup_verifications', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->change();
        });

        if (! Schema::hasColumn('users', 'signup_method')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('signup_method', 10)->nullable()->after('phone_verified_at');
            });
        }

        // Set only when the user has proved the address with a code or a verification link.
        // (email_verified_at was filled in automatically for older accounts, so it cannot be trusted for login.)
        if (! Schema::hasColumn('users', 'email_confirmed_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('email_confirmed_at')->nullable()->after('email_verified_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'signup_method')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('signup_method');
            });
        }

        if (Schema::hasColumn('users', 'email_confirmed_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('email_confirmed_at');
            });
        }
    }
};
