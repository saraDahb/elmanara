<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const CHECKS = [
        'registration_requests' => [
            'status' => ['pending', 'approved', 'rejected', 'withdrawn'],
        ],
        'payment_submissions' => [
            'status' => ['pending_review', 'approved', 'rejected', 'withdrawn'],
        ],
        'subscriptions' => [
            'status' => ['active', 'expired', 'suspended', 'cancelled'],
        ],
    ];

    public function up(): void
    {
        $driver = DB::getDriverName();

        if (! in_array($driver, ['sqlite', 'mysql'], true)) {
            throw new RuntimeException('Status constraints are implemented for SQLite and MySQL only.');
        }

        foreach (self::CHECKS as $table => $columns) {
            foreach ($columns as $column => $values) {
                $quotedValues = implode(', ', array_map(
                    fn (string $value): string => DB::getPdo()->quote($value),
                    $values,
                ));
                $constraint = "{$table}_{$column}_valid";

                if ($driver === 'mysql') {
                    DB::unprepared(
                        "ALTER TABLE `{$table}` ADD CONSTRAINT `{$constraint}` CHECK (`{$column}` IN ({$quotedValues}))",
                    );

                    continue;
                }

                foreach (['insert', 'update'] as $operation) {
                    $trigger = "{$table}_{$column}_{$operation}_check";
                    $event = $operation === 'insert'
                        ? "BEFORE INSERT ON `{$table}`"
                        : "BEFORE UPDATE OF `{$column}` ON `{$table}`";

                    DB::unprepared(
                        "CREATE TRIGGER `{$trigger}` {$event} WHEN NEW.`{$column}` NOT IN ({$quotedValues}) BEGIN SELECT RAISE(ABORT, 'invalid {$table}.{$column}'); END",
                    );
                }
            }
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        foreach (self::CHECKS as $table => $columns) {
            foreach ($columns as $column => $_values) {
                $constraint = "{$table}_{$column}_valid";

                if ($driver === 'mysql') {
                    DB::unprepared("ALTER TABLE `{$table}` DROP CHECK `{$constraint}`");

                    continue;
                }

                DB::unprepared("DROP TRIGGER IF EXISTS `{$table}_{$column}_insert_check`");
                DB::unprepared("DROP TRIGGER IF EXISTS `{$table}_{$column}_update_check`");
            }
        }
    }
};
