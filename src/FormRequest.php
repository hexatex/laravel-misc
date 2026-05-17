<?php

namespace Hexatex\LaravelMisc;

use Illuminate\Foundation\Http\FormRequest as BaseFormRequest;

abstract class FormRequest extends BaseFormRequest
{
    public function authorize()
    {
        return true;
    }

    abstract public function rules();
}
