<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Situs';
    protected static ?string $title = 'Pengaturan Situs';
    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'company_name', 'tagline', 'address', 'phone', 'whatsapp',
            'email', 'facebook', 'instagram', 'youtube', 'footer_text',
            'logo', 'meta_description',
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = Setting::get($key, '');
        }

        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Perusahaan')->schema([
                FileUpload::make('logo')
                    ->label('Logo Perusahaan')
                    ->image()
                    ->directory('settings')
                    ->imagePreviewHeight('80')
                    ->columnSpanFull(),

                TextInput::make('company_name')
                    ->label('Nama Perusahaan')
                    ->required(),

                TextInput::make('tagline')
                    ->label('Tagline'),

                Textarea::make('meta_description')
                    ->label('Deskripsi Meta (SEO)')
                    ->rows(2)
                    ->columnSpanFull(),
            ])->columns(2),

            Section::make('Kontak')->schema([
                TextInput::make('address')
                    ->label('Alamat')
                    ->columnSpanFull(),

                TextInput::make('phone')
                    ->label('Telepon'),

                TextInput::make('email')
                    ->label('Email')
                    ->email(),

                TextInput::make('whatsapp')
                    ->label('Nomor WhatsApp')
                    ->helperText('Format: 628xxxxxxxxxx (tanpa + atau spasi)'),
            ])->columns(2),

            Section::make('Media Sosial')->schema([
                TextInput::make('facebook')
                    ->label('Facebook URL')
                    ->url(),

                TextInput::make('instagram')
                    ->label('Instagram URL')
                    ->url(),

                TextInput::make('youtube')
                    ->label('YouTube URL')
                    ->url(),
            ])->columns(3),

            Section::make('Footer')->schema([
                Textarea::make('footer_text')
                    ->label('Teks Footer')
                    ->rows(2)
                    ->columnSpanFull(),
            ]),
        ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::set($key, $value ?? '');
        }

        Notification::make()
            ->title('Pengaturan berhasil disimpan.')
            ->success()
            ->send();
    }
}
