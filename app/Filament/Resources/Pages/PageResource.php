<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static ?string $navigationLabel = 'Pages';

    protected static string|\UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Page content')
                ->description('Create a standalone website page. Its public address is generated from the title and can be edited.')
                ->columns(2)
                ->components([
                    TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (string $operation, ?string $state, callable $set): void {
                            if ($operation === 'create' && filled($state)) {
                                $set('slug', Str::slug($state));
                            }
                        }),
                    TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->prefix('/')
                        ->helperText('Lowercase URL text, for example: patient-rights.'),
                    Textarea::make('excerpt')
                        ->label('Short introduction')
                        ->rows(3)
                        ->columnSpanFull(),
                    RichEditor::make('content')
                        ->label('Page content')
                        ->columnSpanFull(),
                ]),
            Section::make('Image & publication')
                ->columns(2)
                ->components([
                    FileUpload::make('featured_image')
                        ->label('Featured image')
                        ->disk('public')
                        ->directory('pages')
                        ->visibility('public')
                        ->image()
                        ->previewable()
                        ->deletable()
                        ->deleteUploadedFileUsing(fn (string $file): bool => Storage::disk('public')->delete($file))
                        ->imagePreviewHeight('220')
                        ->columnSpanFull(),
                    Toggle::make('is_published')
                        ->label('Publish this page')
                        ->default(false)
                        ->helperText('Only published pages are visible on the public website.'),
                    DateTimePicker::make('published_at')
                        ->label('Publish date')
                        ->helperText('Leave blank to publish immediately when enabled.'),
                ]),
            Section::make('Page design')
                ->description('Choose the public layout. Select “About Us” for the /about page to manage its image, accordion and statistics here.')
                ->columns(2)
                ->components([
                    Select::make('layout')
                        ->label('Layout design')
                        ->options([
                            'standard' => 'Standard article',
                            'split-image' => 'Split image and content',
                            'centered' => 'Centered content',
                            'about' => 'About Us page',
                        ])
                        ->default('standard')
                        ->required(),
                    Repeater::make('accordion_items')
                        ->label('Expandable information')
                        ->helperText('Used by the About Us design.')
                        ->schema([
                            TextInput::make('title')->required(),
                            Textarea::make('content')->rows(3)->required()->columnSpanFull(),
                        ])
                        ->default([
                            ['title' => 'Our Mission', 'content' => 'To provide accessible, reliable and compassionate healthcare through skilled clinicians, clear communication, and patient-focused service.'],
                            ['title' => 'Our Vision', 'content' => 'To be Bhairahawa’s trusted care center for families seeking modern diagnostics, specialist consultation and responsive medical support.'],
                            ['title' => 'Our Values', 'content' => 'Clinical integrity, respect, safety, teamwork and continuous improvement guide every patient interaction.'],
                        ])
                        ->minItems(1)
                        ->maxItems(6)
                        ->addActionLabel('Add item')
                        ->columnSpanFull(),
                    Repeater::make('statistics')
                        ->label('Statistics')
                        ->helperText('Used by the About Us design. Add up to four items.')
                        ->schema([
                            TextInput::make('value')->label('Number')->required()->maxLength(30),
                            TextInput::make('label')->required()->maxLength(100),
                            TextInput::make('icon')->label('Font Awesome icon class')->default('fa-regular fa-heart')->required()->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->default([
                            ['value' => '3215', 'label' => 'Clients', 'icon' => 'fa-regular fa-user'],
                            ['value' => '152', 'label' => 'Hospital Rooms', 'icon' => 'fa-solid fa-door-open'],
                            ['value' => '30', 'label' => 'Years of Experience', 'icon' => 'fa-regular fa-heart'],
                            ['value' => '130', 'label' => 'Qualified Staffs', 'icon' => 'fa-regular fa-thumbs-up'],
                        ])
                        ->minItems(1)
                        ->maxItems(4)
                        ->addActionLabel('Add statistic')
                        ->columnSpanFull(),
                ]),
            Section::make('Search engine details')
                ->description('Optional details used in browser titles and search results.')
                ->columns(2)
                ->collapsed()
                ->components([
                    TextInput::make('seo_title')->label('SEO title')->maxLength(255),
                    Textarea::make('meta_description')->label('Meta description')->rows(3)->maxLength(160),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable()->weight('bold'),
                TextColumn::make('slug')->prefix('/')->copyable()->color('gray'),
                ToggleColumn::make('is_published')->label('Status'),
                TextColumn::make('published_at')->label('Published')->dateTime('M d, Y')->placeholder('Immediately')->sortable(),
                TextColumn::make('updated_at')->label('Updated')->since()->sortable()->toggleable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ])->tooltip('Actions'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
