<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
use App\Services\Sms\LogSmsProvider;
use App\Services\Sms\SmsProvider;
use App\Services\Sms\XmlSmsProvider;
use App\Settings\ContactSettings;
use App\Settings\GeneralSettings;
use App\Settings\MailSettings;
use App\Settings\PaytrSettings;
use App\Settings\SmsSettings;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Number;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsProvider::class, fn ($app) => match ($app->make(SmsSettings::class)->driver) {
            'xml' => $app->make(XmlSmsProvider::class),
            default => $app->make(LogSmsProvider::class),
        });
    }

    public function boot(): void
    {
        Carbon::setLocale('tr');
        Number::useLocale('tr');
        Number::useCurrency('TRY');

        Gate::before(fn (User $user) => $user->hasRole(Role::SuperAdmin->value) ? true : null);

        View::composer(['components.layouts.*', 'site.*', 'member.*'], function ($view) {
            // İletişim numarası: 0 (551) 365 58 59 (panelde farklı bir numara girilmediyse bu kullanılır)
            $contact = app(ContactSettings::class);
            $digits = preg_replace('/\D/', '', $contact->phone ?: '5513655859');
            $digits = substr(preg_replace('/^(90|0)/', '', $digits), -10);
            $phone = [
                'display' => sprintf('0 (%s) %s %s %s', substr($digits, 0, 3), substr($digits, 3, 3), substr($digits, 6, 2), substr($digits, 8, 2)),
                'tel' => 'tel:+90'.$digits,
                'whatsapp' => 'https://wa.me/90'.preg_replace('/^(90|0)/', '', preg_replace('/\D/', '', $contact->whatsapp ?: $digits)),
            ];

            $view->with('general', app(GeneralSettings::class))
                ->with('contact', $contact)
                ->with('phone', $phone)
                ->with('onlinePayment', app(PaytrSettings::class)->isConfigured());
        });

        $this->applyMailSettings();
    }

    /** Panelden girilen SMTP ayarlarını (varsa) mail yapılandırmasına uygular. */
    private function applyMailSettings(): void
    {
        try {
            $mail = $this->app->make(MailSettings::class);

            if (! $mail->use_custom_smtp || blank($mail->host)) {
                return;
            }
        } catch (Throwable) {
            return; // ayar tablosu henüz yok (ilk kurulum / migration)
        }

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $mail->host,
            'mail.mailers.smtp.port' => $mail->port,
            'mail.mailers.smtp.username' => $mail->username,
            'mail.mailers.smtp.password' => $mail->password,
            'mail.mailers.smtp.scheme' => $mail->encryption === 'ssl' ? 'smtps' : null,
            'mail.from.address' => $mail->from_address ?: config('mail.from.address'),
            'mail.from.name' => $mail->from_name ?: config('mail.from.name'),
        ]);
    }
}
