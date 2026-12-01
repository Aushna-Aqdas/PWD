<?php

namespace App\Exceptions;

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function report(Throwable $e)
    {
        $this->storeExceptionInDatabase($e);

        parent::report($e);
    }

    public function render($request, Throwable $e)
    {
        if ($e instanceof TokenMismatchException) {
            return redirect('/')->with('error', 'Your session has expired. Please try again.');
        }

        return parent::render($request, $e);
    }

    protected function storeExceptionInDatabase(Throwable $e): void
    {
        try {
            if (app()->runningInConsole()) {
                return;
            }

            $request = request();
            $route = $request ? $request->route() : null;

            DB::table('exception_logs')->insert([
                'exception_class' => get_class($e),
                'message' => Str::limit($e->getMessage(), 65535, ''),
                'route' => $route ? $route->uri() : null,
                'url' => $request ? $request->fullUrl() : null,
                'method' => $request ? $request->method() : null,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => Str::limit($e->getTraceAsString(), 65535, ''),
                'user_id' => Auth::id(),
                'ip_address' => $request ? $request->ip() : null,
                'input' => $request ? json_encode($this->sanitizeInput($request->except($this->dontFlash))) : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $loggingException) {
            Log::error('Failed to write exception to database.', [
                'logging_exception' => $loggingException->getMessage(),
                'original_exception' => get_class($e),
            ]);
        }
    }

    protected function sanitizeInput(array $input): array
    {
        $sensitiveKeys = [
            'password',
            'password_confirmation',
            'current_password',
            'token',
            'api_token',
            '_token',
        ];

        foreach ($sensitiveKeys as $key) {
            if (array_key_exists($key, $input)) {
                $input[$key] = '[FILTERED]';
            }
        }

        return $input;
    }
}
