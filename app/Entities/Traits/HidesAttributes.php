<?php

namespace App\Entities\Traits;

trait HidesAttributes
{


    /**
     * Convert the object to JSON by excluding hidden fields.
     *
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        $data = parent::jsonSerialize();

        if (isset($this->hidden) && is_array($this->hidden)) {
            foreach ($this->hidden as $field) {
                unset($data[$field]);
            }
        }

        return $data;
    }
}