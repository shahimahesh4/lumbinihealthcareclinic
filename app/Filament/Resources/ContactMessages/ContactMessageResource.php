<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\EditContactMessage;
use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Contact messages';

    protected static string|\UnitEnum|null $navigationGroup = 'Communications';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Visitor details')->columns(2)->components([
                TextInput::make('name')->disabled(),
                TextInput::make('email')->disabled(),
                TextInput::make('phone')->disabled(),
                TextInput::make('subject')->disabled()->placeholder('No subject'),
                Textarea::make('message')->disabled()->rows(8)->columnSpanFull(),
            ]),
            Section::make('Message handling')->components([
                Select::make('status')->options([
                    'new' => 'New',
                    'in_progress' => 'In progress',
                    'resolved' => 'Resolved',
                ])->required(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->weight('bold'),
            TextColumn::make('subject')->placeholder('General enquiry')->searchable()->limit(40),
            TextColumn::make('email')->searchable()->toggleable(),
            TextColumn::make('phone')->toggleable(),
            TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                'new' => 'danger', 'in_progress' => 'warning', default => 'success',
            }),
            TextColumn::make('created_at')->label('Received')->since()->sortable(),
        ])->defaultSort('created_at', 'desc')
            ->recordActions([
                ActionGroup::make([EditAction::make(), DeleteAction::make()])->tooltip('Actions'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactMessages::route('/'),
            'edit' => EditContactMessage::route('/{record}/edit'),
        ];
    }
}
