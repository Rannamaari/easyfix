<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Old SMS log rows kept login codes readable. Replace them with a masked text.
     */
    public function up(): void
    {
        if (! Schema::hasTable('sms_logs')) {
            return;
        }

        DB::table('sms_logs')
            ->whereIn('type', ['auth_otp', 'auth_otp_resend'])
            ->update([
                'content' => 'Your EasyFix verification code is ******. It expires in 10 minutes.',
            ]);
    }

    public function down(): void
    {
        // The original codes cannot be restored.
    }
};
