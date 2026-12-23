<?php

namespace App\Filament\Resources\BlogPosts;

use App\Filament\Resources\BlogPosts\Pages\ManageBlogPosts;
use App\Models\BlogPost;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Article Title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('category')
                    ->label('Category')
                    ->default('Health & Wellness')
                    ->required(),
                TextInput::make('author_name')
                    ->label('Author')
                    ->default('Dr. Specialist'),
                DatePicker::make('published_at')
                    ->label('Published Date'),
                TextInput::make('image_url')
                    ->label('Original / Full Image URL')
                    ->url(),
                TextInput::make('thumbnail_url')
                    ->label('Homepage Thumbnail URL')
                    ->helperText('Use a cropped 800 × 950 px image. The original image is shown on the article details page.')
                    ->url(),
                Toggle::make('is_published')
                    ->label('Published')
                    ->default(true),
                Textarea::make('excerpt')
                    ->label('Short Excerpt')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->label('Full Article Body')
                    ->columnSpanFull(),
                Actions::make([
                    Action::make('generateSeoMetadata')
                        ->label('Generate SEO from article')
                        ->icon('heroicon-o-sparkles')
                        ->color('success')
                        ->action(function (Get $get, Set $set): void {
                            $title = trim((string) $get('title'));
                            $category = trim((string) $get('category'));
                            $slug = trim((string) $get('slug')) ?: Str::slug($title);
                            $source = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($get('excerpt') ?: $get('content')))) ?? '');

                            $set('meta_title', Str::limit($title . ' | Lumbini Health Care Center', 100, ''));
                            $set('meta_description', Str::limit($source, 255, ''));
                            $set('meta_keywords', implode(', ', array_filter([
                                $title,
                                $category,
                                $category !== '' ? strtolower($category) . ' Bhairahawa' : null,
                                'health article Nepal',
                                'Lumbini Health Care Center',
                            ])));
                            $set('canonical_url', url('/blog/' . Str::slug($category ?: 'health') . '/' . $slug));
                            $set('og_image_url', $get('image_url'));
                        })
                        ->successNotificationTitle('SEO metadata generated. You can edit it below.'),
                ])->columnSpanFull(),
                TextInput::make('meta_title')
                    ->label('SEO Meta Title')
                    ->helperText('Defaults to the article title and clinic name if empty.')
                    ->maxLength(100)
                    ->columnSpanFull(),
                Textarea::make('meta_description')
                    ->label('SEO Meta Description')
                    ->helperText('Defaults to the article excerpt if left empty.')
                    ->rows(3)
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('meta_keywords')
                    ->label('SEO Meta Keywords')
                    ->helperText('Use comma-separated search keywords.')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('canonical_url')
                    ->label('Canonical URL')
                    ->url()
                    ->helperText('A self-referencing article URL is used if empty.')
                    ->columnSpanFull(),
                TextInput::make('og_image_url')
                    ->label('Social Share (OG) Image URL')
                    ->url()
                    ->helperText('Defaults to the article image if empty.')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('category')
                    ->badge()
                    ->searchable(),
                TextColumn::make('author_name')
                    ->searchable(),
                TextColumn::make('published_at')
                    ->date('M d, Y')
                    ->sortable(),
                IconColumn::make('is_published')
                    ->boolean(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->recordActions([
                ActionGroup::make([
                    Action::make('preview')
                        ->label('Preview article')
                        ->icon(Heroicon::OutlinedEye)
                        ->url(fn (BlogPost $record): string => route('blog.show', [
                            'category' => Str::slug($record->category),
                            'slug' => $record->slug,
                        ]))
                        ->openUrlInNewTab(),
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
            'index' => ManageBlogPosts::route('/'),
        ];
    }
}
