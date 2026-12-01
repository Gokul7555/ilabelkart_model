<?php

namespace Webkul\Marketplace\Models\Concerns;

trait NullsBlankAttributes
{
    /**
     * Store a blank string as null for the model's optional attributes, since Bagisto does not convert
     * empty form fields to null and an empty string is invalid for enum, integer and decimal columns.
     *
     * @param  string  $key
     * @param  mixed  $value
     * @return mixed
     */
    public function setAttribute($key, $value)
    {
        if (
            in_array($key, $this->nullIfBlank, true)
            && is_string($value)
            && trim($value) === ''
        ) {
            $value = null;
        }

        return parent::setAttribute($key, $value);
    }
}
