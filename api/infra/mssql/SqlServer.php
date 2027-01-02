<?php
declare(strict_types=1);

namespace infra\mssql;

use PDO;

final class SqlServer
{
    public static function connect(
        string $host,
        string $database,
        string $user,
        string $password,
        int $port = 1433,
        bool $trustServerCertificate = true
    ): PDO {
        $trust = $trustServerCertificate ? 'true' : 'false';
        $dsn = "sqlsrv:Server={$host},{$port};Database={$database};TrustServerCertificate={$trust}";
        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}