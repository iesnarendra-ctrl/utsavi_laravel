<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Fail-safe saving of website enquiries.
 *
 * 1. Try a normal Model::create().
 * 2. On any DB error, clean the data so it fits the table columns and retry.
 * 3. If it still fails, write the whole enquiry as JSON to
 *    storage/logs/enquiry-failsafe.log so it is never lost.
 */
class SafeEnquiry
{
    /** Keys that must never be stored or logged. */
    const SKIP_KEYS = ['_token', 'g-recaptcha-response', '_method'];

    /**
     * @param  string  $modelClass  e.g. \App\Models\ContactEnquiry::class
     * @param  array   $data        request data
     * @return Model|null           the saved model, or null if only the fail-safe log has it
     */
    public static function create(string $modelClass, array $data): ?Model
    {
        $data = self::stripSecrets($data);

        // 1) Normal create
        try {
            return $modelClass::create($data);
        } catch (\Throwable $e) {
            Log::warning('SafeEnquiry: first save failed for ' . $modelClass . ': ' . $e->getMessage());
        }

        // 2) Clean to fit the columns and retry
        try {
            $model = new $modelClass();
            $clean = self::fitToColumns($model->getTable(), $data, $model->getConnectionName());
            $model->forceFill($clean);
            $model->save();
            Log::warning('SafeEnquiry: saved after cleaning data, id ' . $model->getKey() . ' (' . $model->getTable() . ')');
            return $model;
        } catch (\Throwable $e) {
            Log::error('SafeEnquiry: save failed after cleaning for ' . $modelClass . ': ' . $e->getMessage());
        }

        // 3) Last resort: fail-safe log
        self::failsafeLog($modelClass, $data);
        return null;
    }

    public static function stripSecrets(array $data): array
    {
        foreach (self::SKIP_KEYS as $k) {
            unset($data[$k]);
        }
        return $data;
    }

    public static function failsafeLog(string $modelClass, array $data): void
    {
        try {
            $line = json_encode([
                'logged_at_utc' => now()->toDateTimeString(),
                'model'         => $modelClass,
                'data'          => self::stripSecrets($data),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
            @file_put_contents(storage_path('logs/enquiry-failsafe.log'), $line . PHP_EOL, FILE_APPEND | LOCK_EX);
            Log::error('SafeEnquiry: enquiry could not be saved to the database; written to storage/logs/enquiry-failsafe.log');
        } catch (\Throwable $e) {
            Log::critical('SafeEnquiry: fail-safe log write failed: ' . $e->getMessage());
        }
    }

    /**
     * Read the table's columns and make every value fit.
     */
    public static function fitToColumns(string $table, array $data, ?string $connection = null): array
    {
        $cols = [];
        foreach (DB::connection($connection)->select('SHOW COLUMNS FROM `' . str_replace('`', '', $table) . '`') as $c) {
            $cols[$c->Field] = ['type' => strtolower($c->Type), 'null' => strtoupper($c->Null) === 'YES'];
        }

        $out = [];
        foreach ($data as $key => $value) {
            if (!isset($cols[$key]) || $key === 'id') {
                continue; // unknown column: drop (it is still in the admin mail)
            }
            $out[$key] = self::fitValue($value, $cols[$key]['type'], $cols[$key]['null']);
        }

        $now = now();
        if (isset($cols['created_at']) && empty($out['created_at'])) {
            $out['created_at'] = $now;
        }
        if (isset($cols['updated_at']) && empty($out['updated_at'])) {
            $out['updated_at'] = $now;
        }
        return $out;
    }

    public static function fitValue($value, string $type, bool $nullable)
    {
        if (is_array($value) || is_object($value)) {
            $value = implode(', ', array_map(function ($v) {
                return is_scalar($v) ? (string) $v : json_encode($v);
            }, (array) $value));
        }
        if ($value === null) {
            return $nullable ? null : '';
        }
        $value = (string) $value;

        // Integers / decimals
        if (preg_match('/^(tinyint|smallint|mediumint|int|integer|bigint|decimal|float|double)/', $type)) {
            $num = preg_replace('/[^0-9.\-]/', '', $value);
            if ($num === '' || !is_numeric($num)) {
                return $nullable ? null : 0;
            }
            return strpos($type, 'int') !== false ? (int) $num : $num;
        }

        // Dates
        if (preg_match('/^(date|datetime|timestamp|time|year)/', $type)) {
            if (trim($value) === '') {
                return null;
            }
            try {
                $ts = strtotime($value);
                if ($ts === false || $ts < 0) {
                    return null;
                }
                $fmt = strpos($type, 'datetime') === 0 || strpos($type, 'timestamp') === 0 ? 'Y-m-d H:i:s'
                     : (strpos($type, 'date') === 0 ? 'Y-m-d' : (strpos($type, 'year') === 0 ? 'Y' : 'H:i:s'));
                return date($fmt, $ts);
            } catch (\Throwable $e) {
                return null;
            }
        }

        // Strings: cut to column size
        if (preg_match('/^(varchar|char)\((\d+)\)/', $type, $m)) {
            return mb_substr($value, 0, (int) $m[2]);
        }
        $bytes = [
            'tinytext'   => 255,
            'text'       => 65535,
            'mediumtext' => 16777215,
            'longtext'   => 4294967295,
        ];
        if (isset($bytes[$type])) {
            return mb_strcut($value, 0, $bytes[$type], 'UTF-8');
        }
        return $value;
    }
}
