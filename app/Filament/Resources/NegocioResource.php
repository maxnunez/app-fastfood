<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NegocioResource\Pages;
use App\Models\Negocio;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class NegocioResource extends Resource
{
    protected static ?string $model = Negocio::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Configuración';

    protected static ?string $modelLabel = 'negocio';

    protected static ?string $pluralModelLabel = 'Negocio';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Configuración')
                    ->tabs([
                        Tab::make('Información')
                            ->schema([
                                TextInput::make('nombre')
                                    ->required()
                                    ->maxLength(150)
                                    ->label('Nombre del Restaurante'),
                                Textarea::make('descripcion')
                                    ->label('Descripción'),
                                FileUpload::make('logo')
                                    ->directory('logos')
                                    ->image()
                                    ->maxSize(2048)
                                    ->label('Logo'),
                                FileUpload::make('favicon')
                                    ->directory('favicons')
                                    ->image()
                                    ->label('Favicon'),
                                Textarea::make('horario')
                                    ->label('Horario de Atención'),
                            ]),
                        Tab::make('Contacto')
                            ->schema([
                                TextInput::make('direccion')
                                    ->maxLength(255)
                                    ->label('Dirección'),
                                TextInput::make('telefono')
                                    ->maxLength(20)
                                    ->tel()
                                    ->label('Teléfono'),
                                TextInput::make('email')
                                    ->maxLength(120)
                                    ->email()
                                    ->label('Email'),
                                TextInput::make('whatsapp')
                                    ->maxLength(20)
                                    ->tel()
                                    ->label('WhatsApp'),
                            ]),
                        Tab::make('Redes Sociales')
                            ->icon('heroicon-o-share')
                            ->schema([
                                TextInput::make('facebook_url')
                                    ->url()
                                    ->label('Facebook')
                                    ->placeholder('https://facebook.com/tupagina'),
                                TextInput::make('instagram_url')
                                    ->url()
                                    ->label('Instagram')
                                    ->placeholder('https://instagram.com/tuusuario'),
                                TextInput::make('tiktok_url')
                                    ->url()
                                    ->label('TikTok')
                                    ->placeholder('https://tiktok.com/@tuusuario'),
                                TextInput::make('twitter_url')
                                    ->url()
                                    ->label('Twitter / X')
                                    ->placeholder('https://twitter.com/tuusuario'),
                                TextInput::make('youtube_url')
                                    ->url()
                                    ->label('YouTube')
                                    ->placeholder('https://youtube.com/@tucanal'),
                                TextInput::make('telegram_url')
                                    ->url()
                                    ->label('Telegram')
                                    ->placeholder('https://t.me/tuusuario'),
                            ]),
                        Tab::make('Panel Admin')
                            ->schema([
                                TextInput::make('admin_path')
                                    ->maxLength(50)
                                    ->default('admin')
                                    ->helperText("Ruta base del panel, ej: 'admin', 'panel', 'gestion'")
                                    ->label('Ruta del Panel'),
                                TextInput::make('color_primario')
                                    ->maxLength(7)
                                    ->default('#059669')
                                    ->type('color')
                                    ->label('Color Primario'),
                                TextInput::make('color_hover')
                                    ->maxLength(7)
                                    ->default('#047857')
                                    ->type('color')
                                    ->label('Color Hover'),
                                TextInput::make('color_secundario')
                                    ->maxLength(7)
                                    ->default('#d97706')
                                    ->type('color')
                                    ->helperText('Usado en la página web (home)')
                                    ->label('Color Secundario'),
                                Toggle::make('tema_oscuro')
                                    ->default(true)
                                    ->helperText('Activar modo oscuro')
                                    ->label('Modo Oscuro'),
                                Toggle::make('sistema_bloqueado')
                                    ->helperText('Activa para BLOQUEAR todo el sistema. Solo usuarios master podrán acceder via /master')
                                    ->label('Bloquear Sistema'),
                                Textarea::make('mensaje_bloqueo')
                                    ->visible(fn (Get $get) => $get('sistema_bloqueado'))
                                    ->helperText('Mensaje que verán los usuarios en la pantalla de bloqueo')
                                    ->label('Mensaje de Bloqueo'),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')->searchable()->label('Nombre'),
                TextColumn::make('telefono')->label('Teléfono'),
                TextColumn::make('email')->label('Email'),
                TextColumn::make('created_at')->dateTime()->label('Creado'),
            ])
            ->actions([
                EditAction::make()
                    ->after(function () {
                        Notification::make()
                            ->warning()
                            ->title('Ruta del panel actualizada')
                            ->body('Después de cambiar la ruta del panel, deberás usar la nueva URL para acceder.')
                            ->persistent()
                            ->send();
                    }),
            ]);
    }

    public static function getNavigationUrl(): string
    {
        return static::getUrl('index');
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('negocio.gestionar');
    }

    public static function canCreate(): bool
    {
        return Negocio::count() === 0 && auth()->user()->can('negocio.gestionar');
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditNegocio::route('/'),
            'create' => Pages\CreateNegocio::route('/create'),
            'edit' => Pages\EditNegocio::route('/{record}/edit'),
        ];
    }
}
