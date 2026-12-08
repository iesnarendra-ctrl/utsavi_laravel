<?php
namespace App\Support;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

// Date / search filters and counts for admin enquiry lists (added 2026-12-04).
// Dates are picked in IST; the database stores UTC.
class EnquiryFilter
{
    const TZ = 'Asia/Kolkata';

    public static function presets()
    {
        return ['all' => 'All time', 'today' => 'Today', 'yesterday' => 'Yesterday', '7days' => 'Last 7 days', '30days' => 'Last 30 days',
            'this_month' => 'This month', 'last_month' => 'Last month', 'custom' => 'Custom range'];
    }

    // [from, to] in UTC for a preset (to is exclusive), or [null, null]
    public static function range($preset, $from = null, $to = null)
    {
        $now = Carbon::now(self::TZ);
        switch ($preset) {
            case 'today': $a = $now->copy()->startOfDay(); $b = $a->copy()->addDay(); break;
            case 'yesterday': $b = $now->copy()->startOfDay(); $a = $b->copy()->subDay(); break;
            case '7days': $b = $now->copy()->startOfDay()->addDay(); $a = $b->copy()->subDays(7); break;
            case '30days': $b = $now->copy()->startOfDay()->addDay(); $a = $b->copy()->subDays(30); break;
            case 'this_month': $a = $now->copy()->startOfMonth(); $b = $a->copy()->addMonth(); break;
            case 'last_month': $b = $now->copy()->startOfMonth(); $a = $b->copy()->subMonth(); break;
            case 'custom':
                $a = self::parseDate($from); $b = self::parseDate($to);
                if ($b) { $b = $b->addDay(); }
                break;
            default: return [null, null];
        }
        return [$a ? $a->copy()->setTimezone('UTC') : null, $b ? $b->copy()->setTimezone('UTC') : null];
    }

    private static function parseDate($v)
    {
        $v = trim((string) $v);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) { return null; }
        try { return Carbon::createFromFormat('Y-m-d', $v, self::TZ)->startOfDay(); } catch (\Throwable $e) { return null; }
    }

    // Applies ?range=&from=&to=&q=&city= to the query. $searchCols = columns for the text search.
    public static function apply($query, Request $request, array $searchCols, $cityCol = null)
    {
        [$a, $b] = self::range($request->query('range', 'all'), $request->query('from'), $request->query('to'));
        if ($a) { $query->where('created_at', '>=', $a); }
        if ($b) { $query->where('created_at', '<', $b); }
        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
            $query->where(function ($w) use ($searchCols, $like) {
                foreach ($searchCols as $c) { $w->orWhere($c, 'like', $like); }
            });
        }
        $city = trim((string) $request->query('city', ''));
        if ($cityCol && $city !== '') {
            $query->where($cityCol, 'like', '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $city) . '%');
        }
        return $query;
    }

    // Today / Yesterday / Last 7 days / This month / Total for a table
    public static function counts($table)
    {
        $out = ['today' => 0, 'yesterday' => 0, '7days' => 0, 'this_month' => 0, 'total' => 0, 'ok' => false];
        try {
            if (!Schema::hasTable($table)) { return $out; }
            $db = \Illuminate\Support\Facades\DB::table($table);
            $out['total'] = (clone $db)->count();
            foreach (['today', 'yesterday', '7days', 'this_month'] as $p) {
                [$a, $b] = self::range($p);
                $out[$p] = (clone $db)->where('created_at', '>=', $a)->where('created_at', '<', $b)->count();
            }
            $out['ok'] = true;
        } catch (\Throwable $e) {
            report($e);
        }
        return $out;
    }

    public static function ist($v, $fmt = 'd M Y, h:i A')
    {
        if (empty($v)) { return ''; }
        try { return Carbon::parse($v, 'UTC')->setTimezone(self::TZ)->format($fmt); } catch (\Throwable $e) { return (string) $v; }
    }

    // CSV download. $cols = [header => Closure($row) | column name]
    public static function csv($rows, array $cols, $name)
    {
        $headers = ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="' . $name . '"',
            'Cache-Control' => 'no-store'];
        return response()->stream(function () use ($rows, $cols) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_keys($cols));
            foreach ($rows->cursor() as $r) {
                $line = [];
                foreach ($cols as $c) {
                    $v = ($c instanceof \Closure) ? $c($r) : ($r->{$c} ?? '');
                    $v = (string) $v;
                    if ($v !== '' && in_array($v[0], ['=', '+', '-', '@'], true)) { $v = "'" . $v; } // block spreadsheet formulas
                    $line[] = $v;
                }
                fputcsv($out, $line);
            }
            fclose($out);
        }, 200, $headers);
    }
}
