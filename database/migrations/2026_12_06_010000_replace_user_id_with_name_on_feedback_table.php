<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReplaceUserIdWithNameOnFeedbackTable extends Migration
{
    /**
     * Save the sender's name on each testimonial or report, instead of their user id.
     * Nullable, so entries sent before this change still load (they show "Unknown").
     *
     * @return void
     */
    public function up()
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->string('name')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->foreignId('user_id')->nullable()->after('id')
                  ->constrained()->onDelete('set null');
        });
    }
}