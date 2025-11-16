<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'dob' => $this->dob,
            'gender' => $this->gender,
            'account_status' => $this->status === User::STATUS_ACTIVE ? true : false,
            // 'profile_photo_path' => getImagePath($this->profile_photo_path ?? getUserImageInitial($this->id, $this->first_name . $this->last_name)),
            'profile_photo_path' => $this->getMedia('profile')->first()?->getUrl(),
            // '2fa' => $this->2fa ? true : false,
        ];
    }
}
