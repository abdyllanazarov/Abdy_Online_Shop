<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class MailSettingsController extends Controller
{
    /**
     * Show the mail settings interface.
     */
    public function index()
    {
        $settings = [
            'mailer' => config('mail.default', 'smtp'),
            'host' => config('mail.mailers.smtp.host', 'smtp.gmail.com'),
            'port' => config('mail.mailers.smtp.port', 587),
            'username' => env('MAIL_USERNAME', ''),
            'password_set' => !empty(env('MAIL_PASSWORD')),
            'from_address' => env('MAIL_FROM_ADDRESS', 'abdy.market.tm@gmail.com'),
            'from_name' => env('MAIL_FROM_NAME', 'Abdy Market'),
        ];

        return view('admin.mail.index', compact('settings'));
    }

    /**
     * Test and save the Gmail SMTP credentials.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'test_recipient' => ['required', 'email'],
        ]);

        // Clean up spaces in Google App Password if entered with spaces like 'abcd efgh ijkl mnop'
        $cleanedPassword = str_replace(' ', '', $validated['password']);

        // Temporarily override mail config for testing
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.gmail.com',
            'mail.mailers.smtp.port' => 587,
            'mail.mailers.smtp.encryption' => 'tls',
            'mail.mailers.smtp.username' => $validated['email'],
            'mail.mailers.smtp.password' => $cleanedPassword,
            'mail.from.address' => $validated['email'],
            'mail.from.name' => 'Abdy Market',
        ]);

        // Attempt test send
        try {
            Mail::to($validated['test_recipient'])->send(
                new ResetPasswordCodeMail(
                    (string) random_int(100000, 999999),
                    'Abdy Shop Admin'
                )
            );
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'mail_error' => 'Google SMTP Error: ' . $e->getMessage() . '. Make sure you generated a 16-character App Password (Пароль приложения) at myaccount.google.com/apppasswords'
            ]);
        }

        // Save successfully verified credentials into .env
        $this->updateEnvFile([
            'MAIL_MAILER' => 'smtp',
            'MAIL_HOST' => 'smtp.gmail.com',
            'MAIL_PORT' => '587',
            'MAIL_USERNAME' => $validated['email'],
            'MAIL_PASSWORD' => '"' . $cleanedPassword . '"',
            'MAIL_ENCRYPTION' => 'tls',
            'MAIL_FROM_ADDRESS' => '"' . $validated['email'] . '"',
            'MAIL_FROM_NAME' => '"Abdy Market"',
        ]);

        return back()->with('success', '🎉 Google SMTP successfully connected! A test verification code was delivered to ' . $validated['test_recipient'] . '.');
    }

    /**
     * Helper to write values into the .env file.
     */
    protected function updateEnvFile(array $data)
    {
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            return;
        }

        $content = File::get($envPath);

        foreach ($data as $key => $value) {
            if (preg_match("/^{$key}=.*/m", $content)) {
                $content = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $content);
            } else {
                $content .= "\n{$key}={$value}";
            }
        }

        File::put($envPath, $content);
    }
}

