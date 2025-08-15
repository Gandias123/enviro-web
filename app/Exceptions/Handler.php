<?php

namespace App\Exceptions;

use Throwable;

use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use InfyOm\Generator\Utils\ResponseUtil;
use League\OAuth2\Server\Exception\OAuthServerException;
use Response;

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
        $this->renderable(function (Exception $exception, $request) {

            //dd($exception);

            if (app()->bound('sentry') && $this->shouldReport($exception)) {
                app('sentry')->captureException($exception);
            }

            if ($request->is('api/*')) {

                if ($exception instanceof OAuthServerException || $exception instanceof AuthenticationException) {
                    
                   return Response::json(ResponseUtil::makeError('Unauthorized', []), 401);
                }

                $act = basename(str_replace('\\', '/', get_class($exception)));

                if ($exception instanceof \Illuminate\Validation\ValidationException) {
                    $errors = array();
                    foreach ($exception->errors() as $source => $descriptions) {
                        foreach ($descriptions as $description) {
                            $errors[] = [
                                'msg' => $description,
                                'var' => $source,
                            ];
                        }
                    }

                    if (count($errors) == 1) {
                        return Response::json(ResponseUtil::makeError(
                            $errors[0]['msg'],
                            $errors
                        ), 412);
                    }
                    return Response::json(ResponseUtil::makeError('Error Validation', $errors), 412);
                }

                switch ($act) {

                    case 'ModelNotFoundException':

                        return Response::json(ResponseUtil::makeError('Data Not Found Exception'), 415);
                        break;

                    case 'MethodNotAllowedHttpException':

                        return Response::json(ResponseUtil::makeError('Method Not Allowed Http Exception'), 405);
                        break;

                    case 'NotFoundHttpException':

                        return Response::json(ResponseUtil::makeError('Not Found Http Exception'), 404);
                        break;
                    default:

                    //app('sentry')->captureException($exception);
                    //return $exception; 
                       // return parent::render($request, $exception);
                      //  return Response::json(ResponseUtil::makeError($act), 500);
                        break;
                }
            } else {
                if ($request->ajax()) {
                    if ($exception instanceof \Illuminate\Validation\ValidationException) {
                        $errors = array();
                        foreach ($exception->errors() as $source => $descriptions) {
                            foreach ($descriptions as $description) {
                                $errors[] = [
                                    'msg' => $description,
                                    'var' => $source,
                                ];
                            }
                        }
                        return Response::json(ResponseUtil::makeError('Error Validation', $errors), 412);
                    }
                }
            }
        });
    }
}
