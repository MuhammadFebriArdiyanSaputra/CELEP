<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Auth;

class CompilerController extends Controller
{
    // Kata kunci berbahaya yang diblokir
    private array $blockedFunctions = [
        'system(', 'exec(', 'popen(', 'fork(', 'execl(', 'execlp(',
        'execle(', 'execv(', 'execvp(', 'execvpe(', 'posix_', 'proc_open(',
        'shell_exec(', 'passthru(', 'pcntl_', 'socket_', '__asm',
        'fopen(', 'fwrite(', 'remove(', 'unlink(', 'rename(',
    ];

    // Judge0 CE — C++ (GCC 9.2.0) = language_id 54
    private const JUDGE0_URL    = 'https://ce.judge0.com/submissions';
    private const JUDGE0_LANG   = 54; // C++ (GCC 9.2.0)

    public function run(Request $request)
    {
        $user = Auth::user();

        // Rate limiting: max 10 request/menit per user
        $key = 'compiler:' . $user->id;
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'error' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
            ], 429);
        }
        RateLimiter::hit($key, 60);

        $request->validate([
            'code'  => 'required|string|max:10000',
            'stdin' => 'nullable|string|max:1000',
        ]);

        $code  = $request->input('code');
        $stdin = $request->input('stdin', '');

        // Cek fungsi berbahaya
        foreach ($this->blockedFunctions as $fn) {
            if (str_contains($code, $fn)) {
                return response()->json([
                    'error' => "Kode mengandung fungsi yang tidak diizinkan: `{$fn}`",
                ], 422);
            }
        }

        try {
            // Submit ke Judge0 CE dengan ?wait=true (sinkron, langsung dapat hasil)
            $response = Http::timeout(30)->post(self::JUDGE0_URL . '?base64_encoded=true&wait=true', [
                'source_code'    => base64_encode($code),
                'language_id'   => self::JUDGE0_LANG,
                'stdin'         => base64_encode($stdin),
                'cpu_time_limit' => 5,
                'wall_time_limit' => 10,
            ]);

            if ($response->failed()) {
                return response()->json([
                    'error' => 'Kompiler tidak dapat dihubungi. Coba lagi nanti. (HTTP ' . $response->status() . ')',
                ], 503);
            }

            $data = $response->json();

            // Decode output dari base64
            $stdout  = isset($data['stdout'])         ? base64_decode($data['stdout'])         : '';
            $stderr  = isset($data['stderr'])         ? base64_decode($data['stderr'])          : '';
            $compile = isset($data['compile_output']) ? base64_decode($data['compile_output']) : '';
            $message = $data['message'] ?? '';

            // Gabung stderr + compile error jika ada
            $errOutput = trim($compile . "\n" . $stderr);

            // Status: id 3 = Accepted, id 6 = Compilation Error, dll.
            $statusId   = $data['status']['id']          ?? -1;
            $exitCode   = ($statusId === 3)              ? 0 : 1;
            $runTime    = isset($data['time'])           ? (float) $data['time'] : null;

            return response()->json([
                'output'    => $stdout,
                'stderr'    => $errOutput ?: ($message ?: ''),
                'exit_code' => $exitCode,
                'run_time'  => $runTime,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
