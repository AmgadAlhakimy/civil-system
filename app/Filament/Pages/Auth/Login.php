<?php

namespace App\Filament\Pages\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;
use SensitiveParameter;

class Login extends BaseLogin
{
    public function getHeading(): string | Htmlable
    {
        $action = Blade::render('{{ $action }}', [
            'action' => $this->getHomeAction(),
        ]);

        return new HtmlString(
            '<div dir="rtl" style="width: 100%; display: flex; justify-content: flex-start; margin-bottom: 0.75rem;">' .
            $action .
            '</div>' .
            '<div dir="rtl" style="width: 100%; text-align: center;">' .
            e(parent::getHeading()) .
            '</div>'
        );
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('البريد الإلكتروني أو اسم المستخدم')
            ->required()
            ->autocomplete()
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1])
            ->validationMessages([
                'required' => 'حقل البريد الإلكتروني أو اسم المستخدم مطلوب.',
            ]);
    }

    protected function getPasswordFormComponent(): Component
    {
        $component = parent::getPasswordFormComponent();

        $component->validationMessages([
            'required' => 'حقل كلمة المرور مطلوب.',
        ]);

        return $component;
    }

    protected function getCredentialsFromFormData(#[SensitiveParameter] array $data): array
    {
        $loginType = filter_var($data['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        return [
            $loginType => $data['email'],
            'password' => $data['password'],
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.email' => 'البريد الإلكتروني أو اسم المستخدم أو كلمة المرور غير صحيحة.',
        ]);
    }

    protected function getHomeAction(): Action
    {
        return Action::make('home')
            ->label('الصفحة الرئيسية')
            ->url(url('/'))
            ->icon('heroicon-o-arrow-right')
            ->size('sm')
            ->color('gray')
            ->link();
    }
}
