<?php

namespace App\Filament\Resources\HeaderMenuItems;

use App\Filament\Resources\HeaderMenuItems\Pages\CreateHeaderMenuItem;
use App\Filament\Resources\HeaderMenuItems\Pages\EditHeaderMenuItem;
use App\Filament\Resources\HeaderMenuItems\Pages\ListHeaderMenuItems;
use App\Models\HeaderMenuItem;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class HeaderMenuItemResource extends Resource
{
    protected static ?string $model = HeaderMenuItem::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3BottomLeft;
    protected static ?string $navigationLabel = 'Header Menu';
    protected static string|\UnitEnum|null $navigationGroup = 'Website';
    protected static ?string $recordTitleAttribute = 'label';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('label')
                ->label('Menu label')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(function (string $operation, $state, callable $set): void {
                    if ($operation === 'create') {
                        $set('url', '/'.Str::slug($state));
                    }
                }),
            TextInput::make('url')
                ->label('Link URL')
                ->placeholder('/services or /#about')
                ->required()
                ->helperText('Generated from the menu label for new items. You can edit this link at any time.'),
            TextInput::make('display_order')->label('Display order')->numeric()->default(0)->required(),
            Toggle::make('is_active')->label('Show in header')->default(true),
            Toggle::make('open_in_new_tab')->label('Open in new tab'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('label')->searchable()->sortable()->weight('bold'),
            TextColumn::make('url')->label('Link')->searchable(),
            TextColumn::make('display_order')->label('Order')->sortable(),
            ToggleColumn::make('is_active')
                ->label('Visible')
                ->onColor('success')
                ->offColor('danger')
                ->onIcon('heroicon-m-check')
                ->offIcon('heroicon-m-x-mark'),
        ])->defaultSort('display_order')->reorderable('display_order')
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    Action::make('publish')
                        ->label('Publish')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn (HeaderMenuItem $record): bool => ! $record->trashed() && ! $record->is_active)
                        ->action(fn (HeaderMenuItem $record) => $record->update(['is_active' => true])),
                    Action::make('unpublish')
                        ->label('Unpublish')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn (HeaderMenuItem $record): bool => ! $record->trashed() && $record->is_active)
                        ->action(fn (HeaderMenuItem $record) => $record->update(['is_active' => false])),
                    DeleteAction::make()->label('Move to trash'),
                    RestoreAction::make(),
                    ForceDeleteAction::make()->label('Delete permanently'),
                ])->tooltip('Actions'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Move to trash'),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make()->label('Delete permanently'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListHeaderMenuItems::route('/'), 'create' => CreateHeaderMenuItem::route('/create'), 'edit' => EditHeaderMenuItem::route('/{record}/edit')];
    }
}
