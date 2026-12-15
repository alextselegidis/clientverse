<?php

/* ----------------------------------------------------------------------------
 * Clientverse - Self-Hosted CRM
 *
 * @package     Clientverse
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://clientverse.org
 * ---------------------------------------------------------------------------- */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A contract emailed to the customer becomes "sent", so a draft stays private to staff
     * and cannot be signed. Unsigned drafts are left as they are: whether one was already
     * sent is not recorded, so staff re-send those that were.
     */
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->enum('status', ['draft', 'sent', 'active', 'expired', 'cancelled'])->default('draft')->change();
        });
    }

    public function down(): void
    {
        DB::table('contracts')->where('status', 'sent')->update(['status' => 'draft']);

        Schema::table('contracts', function (Blueprint $table) {
            $table->enum('status', ['draft', 'active', 'expired', 'cancelled'])->default('draft')->change();
        });
    }
};
