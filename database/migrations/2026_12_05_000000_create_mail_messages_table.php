<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row = one user's own copy of a message (so each person can
        // delete / star / spam / archive their copy without affecting others).
        Schema::create('mail_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('folder', 20)->default('inbox');   // inbox, sent, drafts, spam, trash, archive
            $table->string('prev_folder', 20)->nullable();    // where it was before Trash/Spam/Archive
            $table->string('from_name');
            $table->string('from_email');
            $table->text('to_email');
            $table->string('subject')->default('');
            $table->text('body');
            $table->unsignedBigInteger('date_ms');             // message time in milliseconds
            $table->unsignedBigInteger('snooze_until_ms')->nullable();
            $table->boolean('starred')->default(false);
            $table->boolean('is_read')->default(false);
            $table->boolean('training')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'folder']);
        });

        // Remembers that the welcome / training messages were already added,
        // so they do not come back after a user deletes them.
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('mailbox_seeded')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('mailbox_seeded');
        });

        Schema::dropIfExists('mail_messages');
    }
};