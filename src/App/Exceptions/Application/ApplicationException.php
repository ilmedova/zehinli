<?php

namespace App\Exceptions\Application;

use Exception;

class ApplicationException extends Exception
{
    /**
     * @var @string
     */
    public $error_code;

    /**
     * @var @string
     */
    public $message;


    public function __construct(string $message, string $error_code)
    {
        parent::__construct($message, $error_code);

        $this->error_code = $error_code;
        $this->message = $message;
    }
}
