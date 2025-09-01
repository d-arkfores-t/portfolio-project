<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /** @inheritdoc */
    protected $dontReport = [
        //
    ];

    /** @inheritdoc */
    protected $dontFlash = [
        'token',
        'auth',
        'password',
        'password_confirmation',
    ];

    /** @inheritdoc */
    public function register(): void
    {
        if (config('app.debug')) {
            $this->internalDontReport = [
                NotFoundHttpException::class,
            ];
        }
    }

    /** @inheritdoc */
    protected function invalidJson($request, ValidationException $exception): JsonResponse
    {
        //Reroute json validation exceptions to our json-handler method
        return $this->prepareJsonResponse($request, $exception);
    }

    /** @inheritDoc */
    protected function unauthenticated($request, AuthenticationException $exception): Response
    {
        //If a redirect is defined, return redirect response
        $redirect = $exception->redirectTo();
        if ($redirect) {
            return redirect()->guest($redirect);
        } else {
            //Otherwise, create HTTP 401 Unauthorized Exception, and...
            $exception = new HttpException(401, $exception->getMessage());
            if ($request->expectsJson()) {
                //If Json request, return Json exception response
                return $this->prepareJsonResponse($request, $exception);
            }
            //Else return standard response
            return $this->prepareResponse($request, $exception);
        }
    }

    /** @inheritdoc */
    protected function prepareResponse($request, Throwable $e): Response
    {
        //If debug mode - render Debug screen
        if (!$this->isHttpException($e) && config('app.debug')) {
            return $this->toIlluminateResponse($this->convertExceptionToResponse($e), $e);
        }

        //If not Http exception - transform
        if (!$this->isHttpException($e)) {
            $e = new HttpException($e->getCode() ?: 500, $e->getMessage());
        }

        //Return rendered response of Http exception
        return $this->toIlluminateResponse(
            $this->renderHttpException($e), $e
        );
    }

    /**
     * Format error codes as meaningful responses for the API
     * @inheritdoc
     */
    protected function prepareJsonResponse($request, Throwable $e): JsonResponse
    {
        //Set default error and message strings
        [$err, $msg] = $this->getDefaultsForStatus($e);

        $content = [
            'status' => $this->getErrorStatus($e),
            'error' => $err,
            'message' => $this->getErrorMessage($e, $msg),
            'path' => $request->path(),
            'type' => $this->getErrorType($e),
            'timestamp' => date('c', $_SERVER['REQUEST_TIME']),

        ];

        @ini_set('zend.exception_string_param_max_len', 200);
        //Add stack-trace to error for testing envs
        if (!app()->isProduction()) {
            $content['trace'] = $e->getTraceAsString();
        }

        //If validation exception - render error string from message property
        if ($e instanceof ValidationException) {
            $content['error'] = $e->getMessage();
        }

//        dd($content); //un:ent for testing diagnostics
        $status = $this->getErrorStatus($e);
        if (!is_numeric($status)) {
            //This can often be an SQL error
            $status = 500;
            $content = 'Malformed internal error.';
        }

        //Return formatted Json error response
        return response()->json($content, $status);
    }

    /**
     * Adds exception type/category to help frontend render correctly
     *
     * @param Throwable $e
     * @return string
     */
    protected function getErrorType(Throwable $e): string
    {
        if ($e instanceof ValidationException) {
            return 'validation';
        }
        return 'http';
    }

    /**
     * Get the exception message for various exception types
     *
     * @param Throwable $e
     * @param string|null $default
     * @return array|string
     */
    protected function getErrorMessage(Throwable $e, string|null $default = 'No further detail available.'): array|string
    {
        //If validation exception - render nested form-errors to array
        if ($e instanceof ValidationException) {
            return $e->errors();
        }

        if(!empty($e->getMessage())){
            return $e->getMessage();
        }

        return $default;
    }

    /**
     * Get error status code for various exception types
     */
    protected function getErrorStatus(Throwable $e): int|string
    {
        if (method_exists($e, 'getStatusCode')) {
            return (int) $e->getStatusCode();
        } elseif (property_exists($e, 'status')) {
            return $e->status;
        } else {
            return $e->getCode() ?: 500;
        }
    }

    /**
     * Get readable & informative default API error-messages for http codes
     */
    protected function getDefaultsForStatus(Throwable $e): array
    {
        $msg = null;
        $err = 'An error has occurred.';
        switch ($this->getErrorStatus($e)) {
            case '400':
                $err = 'Bad Request';
                $msg = 'The request was not valid.';
                break;
            case '401':
                $err = 'Not Authorized';
                $msg = 'You are not authorized to access this resource.';
                break;
            case '403':
                $err = 'Forbidden';
                $msg = 'You do not have permission to access this resource.';
                break;
            case '404':
                $err = 'Not Found';
                $msg = 'The requested resource was not found.';
                break;
            case '409':
                $err = 'Conflict';
                $msg = 'The request could not be completed due to a conflict with the current state of the target resource.';
                break;
            case '422':
                $err = 'Unprocessable Entity';
                $msg = 'The target resource could not be processed.';
                break;
            case '500':
                $err = 'Internal Server Error';
                $msg = 'There has been a server error while processing this request.';
                break;
            case '503':
                $err = 'Service Unavailable';
                $msg = 'The service requested is currently unavailable. Please try again later.';
                break;
        }

        return [$err, $msg];
    }
}
