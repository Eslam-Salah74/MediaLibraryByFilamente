<x-filament::page>
    <div class="space-y-6">
        <h2 class="text-xl font-bold mb-4">
            محتوى المجلد: {{ $record->name }}
        </h2>

        {{-- المجلدات الفرعية --}}
        @php
        $subfolders = \App\Models\Folder::where('model_id', $record->id)->get();
        @endphp

        @if($subfolders->isNotEmpty())
        <div class="subfolders-section shadow-sm p-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold mb-4">المجلدات الفرعية:</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($subfolders as $folder)
                @php
                $folderColor = $folder->color ?? '#3b82f6';
                $folderIcon = $folder->icon ?? 'heroicon-o-folder';
                @endphp
                <div class="folder-card group cursor-pointer transition-all duration-300 hover:scale-105 shadow relative h-full bg-white transition duration-75 dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-white/10 dark:hover:ring-white/20 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
                    <div class="folder-main relative" style="--folder-color: {{ $folderColor }};">
                        <div class="folder-back absolute"></div>
                        <div class="folder-front relative flex flex-col items-center justify-center">
                            <div class="folder-icon mb-2">
                                <x-filament::icon :icon="$folderIcon" class="text-white w-6 h-6" />
                            </div>
                            <h3 class="folder-name text-white font-bold text-sm drop-shadow-sm text-center line-clamp-2">
                                {{ $folder->name }}
                            </h3>
                        </div>
                    </div>
                    @if($folder->description)
                    <div class="flex items-center space-x-1 rtl:space-x-reverse">
                        <span class="text-white/90 text-xs mb-2 line-clamp-2 drop-shadow-sm">
                            {{ $folder->description }}
                        </span>
                    </div>
                    @endif
                    <div class="folder-info mt-2 text-center">
                        <div class="flex justify-between items-center text-xs text-white/80">
                            <div class="flex items-center space-x-1 rtl:space-x-reverse">
                                <x-filament::icon icon="heroicon-o-clock" class="h-3 w-3" />
                                <span>{{ $folder->created_at->diffForHumans() }}</span>
                            </div>
                            @if($folder->files->count() > 0)
                            <div class="flex items-center space-x-1 rtl:space-x-reverse">
                                <x-filament::icon icon="heroicon-o-document" class="h-3 w-3" />
                                <span>{{ $folder->files->count() }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="flex justify-center gap-3 mt-3">
                        <a href="{{ \App\Filament\Resources\FolderResource::getUrl('folder', ['record' => $folder->id]) }}" class="fi-btn bg-custom-600 text-white w-8 h-8 grid place-items-center rounded-lg">

                            <x-filament::icon icon="heroicon-o-eye" class="h-4 w-4" />

                        </a>
                        {{-- <a href="{{ \App\Filament\Resources\FolderResource::getUrl('edit', ['record' => $folder->id]) }}" class="fi-btn bg-custom-600 text-white w-8 h-8 grid place-items-center rounded-lg">

                            <x-filament::icon icon="heroicon-o-pencil" class="h-4 w-4" />
                        </a> --}}
                        {{-- <a href="{{ \App\Filament\Resources\FolderResource::getUrl('edit', ['record' => $folder->id]) }}" class="fi-btn bg-custom-600 text-white w-8 h-8 grid place-items-center rounded-lg">

                             <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />

                        </a> --}}
                        {{-- <button wire:click="mountTableAction('folder', '{{ $folder->id }}')" class="fi-btn bg-red-600 text-white w-8 h-8 grid place-items-center rounded-lg">

                            <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                        </button> --}}

                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- الملفات داخل المجلد --}}
        @php
        $files = \App\Models\FileUpload::where('folder_id', $record->id)->get();
        @endphp

        <div class="files-section shadow-sm p-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold mb-4">الملفات:</h3>
            @if($files->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-6">
                @foreach($files as $file)
                @php
                $mime = $file->mime_type ?? mime_content_type(storage_path('app/public/'.$file->path));
                $isImage = Str::startsWith($mime, 'image/');
                @endphp
                <div class="file-card bg-gray-50 dark:bg-gray-900 rounded-lg shadow p-2 flex flex-col items-center relative">
                    @if($isImage)
                    <!-- الصورة clickable -->
                    <img src="{{ asset('storage/'.$file->path) }}" alt="{{ $file->name }}" class="w-full h-32 object-cover rounded-md cursor-pointer" x-data="" @click="$dispatch('open-modal', { image: '{{ asset('storage/'.$file->path) }}' })">
                    @else
                    <div class="w-full h-32 flex items-center justify-center bg-gray-200 dark:bg-gray-700 rounded-md">
                        <x-filament::icon icon="heroicon-o-document" class="w-10 h-10 text-gray-500" />
                    </div>
                    @endif
                    <div class="flex gap-2 mt-1">
                        {{-- <a href="{{ asset('storage/'.$file->path) }}" target="_blank" class="text-xs text-primary-600 hover:underline">تحميل / فتح</a> --}}

                        <!-- زر الحذف -->
                        {{-- <button wire:click="deleteFile({{ $file->id }})" type="button" class="text-xs text-red-600 hover:underline">
                            حذف
                        </button> --}}
                    </div>
                </div>

               <!-- Popup للعرض -->
               <div x-data="{ open: false, img: '' }" x-show="open" x-on:open-modal.window="open = true; img = $event.detail.image" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" x-cloak x-transition.opacity @click="open = false">
                   <div class="bg-white dark:bg-gray-800 rounded-lg p-4 max-w-3xl max-h-[90vh] overflow-auto relative" @click.stop x-transition>
                       <button @click="open = false" class="absolute top-2 right-2 text-gray-600 dark:text-gray-300 font-bold z-50">✕</button>
                       <img :src="img" class="w-full h-auto rounded-md">
                   </div>
               </div>






                @endforeach
            </div>
            @else
            <div class="text-center py-12 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                <x-filament::icon icon="heroicon-o-document" class="h-16 w-16 text-gray-400 dark:text-gray-500 mx-auto mb-4" />
                <p class="text-gray-500 dark:text-gray-400 text-lg mb-2">لا توجد ملفات</p>
                <p class="text-gray-400 dark:text-gray-500 text-sm">يمكنك رفع ملفات إلى هذا المجلد</p>
            </div>
            @endif
        </div>
    </div>

    {{-- نفس الـ style اللي عندك --}}
    <style>
        .folder-card {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            perspective: 500px;
            background: linear-gradient(135deg, var(--folder-color) 0%, color-mix(in srgb, var(--folder-color) 80%, black 20%) 100%);
            border-radius: 12px;
            padding: 16px;
            position: relative;
            overflow: hidden;
        }

        .folder-main {
            width: 120px;
            height: 100px;
            margin: 0 auto;
            position: relative;
        }

        .folder-back {
            width: 110px;
            height: 80px;
            background: color-mix(in srgb, var(--folder-color) 60%, black 40%);
            border-radius: 5px 12px 12px 5px;
            transform: rotateX(15deg) rotateY(-5deg) translateY(10px);
            box-shadow: 3px 5px 10px rgba(0, 0, 0, 0.3);
            filter: brightness(0.8);
        }

        .folder-front {
            width: 120px;
            height: 90px;
            background: var(--folder-color);
            border-radius: 6px 15px 12px 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            padding: 15px 10px;
            z-index: 10;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .folder-front::before {
            content: "";
            position: absolute;
            top: -12px;
            left: 15px;
            width: 40px;
            height: 12px;
            background: var(--folder-color);
            border-radius: 8px 8px 0 0;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
            z-index: 11;
        }

        .folder-front::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 30%;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0.3) 0%, rgba(255, 255, 255, 0) 100%);
            border-radius: 6px 15px 0 0;
            pointer-events: none;
        }

        .folder-card:hover .folder-front {
            transform: translateY(-5px) scale(1.05);
        }

        .folder-card:hover .folder-back {
            transform: rotateX(15deg) rotateY(-5deg) translateY(8px) scale(1.02);
        }

    </style>
</x-filament::page>

