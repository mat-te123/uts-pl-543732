<?php

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    $status = ['database' => 'ok', 'cache' => 'ok', 'queue' => 'ok'];
    $isHealthy = true;

    try {
        DB::connection()->getPdo();
    } catch (\Exception $e) {
        
        $status['database'] = 'error :'. $e->getMessage();
        $isHealthy = false;
        Log::error('database not connected', [
            'status' => $status['database'],
            'reason' => 'database connection missing'
        ]);

    };

    try {
        Cache::store()->set('health_check_probe', 'ok', 10);
        Cache::store()->get('health_check_probe');
    } catch (\Exception $e) {
        $status['cache'] = 'error :'. $e->getMessage();
        $isHealthy = false;
        Log::error('cache not healt', [
            'status' => $status['cache'],
            'reason' => 'cache not health'
        ]);
    };

    if (!$isHealthy) {
        return response()->json([
            'status' => 'unHealthy',
            'component' => $status
        ], Response::HTTP_SERVICE_UNAVAILABLE );
    };

    Log::info('Database healty', [
        'status' => $status,
    ]);
    return response()->json([
        'status' => 'healty',
        'component' => $status
    ], Response::HTTP_OK);


});
