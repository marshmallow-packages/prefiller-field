<?php

namespace Marshmallow\PrefillerField;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PrefillSource
{
    public $model;

    public $prefill_with;

    public $column;

    public function __construct(string $model, string $prefill_with, string $column)
    {
        $this->model = $model;
        $this->prefill_with = $prefill_with;
        $this->column = $column;
    }

    /**
     * Create the token that is sent to the browser for a prefiller field.
     */
    public static function encrypt(string $model, string $prefill_with, string $column): string
    {
        return Crypt::encryptString(json_encode([
            'model' => ltrim($model, '\\'),
            'prefill_with' => $prefill_with,
            'column' => $column,
        ]));
    }

    /**
     * Read a token that came back from the browser. Returns null when the
     * token was not created by this application or does not point to a model.
     */
    public static function decrypt($token): ?self
    {
        if (!is_string($token) || $token === '') {
            return null;
        }

        try {
            $payload = json_decode(Crypt::decryptString($token), true);
        } catch (DecryptException $e) {
            return null;
        }

        $model = $payload['model'] ?? null;
        $prefill_with = $payload['prefill_with'] ?? null;
        $column = $payload['column'] ?? null;

        if (!is_string($model) || !is_string($prefill_with) || !is_string($column)) {
            return null;
        }

        if (!is_subclass_of($model, Model::class)) {
            return null;
        }

        return new self($model, $prefill_with, $column);
    }
}
