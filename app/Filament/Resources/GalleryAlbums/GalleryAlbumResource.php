<?php

namespace App\Filament\Resources\GalleryAlbums;

use App\Filament\Resources\GalleryAlbums\Pages\CreateGalleryAlbum;
use App\Filament\Resources\GalleryAlbums\Pages\EditGalleryAlbum;
use App\Filament\Resources\GalleryAlbums\Pages\ListGalleryAlbums;
use App\Models\GalleryAlbum;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class GalleryAlbumResource extends Resource
{
    protected static ?string $model = GalleryAlbum::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;
    protected static ?string $navigationLabel = 'Photo Gallery';
    protected static string|\UnitEnum|null $navigationGroup = 'Website';
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Gallery album')->columnSpanFull()->tabs([
                Tab::make('Album details')->icon('heroicon-o-pencil-square')->components([
                    TextInput::make('title')->required()->live(onBlur: true)
                        ->afterStateUpdated(function (string $operation, $state, callable $set): void {
                            if ($operation === 'create') { $set('slug', Str::slug($state)); }
                        }),
                    TextInput::make('slug')->required()->unique(ignoreRecord: true)
                        ->helperText('Auto-generated from the album title, but can be edited.'),
                    Textarea::make('description')->rows(3)->columnSpanFull()
                        ->helperText('A short introduction shown on the album card and gallery page.'),
                    FileUpload::make('cover_image')->label('Album thumbnail')->disk('public')->directory('gallery/covers')->image()->deletable()->columnSpanFull()
                        ->helperText('Recommended: 1600 × 1000 px. Oversized uploads are resized and compressed automatically.'),
                ]),
                Tab::make('Album photos')->icon('heroicon-o-photo')->components([
                    FileUpload::make('images')
                        ->label('Album photos')
                        ->disk('public')
                        ->directory('gallery/photos')
                        ->image()
                        ->multiple()
                        ->reorderable()
                        ->deletable()
                        ->columnSpanFull()
                        ->helperText('Upload and drag to order photos. The homepage uses the first four images from published albums, ordered by album and then photo.'),
                ]),
                Tab::make('Publishing')->icon('heroicon-o-globe-alt')->components([
                    Toggle::make('is_published')->label('Publish this album')->default(true)
                        ->helperText('Only published albums are visible to website visitors.'),
                    TextInput::make('display_order')->label('Display order')->numeric()->default(0)
                        ->helperText('Lower numbers appear first.'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('cover_image')->label('Cover')->disk('public')->width(100)->height(64),
            TextColumn::make('title')->searchable()->sortable()->weight('bold'),
            TextColumn::make('description')->limit(50)->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('display_order')->label('Order')->sortable(),
            IconColumn::make('is_published')->label('Published')->boolean(),
        ])->defaultSort('display_order')->reorderable('display_order')->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListGalleryAlbums::route('/'), 'create' => CreateGalleryAlbum::route('/create'), 'edit' => EditGalleryAlbum::route('/{record}/edit')];
    }
}
