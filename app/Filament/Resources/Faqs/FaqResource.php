<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static ?string $navigationLabel = 'FAQs';

    protected static string|\UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Question & answer')
                ->description('Write a clear question and a concise answer that patients can understand easily.')
                ->columns(2)
                ->components([
                    TextInput::make('question')
                        ->label('Question')
                        ->placeholder('For example: How can I book an appointment?')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('answer')
                        ->label('Answer')
                        ->placeholder('Provide a helpful, patient-friendly answer...')
                        ->required()
                        ->rows(7)
                        ->columnSpanFull(),
                ]),
            Section::make('Organization & visibility')
                ->description('Use a category to group related questions and control where this FAQ appears in the list.')
                ->columns(2)
                ->components([
                    TextInput::make('category')
                        ->label('Category')
                        ->placeholder('General, Appointments, Billing...')
                        ->helperText('Optional. Leave blank to show under General FAQs.'),
                    TextInput::make('display_order')
                        ->label('Display order')
                        ->numeric()
                        ->minValue(0)
                        ->default(0)
                        ->required()
                        ->helperText('Lower numbers are listed first.'),
                    Toggle::make('is_active')
                        ->label('Publish this FAQ')
                        ->default(true)
                        ->helperText('Only published FAQs are visible on the website.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('question')
                ->searchable()
                ->sortable()
                ->weight('bold')
                ->description(fn (Faq $record): string => str($record->answer)->stripTags()->limit(88)),
            TextColumn::make('category')
                ->badge()
                ->color('info')
                ->placeholder('General')
                ->toggleable(),
            TextColumn::make('display_order')->label('Order')->sortable()->alignCenter(),
            ToggleColumn::make('is_active')
                ->label('Status')
                ->onColor('success')
                ->offColor('danger')
                ->onIcon('heroicon-m-check')
                ->offIcon('heroicon-m-x-mark'),
        ])->defaultSort('display_order')->reorderable('display_order')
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
            'index' => ListFaqs::route('/'),
            'create' => CreateFaq::route('/create'),
            'edit' => EditFaq::route('/{record}/edit'),
        ];
    }
}
