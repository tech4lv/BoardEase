<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Validation\Rule;

/**
 * Validates the body of POST /payments.
 */
class StorePaymentRequest extends BasePaymentRequest
{
    public function authorize(): bool
    {
        return true;
    }

    
public function rules(): array
{
    $user = $this->user();

    // Admin can use any existing booking.
    // Clients can only use their own bookings.
    $bookingRule = Rule::exists('bookings', 'id');

    if (! $user?->tokenCan(Abilities::CreatePayment)) {
        $bookingRule->where('user_id', $user?->id ?? 0);
    }

    return [
        'data' => ['required', 'array'],
        'data.attributes' => ['required', 'array'],

        'data.attributes.amount' => [
            'required',
            'numeric',
            'min:0.01',
        ],

        'data.attributes.method' => [
            'required',
            'string',
            'in:' . self::METHODS,
        ],

        'data.attributes.referenceNumber' => [
            'sometimes',
            'nullable',
            'string',
            'max:255',
        ],

        'data.attributes.paidOn' => [
            'required',
            'date',
        ],

        'data.attributes.status' => [
            'sometimes',
            'string',
            'in:pending',
        ],

        'data.relationships.booking.data.id' => [
            'required',
            'integer',
            $bookingRule,
        ],
    ];
}

}
