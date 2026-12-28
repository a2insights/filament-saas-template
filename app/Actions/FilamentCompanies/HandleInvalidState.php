<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use Illuminate\Http\Response;
use Laravel\Socialite\Two\InvalidStateException;
use Wallo\FilamentCompanies\Contracts\HandlesInvalidState;

class HandleInvalidState implements HandlesInvalidState
{
    /**
     * Handle an invalid state exception from a Socialite provider.
     *
     * @param  (callable(): mixed)|null  $callback
     */
    public function handle(InvalidStateException $exception, ?callable $callback = null): Response
    {
        if ($callback !== null) {
            /** @phpstan-ignore arguments.count */
            $response = $callback($exception);

            if ($response instanceof Response) {
                return $response;
            }
        }

        throw $exception;
    }
}
