<?php

namespace App\Http\Requests;

class UpdateComicRequest extends StoreComicRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return parent::rules();
    }
}
