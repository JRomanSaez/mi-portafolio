<?php

namespace App\Services\Projects\Actions;

use App\Models\ProjectSubscriber;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UnsubscribeFromProjectAction
{
    /**
     * Removes a subscriber by their unique unsubscribe token.
     *
     * @throws ModelNotFoundException when the token does not match any subscriber.
     */
    public function handle(string $token): void
    {
        $subscriber = ProjectSubscriber::where('unsubscribe_token', $token)->firstOrFail();
        $subscriber->delete();
    }
}
