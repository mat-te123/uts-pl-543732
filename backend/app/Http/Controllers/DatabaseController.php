<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DatabaseController extends Controller
{
    public function checkConnection()
    {
        try {
            // Sengaja melakukan query ke tabel yang tidak ada atau uji koneksi
            DB::connection()->getPdo();
            $result = DB::table('tabel_yang_pasti_tidak_ada')->get();

            return response()->json(['status' => 'success', 'data' => $result]);

        } catch (\Illuminate\Database\QueryException $e) {
            // Mencatat log terstruktur sesuai ketentuan tugas
            Log::error('Gagal menghubungi basis data utama', [
                'user_id' => Auth::id() ?? 'system',
                'action' => 'database_connection',
                'reason' => $e->getMessage()
            ]);

            // Mengembalikan respon JSON agar error 500 terlihat jelas di client
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghubungi basis data utama',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }
}