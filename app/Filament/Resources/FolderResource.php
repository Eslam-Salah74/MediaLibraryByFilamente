<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Folder;
use Pages\FolderMedia;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\FolderResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\FolderResource\RelationManagers;

class FolderResource extends Resource
{
    protected static ?string $model = Folder::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder-plus';
    protected static ?string $navigationLabel = 'ادارة الملفات';
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->whereNull('model_id');
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema(
                [
                    Card::make()->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('اسم المجلد')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('description')
                            ->label('الوصف'),

                        Forms\Components\ColorPicker::make('color')
                            ->label('لون المجلد'),

                        Forms\Components\Select::make('icon')
                            ->label('أيقونة المجلد')
                            ->options([
                                'heroicon-o-folder' => 'مجلد',
                                'heroicon-o-photo' => 'صور',
                                'heroicon-o-document' => 'مستند',
                                'heroicon-o-video-camera' => 'فيديو',
                                'heroicon-o-musical-note' => 'موسيقى',
                                'heroicon-o-archive-box' => 'أرشيف',
                                'heroicon-o-chart-bar' => 'إحصائيات',
                                'heroicon-o-cloud' => 'سحابة',
                                'heroicon-o-server' => 'خادم',
                                'heroicon-o-cog' => 'إعدادات',
                                'heroicon-o-shield-check' => 'آمن',
                                'heroicon-o-star' => 'مميز',
                                'heroicon-o-heart' => 'مفضل',
                                'heroicon-o-bookmark' => 'مرجع',
                                'heroicon-o-briefcase' => 'عمل',
                                'heroicon-o-academic-cap' => 'تعليم',
                                'heroicon-o-calendar' => 'تقويم',
                                'heroicon-o-map' => 'خريطة',
                                'heroicon-o-gift' => 'هدية',
                                'heroicon-o-flag' => 'علم',
                            ])
                            ->searchable()
                            ->default('heroicon-o-folder'),

                        Forms\Components\Toggle::make('is_protected')
                            ->label('محمي بكلمة سر')
                            ->reactive(),

                        Forms\Components\TextInput::make('password')
                            ->label('كلمة السر')
                            ->password()
                            ->required(fn($get) => $get('is_protected'))
                            ->visible(fn($get) => $get('is_protected')),
                        Forms\Components\Hidden::make('model_id')
                            ->default(request()->get('model_id')),
                        Forms\Components\Hidden::make('model_type')
                            ->default(request()->get('model_id') ? Folder::class : null),
                    ])

                ]
            );
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\Layout\View::make('filament.tables.folder-card')
            ])
            ->contentGrid([
                'sm' => 4,
                'md' => 4,
                'lg' => 4,
                'xl' => 4,
            ])
            ->actions([
                Tables\Actions\Action::make('openFolder')
                    ->label('')
                    ->tooltip('افتح المجلد')
                    ->icon('heroicon-o-folder-open')
                    ->color('primary')
                    ->button()
                    ->size('sm')
                    ->url(fn($record) => FolderResource::getUrl('folder', ['record' => $record->id]))
                    ->extraAttributes(['class' => 'w-8 h-8']),

                Tables\Actions\EditAction::make()
                    ->label('')
                    ->tooltip('تعديل')
                    ->icon('heroicon-o-pencil')
                    ->color('gray')
                    ->button()
                    ->size('sm')
                    ->extraAttributes(['class' => 'w-8 h-8']),

                Tables\Actions\DeleteAction::make()
                    ->label('')
                    ->tooltip('حذف')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->button()
                    ->size('sm')
                    ->extraAttributes(['class' => 'w-8 h-8']),
            ]);
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFolders::route('/'),
            'create' => Pages\CreateFolder::route('/create'),
            'edit' => Pages\EditFolder::route('/{record}/edit'),
            'folder' => Pages\FolderMedia::route('/{record}/media'),
        ];
    }
}
