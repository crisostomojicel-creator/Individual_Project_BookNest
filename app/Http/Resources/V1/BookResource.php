<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform a Book model into the JSON structure returned by our API.
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'book',

            'id' => (string) $this->id,

            'attributes' => [
                'title' => $this->title,
                'author' => $this->author,

                'genre' => $this->when(
                    $request->routeIs('books.show'),
                    function () {
                        return $this->genre;
                    }
                ),

                'quantity' => $this->quantity,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,

                'ownerDetails' => UserResource::make(
                    $this->whenLoaded('owner')
                ),
            ],

            'links' => [
                'self' => route('books.show', ['book' => $this->id]),
            ],
        ];
    }
}
