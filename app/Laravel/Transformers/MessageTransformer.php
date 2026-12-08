<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use League\Fractal\TransformerAbstract;

use App\Laravel\Traits\ResponseGenerator;

class MessageTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(ContactMessage $message)
    {
        return [
            'id' => $message->id ?: 0,
            'name' => $message->name ?: "",
            'email' => $message->email ?: "",
            'subject' => $message->subject ?: "",
            'message' => $message->message ?: "",
            'date_created' => $this->date_response($message->created_at),
        ];
    }
}
