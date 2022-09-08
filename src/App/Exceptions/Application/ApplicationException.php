<?php

namespace App\Exceptions\Application;

use Exception;

class ApplicationException extends Exception
{
    /**
     * @var @string
     */
    public $error;

    /**
     * @var @string
     */
    public $message;

    /**
     * @var @string
     */
    public $category;

    /**
     * @var @mixed
     */
    public $data;

    /**
     * @var @int
     */
    public $code;

    public function __construct(string $message, string $error, string $category, int $code = 0, array $data = null)
    {
        parent::__construct($message, $code);

        $this->error = $error;
        $this->message = $message;
        $this->category = $category;
        $this->code = $code;
        $this->data = $data;
    }
}
