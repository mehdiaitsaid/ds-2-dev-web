<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        $this->replacePriorityValue('medium', 'normal');
    }

    public function down(): void
    {
        $this->replacePriorityValue('normal', 'medium');
    }

    private function replacePriorityValue(string $from, string $to): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            DB::transaction(function () use ($from, $to) {
                Schema::create('tickets_new', function (Blueprint $table) use ($to) {
                    $table->id();
                    $table->string('title');
                    $table->text('description');
                    $table->enum('priority', ['low', $to, 'high']);
                    $table->enum('status', ['new', 'in_progress', 'resolved'])->default('new');
                    $table->timestamps();
                });

                DB::statement(
                    'INSERT INTO tickets_new (id, title, description, priority, status, created_at, updated_at)
                    SELECT id, title, description, CASE priority WHEN ? THEN ? ELSE priority END,
                    status, created_at, updated_at FROM tickets',
                    [$from, $to]
                );

                Schema::drop('tickets');
                DB::statement('ALTER TABLE tickets_new RENAME TO tickets');
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
};
