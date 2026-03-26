<?php

namespace App\Services;

use App\Models\Message;

class GuestbookService
{
    public function addMessage($name, $message)
    {
        Message::create([
            'name' => $name,
            'message' => $message,
        ]);
    }
}