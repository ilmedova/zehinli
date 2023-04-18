<?php

namespace App\Http\Resources\API\Billing;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\API\Auth\UserResource;
use Domain\Users\Models\UserPricing;

class BillingGiftSentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'is_paid'       => $this->is_paid,
            'amount'        => $this->amount,
            'status'        => $this->status,
            'error_code'    => $this->error_code,
            'error_message' => $this->error_message,
            'plan'    => $this->plan ? [
                'is_gift'            => true,
                'gift_sent_to_users'   => UserResource::make($this->plan->receiver ?? []),
                'activated'          => $this->is_activated($this->id)
                //'paid_at'            => $this->paid_at
            ] : [],
        ];
    }

    public function is_activated($id){

        $is_activate = UserPricing::where('billing_id', $id)->where('external_user_mode', 'sender')->first();

        if($is_activate->start_date==null && $is_activate->end_date==null) return false;
        return true;
    }
}
