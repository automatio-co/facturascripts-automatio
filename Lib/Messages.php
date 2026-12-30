<?php

namespace FacturaScripts\Plugins\Automatio\Lib;

use FacturaScripts\Core\Tools;

/**
 * The sentences of the shared panel in the language of the user. What the Automatio API says stays as it is.
 */
class Messages
{
    private const KEYS = [
        'Automatio could not be reached' => 'automatio-unreachable',
        'Automatio does not accept this API key.' => 'automatio-bad-key',
        'This API key is not valid' => 'automatio-bad-key',
        'The Automatio account or the key has no credits left.' => 'automatio-no-credits',
        'This API key may not do that.' => 'automatio-key-rights',
        'Too many requests. Wait a minute and try again.' => 'automatio-too-many',
        'Write what you want to know first.' => 'automatio-empty',
        'The request is not complete. Reload the page and try again.' => 'automatio-not-allowed',
        'Write the full address of a public page, with https://.' => 'automatio-bad-address',
        'The page has no text that could be read.' => 'automatio-no-text',
        'This task has no finished answer.' => 'automatio-unfinished',
        'The answer uses private data of the account owner. Read it in Automatio.' => 'automatio-withheld',
        'The task ended without a written answer.' => 'automatio-no-answer',
        'The task was stopped.' => 'automatio-stopped',
        'The task did not finish. Try again, or ask for less at once.' => 'automatio-unfinished',
        'This task was not started here, or the API key has changed since.' => 'automatio-foreign-task',
    ];

    public static function translate(string $message): string
    {
        foreach (self::KEYS as $start => $key) {
            // The API adds what to do after its own sentence.
            if (str_starts_with($message, $start)) {
                return Tools::trans($key);
            }
        }
        return $message;
    }
}
