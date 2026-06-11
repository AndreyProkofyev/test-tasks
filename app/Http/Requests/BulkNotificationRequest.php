<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class BulkNotificationRequest extends FormRequest
{
    private const int MAX_RECIPIENTS = 1000;

    private const int MAX_BODY_BYTES = 4096;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'channel' => ['required', Rule::in(['sms', 'email'])],
            'body' => ['required', 'string'],
            'priority' => ['required', Rule::in(['transactional', 'marketing'])],
            'recipient_ids' => ['required', 'array', 'min:1', 'max:'.self::MAX_RECIPIENTS],
            'recipient_ids.*' => ['required', 'string', 'distinct'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $body = $this->input('body');

            if (! is_string($body)) {
                return;
            }

            if (strlen($body) > self::MAX_BODY_BYTES) {
                $validator->errors()->add(
                    key: 'body',
                    message: sprintf('The body must not exceed %d bytes.', self::MAX_BODY_BYTES),
                );
            }
        });
    }
}
