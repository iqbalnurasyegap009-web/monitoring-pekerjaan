<?php

namespace App\Services;

use App\Models\PushToken;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Laravel\Firebase\Facades\Firebase;

class PushService
{
    public function sendToUser(int $userId, string $title, string $body, array $data = []): void
    {
        $tokens = PushToken::query()
            ->where('user_id', $userId)
            ->pluck('token')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($tokens)) {
            return;
        }

        $messaging = Firebase::messaging();

        // FCM data harus string key/value
        $data = $this->normalizeData($data);

        $message = CloudMessage::new()
            ->withNotification(Notification::create($title, $body))
            ->withData($data);

        $report = $messaging->sendMulticast($message, $tokens);

        // Bersihkan token yang bermasalah
        $badTokens = array_values(array_unique(array_merge(
            $report->invalidTokens(),
            method_exists($report, 'unknownTokens') ? $report->unknownTokens() : [],
            method_exists($report, 'unregisteredTokens') ? $report->unregisteredTokens() : []
        )));

        if (!empty($badTokens)) {
            PushToken::whereIn('token', $badTokens)->delete();
        }

        // Optional logging (boleh dihapus kalau tidak perlu)
        Log::info('FCM push sent', [
            'user_id' => $userId,
            'tokens' => count($tokens),
            'success' => $report->successes()->count(),
            'failed' => $report->failures()->count(),
            'deleted_tokens' => count($badTokens),
        ]);
    }

    private function normalizeData(array $data): array
    {
        $out = [];

        foreach ($data as $k => $v) {
            if ($v === null) continue;

            $val = is_scalar($v) ? (string) $v : json_encode($v);
            // jaga-jaga payload terlalu panjang
            if (is_string($val) && strlen($val) > 3500) {
                $val = substr($val, 0, 3500);
            }
            $out[(string) $k] = $val;
        }

        return $out;
    }
}
