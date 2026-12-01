<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Webkul\Marketplace\Models\VendorUser;
use Webkul\Marketplace\Notifications\EmailOtp;
use Webkul\Marketplace\Services\Sms\SmsGateway;

class OtpService
{
    /**
     * The verification channels a vendor user proves ownership of.
     */
    public const CHANNELS = ['email', 'mobile'];

    /**
     * Create a new service instance.
     */
    public function __construct(protected SmsGateway $smsGateway) {}

    /**
     * Generate a fresh code for the channel and deliver it to the user.
     */
    public function send(VendorUser $user, string $channel): void
    {
        $code = $this->generateCode();

        Cache::put($this->cacheKey($user, $channel), [
            'hash' => Hash::make($code),
            'attempts' => 0,
        ], now()->addMinutes(config('marketplace.otp.ttl_minutes')));

        if ($channel === 'email') {
            $user->notify(new EmailOtp($code));

            return;
        }

        $this->smsGateway->send($user->mobile, trans('marketplace::app.notifications.otp.sms', [
            'code' => $code,
            'minutes' => config('marketplace.otp.ttl_minutes'),
        ]));
    }

    /**
     * Check the code and mark the channel verified when it matches.
     */
    public function verify(VendorUser $user, string $channel, string $code): bool
    {
        $key = $this->cacheKey($user, $channel);

        $entry = Cache::get($key);

        if (! $entry || $entry['attempts'] >= config('marketplace.otp.max_attempts')) {
            return false;
        }

        if (! Hash::check($code, $entry['hash'])) {
            $entry['attempts']++;

            Cache::put($key, $entry, now()->addMinutes(config('marketplace.otp.ttl_minutes')));

            return false;
        }

        Cache::forget($key);

        $user->forceFill([$channel.'_verified_at' => now()])->save();

        return true;
    }

    /**
     * Generate a numeric code of the configured length.
     */
    protected function generateCode(): string
    {
        $length = config('marketplace.otp.length');

        return str_pad((string) random_int(0, 10 ** $length - 1), $length, '0', STR_PAD_LEFT);
    }

    /**
     * The cache key holding the pending code for a user and channel.
     */
    protected function cacheKey(VendorUser $user, string $channel): string
    {
        return "marketplace.otp.{$user->id}.{$channel}";
    }
}
