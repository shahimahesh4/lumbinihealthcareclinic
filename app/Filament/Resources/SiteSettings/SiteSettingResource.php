<?php

namespace App\Filament\Resources\SiteSettings;

use App\Filament\Resources\SiteSettings\Pages\CreateSiteSetting;
use App\Filament\Resources\SiteSettings\Pages\EditSiteSetting;
use App\Filament\Resources\SiteSettings\Pages\ListSiteSettings;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;
    protected static ?string $navigationLabel = 'Website Settings';
    protected static string|\UnitEnum|null $navigationGroup = 'Settings';
    protected static ?string $slug = 'website-settings';
    protected static ?string $modelLabel = 'Website settings';
    protected static ?string $pluralModelLabel = 'Website settings';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Website settings')->columnSpanFull()->tabs([
                Tab::make('Header')->icon('heroicon-o-bars-3-bottom-left')->components([
                    Grid::make(2)->schema([
                        FileUpload::make('logo_path')->label('Header logo')->disk('public')->directory('website/logo')->image()->deletable()->columnSpanFull(),
                        TextInput::make('logo_alt')->label('Logo description')->default('Lumbini Health Care Clinic logo')->required()->columnSpanFull(),
                        TextInput::make('logo_width')->label('Logo width')->numeric()->suffix('px')->minValue(24)->maxValue(240)->default(52)->required(),
                        TextInput::make('logo_height')->label('Logo height')->numeric()->suffix('px')->minValue(24)->maxValue(160)->default(52)->required(),
                        TextInput::make('header_notice')->label('Top-bar notice')->default('Need Help: Provide comprehensive quality care and support services.')->required()->columnSpanFull(),
                        TextInput::make('phone')->label('Phone number')->default('+977-071-591486')->required(),
                        TextInput::make('alternate_phone')->label('Alternate phone number')->tel()->helperText('Optional. It appears beside the main phone number in the website header.'),
                        TextInput::make('email')->label('Email')->email()->default('info@lumbinihealthcare.com')->required(),
                        TextInput::make('location')->label('Location')->default('Mayadevi-8, Motkolwa, Lumbini Road, Bhairahawa')->required()->columnSpanFull(),
                        Textarea::make('google_map_embed_url')
                            ->label('Google Maps embed URL')
                            ->rows(3)
                            ->placeholder('https://www.google.com/maps/embed?pb=...')
                            ->helperText('In Google Maps, choose Share → Embed a map and paste only the iframe src URL here.')
                            ->columnSpanFull(),
                        TextInput::make('appointment_text')->label('Appointment button text')->default('Get Appointment')->required(),
                        TextInput::make('appointment_link')->label('Appointment button link')->default('/appointment')->required(),
                        Toggle::make('show_testimonials_on_homepage')
                            ->label('Show testimonials on homepage')
                            ->default(true)
                            ->helperText('Turn off to hide the complete patient testimonials section from the public homepage.'),
                    ]),
                ]),
                Tab::make('Global')->icon('heroicon-o-globe-alt')->components([
                    Repeater::make('homepage_statistics')
                        ->label('Global website statistics')
                        ->helperText('Manage the value, label, and related icon for the green statistics bar from this central setting. These changes appear on the public website immediately after saving.')
                        ->default([
                            ['value' => '25k+', 'label' => 'Happy Patients', 'icon' => 'hospital-user'],
                            ['value' => '920+', 'label' => 'Safe Deliveries', 'icon' => 'heart'],
                            ['value' => '850+', 'label' => 'Emergency Care', 'icon' => 'stethoscope'],
                            ['value' => '620+', 'label' => 'Specialist Staff', 'icon' => 'user-doctor'],
                        ])
                        ->schema([
                            TextInput::make('value')->label('Number / value')->required()->maxLength(30)->placeholder('e.g. 3,215 or 25k+'),
                            TextInput::make('label')->label('Label')->required()->maxLength(80)->placeholder('e.g. Happy patients'),
                            Select::make('icon')
                                ->label('Related icon')
                                ->options([
                                    'hospital-user' => 'Patient care',
                                    'user-doctor' => 'Specialist doctor',
                                    'heart-pulse' => 'Heart health',
                                    'stethoscope' => 'Clinical care',
                                    'hospital' => 'Hospital / clinic',
                                    'bed-pulse' => 'Hospital room',
                                    'baby' => 'Maternity care',
                                    'microscope' => 'Diagnostic lab',
                                    'shield-heart' => 'Safe care',
                                    'thumbs-up' => 'Patient satisfaction',
                                ])
                                ->searchable()
                                ->required()
                                ->helperText('Select the icon that best represents this statistic.'),
                        ])
                        ->columns(3)
                        ->minItems(1)
                        ->maxItems(4)
                        ->addActionLabel('Add statistic')
                        ->columnSpanFull(),
                ]),
                Tab::make('Footer')->icon('heroicon-o-rectangle-stack')->components([
                    TextInput::make('footer_business_name')->label('Footer business name')->default('Lumbini Health Care Clinic')->required(),
                    TextInput::make('footer_tagline')->label('Footer tagline')->default('Care Clinic • Bhairahawa')->required(),
                    Textarea::make('footer_description')->label('Footer description')->rows(3)->default('Lumbini Health Care Center is a trusted polyclinic and diagnostic facility in Bhairahawa, Nepal. Delivering quality outpatient and maternity care with compassionate clinical leadership.')->required()->columnSpanFull(),
                    TextInput::make('footer_office_hours')->label('Office hours')->default('Sun - Fri : 7:00am - 8:00pm')->required(),
                    TextInput::make('footer_copyright')->label('Copyright text')->default('Lumbini Health Care Clinic, Bhairahawa, Nepal. All Rights Reserved.')->required()->columnSpanFull(),
                ]),
                Tab::make('Social links')->icon('heroicon-o-share')->components([
                    TextInput::make('facebook_url')->label('Facebook URL')->url()->default('https://www.facebook.com/profile.php?id=100031414824460')->columnSpanFull(),
                    TextInput::make('instagram_url')->label('Instagram URL')->url()->columnSpanFull(),
                    TextInput::make('youtube_url')->label('YouTube URL')->url()->columnSpanFull(),
                    TextInput::make('tiktok_url')->label('TikTok URL')->url()->columnSpanFull(),
                    TextInput::make('twitter_url')->label('X / Twitter URL')->url()->columnSpanFull(),
                    TextInput::make('linkedin_url')->label('LinkedIn URL')->url()->columnSpanFull(),
                    TextInput::make('whatsapp_url')->label('WhatsApp URL')->url()->helperText('Use a full WhatsApp link, e.g. https://wa.me/9779812345678')->columnSpanFull(),
                ]),
                Tab::make('Communications')->icon('heroicon-o-chat-bubble-left-right')->components([
                    TextInput::make('admin_notification_email')
                        ->label('Admin notification email')
                        ->email()
                        ->default('info@lumbinihealthcare.com')
                        ->helperText('Receives website and appointment notifications.')
                        ->required(),
                    TextInput::make('email_sender_name')
                        ->label('Email sender name')
                        ->default('Lumbini Health Care Clinic')
                        ->required(),
                    Textarea::make('email_footer_message')
                        ->label('Email footer message')
                        ->rows(2)
                        ->default('Thank you for choosing Lumbini Health Care Clinic.')
                        ->columnSpanFull(),
                    Toggle::make('send_confirmation_emails')
                        ->label('Send customer confirmation emails')
                        ->default(true)
                        ->helperText('Send confirmations for appointments and website enquiries.'),
                    Toggle::make('require_email_verification')
                        ->label('Require email OTP verification')
                        ->default(false)
                        ->helperText('Require users to confirm an email code before using verified-only features.'),
                    Toggle::make('require_phone_verification')
                        ->label('Require phone verification')
                        ->default(false)
                        ->helperText('Require users to verify their phone number before submitting protected forms.'),
                    Section::make('Sparrow SMS')
                        ->description('Configure OTP delivery using the official Sparrow SMS API for Nepal.')
                        ->columns(2)
                        ->components([
                            Toggle::make('sparrow_sms_enabled')
                                ->label('Enable Sparrow SMS')
                                ->default(false)
                                ->helperText('Turn this on after entering live credentials.'),
                            TextInput::make('sms_sender_name')
                                ->label('Sender identity')
                                ->placeholder('Approved Sparrow sender name'),
                            TextInput::make('sms_api_key')
                                ->label('API token')
                                ->password()
                                ->revealable()
                                ->helperText('Your token is encrypted when stored.'),
                            TextInput::make('sparrow_sms_endpoint')
                                ->label('API endpoint')
                                ->url()
                                ->default('https://api.sparrowsms.com/v2/sms/')
                                ->required(),
                            TextInput::make('otp_expiry_minutes')
                                ->label('OTP expiry')
                                ->numeric()
                                ->suffix('minutes')
                                ->minValue(1)
                                ->maxValue(60)
                                ->default(5)
                                ->required(),
                            TextInput::make('otp_resend_cooldown_seconds')
                                ->label('Resend cooldown')
                                ->numeric()
                                ->suffix('seconds')
                                ->minValue(30)
                                ->maxValue(600)
                                ->default(60)
                                ->required(),
                        ])
                        ->columnSpanFull(),
                ]),
                Tab::make('Maintenance mode')->icon('heroicon-o-wrench-screwdriver')->components([
                    Toggle::make('maintenance_enabled')
                        ->label('Enable maintenance mode')
                        ->helperText('Visitors will see the maintenance page. The /stnapanel admin area remains available so you can turn it off.'),
                    TextInput::make('maintenance_title')->label('Maintenance page title')->default('We’ll Be Back Soon')->required()->columnSpanFull(),
                    Textarea::make('maintenance_message')->label('Maintenance page message')->rows(3)->default('We are carrying out scheduled maintenance. Please check back shortly.')->required()->columnSpanFull(),
                ]),
                Tab::make('Google Tag Manager')->icon('heroicon-o-code-bracket')->components([
                    TextInput::make('google_tag_manager_id')
                        ->label('GTM container ID')
                        ->placeholder('GTM-XXXXXXX')
                        ->helperText('Paste your Google Tag Manager container ID. Leave empty to disable GTM.')
                        ->rule('regex:/^GTM-[A-Z0-9]+$/')
                        ->columnSpanFull(),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('footer_business_name')->label('Business')->weight('bold'),
            TextColumn::make('phone')->label('Phone'),
            TextColumn::make('updated_at')->label('Last updated')->dateTime()->sortable(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ListSiteSettings::route('/'), 'create' => CreateSiteSetting::route('/create'), 'edit' => EditSiteSetting::route('/{record}/edit')];
    }
}
