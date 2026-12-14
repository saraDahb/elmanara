<?php

use Illuminate\Support\Facades\DB;

if (getenv('MYSQL_8_TESTS') === '1') {
    it('runs the MySQL integration suite against MySQL 8', function (): void {
        expect(DB::connection()->getDriverName())->toBe('mysql');

        $serverVersion = DB::selectOne('SELECT VERSION() AS version')?->version;

        expect($serverVersion)->toBeString()->toMatch('/^8\./');
    });
}
