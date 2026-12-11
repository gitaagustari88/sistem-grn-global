<?php

namespace Config;

use CodeIgniter\Database\Config;

/**
 * Database Configuration
 */
class Database extends Config
{
    /**
     * The directory that holds the Migrations and Seeds directories.
     */
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

    /**
     * Lets you choose which connection group to use if no other is specified.
     */
    public string $defaultGroup = 'default';

    /**
     * The default database connection.
     *
     * @var array<string, mixed>
     */
    public array $default = [
        'DSN'          => '',
        'hostname'     => 'localhost',
        'username'     => '',
        'password'     => '',
        'database'     => '',
        'DBDriver'     => 'MySQLi',
        'DBPrefix'     => '',
        'pConnect'     => false,
        'DBDebug'      => true,
        'charset'      => 'utf8mb4',
        'DBCollat'     => 'utf8mb4_general_ci',
        'swapPre'      => '',
        'encrypt'      => false,
        'compress'     => false,
        'strictOn'     => false,
        'failover'     => [],
        'port'         => 3306,
        'numberNative' => false,
        'foundRows'    => false,
        'dateFormat'   => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    //    /**
    //     * Sample database connection for SQLite3.
    //     *
    //     * @var array<string, mixed>
    //     */
    //    public array $default = [
    //        'database'    => 'database.db',
    //        'DBDriver'    => 'SQLite3',
    //        'DBPrefix'    => '',
    //        'DBDebug'     => true,
    //        'swapPre'     => '',
    //        'failover'    => [],
    //        'foreignKeys' => true,
    //        'busyTimeout' => 1000,
    //        'synchronous' => null,
    //        'dateFormat'  => [
    //            'date'     => 'Y-m-d',
    //            'datetime' => 'Y-m-d H:i:s',
    //            'time'     => 'H:i:s',
    //        ],
    //    ];

    //    /**
    //     * Sample database connection for Postgre.
    //     *
    //     * @var array<string, mixed>
    //     */
    //    public array $default = [
    //        'DSN'        => '',
    //        'hostname'   => 'localhost',
    //        'username'   => 'root',
    //        'password'   => 'root',
    //        'database'   => 'ci4',
    //        'schema'     => 'public',
    //        'DBDriver'   => 'Postgre',
    //        'DBPrefix'   => '',
    //        'pConnect'   => false,
    //        'DBDebug'    => true,
    //        'charset'    => 'utf8',
    //        'swapPre'    => '',
    //        'failover'   => [],
    //        'port'       => 5432,
    //        'dateFormat' => [
    //            'date'     => 'Y-m-d',
    //            'datetime' => 'Y-m-d H:i:s',
    //            'time'     => 'H:i:s',
    //        ],
    //    ];

    //    /**
    //     * Sample database connection for SQLSRV.
    //     *
    //     * @var array<string, mixed>
    //     */
    //    public array $default = [
    //        'DSN'        => '',
    //        'hostname'   => 'localhost',
    //        'username'   => 'root',
    //        'password'   => 'root',
    //        'database'   => 'ci4',
    //        'schema'     => 'dbo',
    //        'DBDriver'   => 'SQLSRV',
    //        'DBPrefix'   => '',
    //        'pConnect'   => false,
    //        'DBDebug'    => true,
    //        'charset'    => 'utf8',
    //        'swapPre'    => '',
    //        'encrypt'    => false,
    //        'failover'   => [],
    //        'port'       => 1433,
    //        'dateFormat' => [
    //            'date'     => 'Y-m-d',
    //            'datetime' => 'Y-m-d H:i:s',
    //            'time'     => 'H:i:s',
    //        ],
    //    ];

    //    /**
    //     * Sample database connection for OCI8.
    //     *
    //     * You may need the following environment variables:
    //     *   NLS_LANG                = 'AMERICAN_AMERICA.UTF8'
    //     *   NLS_DATE_FORMAT         = 'YYYY-MM-DD HH24:MI:SS'
    //     *   NLS_TIMESTAMP_FORMAT    = 'YYYY-MM-DD HH24:MI:SS'
    //     *   NLS_TIMESTAMP_TZ_FORMAT = 'YYYY-MM-DD HH24:MI:SS'
    //     *
    //     * @var array<string, mixed>
    //     */
    //    public array $default = [
    //        'DSN'        => 'localhost:1521/FREEPDB1',
    //        'username'   => 'root',
    //        'password'   => 'root',
    //        'DBDriver'   => 'OCI8',
    //        'DBPrefix'   => '',
    //        'pConnect'   => false,
    //        'DBDebug'    => true,
    //        'charset'    => 'AL32UTF8',
    //        'swapPre'    => '',
    //        'failover'   => [],
    //        'dateFormat' => [
    //            'date'     => 'Y-m-d',
    //            'datetime' => 'Y-m-d H:i:s',
    //            'time'     => 'H:i:s',
    //        ],
    //    ];

    /**
     * This database connection is used when running PHPUnit database tests.
     *
     * @var array<string, mixed>
     */
    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',  // Needed to ensure we're working correctly with prefixes live. DO NOT REMOVE FOR CI DEVS
        'pConnect'    => false,
        'DBDebug'     => true,
        'charset'     => 'utf8',
        'DBCollat'    => '',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => true,
        'failover'    => [],
        'port'        => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
        'synchronous' => null,
        'dateFormat'  => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    public function __construct()
{
    parent::__construct();

    // Ensure that we always set the database group to 'tests' if
    // we are currently running an automated test suite, so that
    // we don't overwrite live data on accident.
    if (ENVIRONMENT === 'testing') {
        $this->defaultGroup = 'tests';
    }

    $this->applyEnvDatabaseConfig();
    $this->configureSslFromEnv();
}

private function applyEnvDatabaseConfig(): void
{
    $hostname = $this->firstEnvValue(['DB_HOST', 'database_default_hostname']);
    if ($hostname !== null) {
        $this->default['hostname'] = (string) $hostname;
    }

    $database = $this->firstEnvValue(['DB_DATABASE', 'DB_NAME', 'database_default_database']);
    if ($database !== null) {
        $this->default['database'] = (string) $database;
    }

    $username = $this->firstEnvValue(['DB_USERNAME', 'DB_USER', 'database_default_username']);
    if ($username !== null) {
        $this->default['username'] = (string) $username;
    }

    $password = $this->firstEnvValue(['DB_PASSWORD', 'DB_PASS', 'database_default_password']);
    if ($password !== null) {
        $this->default['password'] = (string) $password;
    }

    $port = $this->firstEnvValue(['DB_PORT', 'database_default_port']);
    if ($port !== null && is_numeric($port)) {
        $this->default['port'] = (int) $port;
    }

    $driver = $this->firstEnvValue(['DB_DRIVER', 'DB_CONNECTION', 'database_default_DBDriver']);
    if ($driver !== null && strtolower((string) $driver) !== 'mysql') {
        $this->default['DBDriver'] = (string) $driver;
    }
}

    /**
     * Enable TLS/SSL options (required for TiDB Cloud) when configured via env.
     */
    private function configureSslFromEnv(): void
    {
        if (is_array($this->default['encrypt'])) {
            return;
        }

        $sslCa = $this->firstEnvValue([
            'database.default.ssl_ca',
            'database_default_ssl_ca',
            'DB_SSL_CA',
            'TIDB_CA_PATH',
        ]);

        $sslEnabled = $this->firstEnvValue([
            'database.default.ssl',
            'database_default_ssl',
            'DB_SSL',
        ]);

        $useSsl = ! empty($sslCa) || filter_var($sslEnabled, FILTER_VALIDATE_BOOLEAN);
        if (! $useSsl) {
            return;
        }

        $sslVerifyRaw = $this->firstEnvValue([
            'database.default.ssl_verify',
            'database_default_ssl_verify',
            'DB_SSL_VERIFY',
        ]);

        $encrypt = [
            'ssl_verify' => $sslVerifyRaw === null
                ? true
                : filter_var($sslVerifyRaw, FILTER_VALIDATE_BOOLEAN),
        ];

        if (! empty($sslCa)) {
            $sslCaPath = (string) $sslCa;
            if (! is_file($sslCaPath)) {
                $localCa = ROOTPATH . basename($sslCaPath);
                if (is_file($localCa)) {
                    $sslCaPath = $localCa;
                }
            }

            $encrypt['ssl_ca'] = $sslCaPath;
        }

        $this->default['encrypt'] = $encrypt;
    }

    /**
     * Return the first non-empty environment value matching one of the given keys.
     *
     * @param list<string> $keys
     */
    private function firstEnvValue(array $keys): mixed
    {
        foreach ($keys as $key) {
            $value = env($key);
            if ($value !== null && $value !== '') {
                return $value;
            }
        }

        return null;
    }
}
