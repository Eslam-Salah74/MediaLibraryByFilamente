<?php

namespace App\Filament\Resources\FolderResource\Pages;

use App\Models\Folder;
use App\Models\FileUpload as FileUploadModel; // alias للموديل
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload as FileUploadField; // alias للمكوّن
use App\Filament\Resources\FolderResource;
use Filament\Forms\Components\ColorPicker;

class FolderMedia extends Page
{
    protected static string $resource = FolderResource::class;

    protected static string $view = 'filament.resources.media-resource.pages.folder-media';

    public $record;
    public $images;

    public function mount($record): void
    {
        $this->record = Folder::findOrFail($record);

        // لو محتاج تعرض الصور في الـ view
        $this->images = FileUploadModel::where('folder_id', $this->record->id)->get();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('add_folder')
                ->label('إضافة مجلد فرعى')
                ->icon('heroicon-o-folder-plus')
                ->color('success')
                ->form([
                    TextInput::make('name')
                        ->label('اسم المجلد')
                        ->required()
                        ->maxLength(255),

                    Textarea::make('description')
                        ->label('الوصف'),

                    ColorPicker::make('color')
                        ->label('لون المجلد'),

                    Select::make('icon')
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

                    Toggle::make('is_protected')
                        ->label('محمي بكلمة سر')
                        ->reactive(),

                    TextInput::make('password')
                        ->label('كلمة السر')
                        ->password()
                        ->required(fn($get) => $get('is_protected'))
                        ->visible(fn($get) => $get('is_protected')),

                    Hidden::make('model_id')->default($this->record->id),
                    Hidden::make('model_type')->default(Folder::class),
                    Hidden::make('parent_id')->default($this->record->id),
                ])
                ->action(function (array $data) {
                    Folder::create($data);
                }),

            // ---------------- add_media action ----------------
            Action::make('add_media')
                ->label('إضافة وسائط')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->form([
                    Hidden::make('folder_id')->default($this->record->id),

                    FileUploadField::make('file') // استخدمنا alias للفيو
                        ->label('Upload File')
                        ->directory('uploads/files')
                        ->acceptedFileTypes([
                            'image/*',
                            'video/*',
                            'audio/*',
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        ])
                        ->maxSize(20480) // 20MB
                        ->imageEditor() // محرر للصور فقط
                        ->imageEditorAspectRatios(['16:9', '4:3', '1:1', '2:3'])
                        ->required(),
                ])
                ->action(function (array $data) {
                    // القيمة المرجعة ممكن تبقى سلسلة أو مصفوفة لو multi
                    $path = $data['file'];
                    if (is_array($path)) {
                        // لو متعدد، ناخد الأول (لو عايز تدعم متعدد اعمل loop)
                        $path = $path[0] ?? null;
                    }

                    if (! $path) {
                        // ما فيش ملف — ممكن تبقى فشلت عملية الرفع
                        return;
                    }

                    $fullPath = storage_path('app/public/' . $path);
                    $mime = is_file($fullPath) ? mime_content_type($fullPath) : null;
                    $size = is_file($fullPath) ? filesize($fullPath) : null;

                    // هنا بنستخدم موديل الملف (alias FileUploadModel) عشان ما يحصلش collision
                    FileUploadModel::create([
                        'folder_id' => $data['folder_id'],
                        'name'      => basename($path),
                        'path'      => $path,
                        'mime_type' => $mime,
                        'size'      => $size,
                    ]);

                    // لو حابب تحدث القائمة فى نفس الصفحة بعد الحفظ:
                    $this->images = FileUploadModel::where('folder_id', $this->record->id)->get();
                }),

            Action::make('go_back')
                ->label('رجوع')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('gray')
                ->url(function () {
                    // المجلد الحالي
                    $currentFolder = $this->record;

                    // لو مفيش parent_id يرجع للـ index
                    if (! $currentFolder->model_id) {
                        return route('filament.admin.resources.folders.index');
                    }

                    // لو فيه parent_id يرجع للـ media بتاع الأب
                    return route('filament.admin.resources.folders.folder', ['record' => $currentFolder->model_id]);
                })

        ];
    }
}
