

@php
use Illuminate\Support\Str;

// جلب المجلدات الرئيسية (التي model_type ليس Folder أو model_id null)
$folders = \App\Models\Folder::with([
    'files',
    'children.files',
    'children.children.files',
    'children.children.children.files',
    'children.children.children.children.children.files',
    'children.children.children.children.children.children.files',
    'children.children.children.children.children.children.children.files',
    // 'children.children.children.children.children.children.children.children.files',
    // 'children.children.children.children.children.children.children.children.children.files',


])






->where(function($query) {
$query->whereNull('model_id')
->orWhere('model_type', '!=', \App\Models\Folder::class);
})
->latest()
->get();

$isMultiple = $field->isMultiple();
$imageEditor = $field->getImageEditor();
$directory = $field->getDirectory();
@endphp



<div x-data="{
        selected: @entangle($getStatePath()),
        showModal: false,
        hoveredId: null,
        currentFolder: null,
        currentFiles: [],
        currentSubfolders: [],
        toggle(id) {
            if (@json($isMultiple)) {
                if (!Array.isArray(this.selected)) this.selected = [];
                if (this.selected.includes(id)) {
                    this.selected = this.selected.filter(i => i !== id);
                } else {
                    this.selected.push(id);
                }
            } else {
                this.selected = this.selected === id ? null : id;
            }
        },
        isSelected(id) {
            if (@json($isMultiple)) {
                return Array.isArray(this.selected) && this.selected.includes(id);
            } else {
                return this.selected === id;
            }
        },
        formatFileSize(bytes) {
            if (bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        },
        openFolder(folder) {
            this.currentFolder = folder;
            this.currentFiles = folder.files || [];
            this.currentSubfolders = folder.children || [];
        },
        goBack() {
            this.currentFolder = null;
            this.currentFiles = [];
            this.currentSubfolders = [];
        },
        confirmSelection() {
            this.showModal = false;
        }
    }" class="space-y-4">

    <span class="whitespace-nowrap">{{ $getButtonLabel() }}</span>
    @if($isRequired())
    <sup class="text-danger-600 dark:text-danger-400 font-medium">*</sup>
    @endif

    <div class="flex items-center gap-3">
        <button type="button" @click="showModal = true" class="filament-button inline-flex items-center justify-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-1">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="whitespace-nowrap"> اختر من الوسائط</span>
        </button>



        <template x-if="@json($isMultiple) ? (selected && selected.length > 0) : selected">
            <div class="flex items-center gap-2 px-4 py-2 bg-green-100 dark:bg-green-900 border border-green-300 dark:border-green-700 rounded-lg">
                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-green-700 dark:text-green-300 font-semibold" x-text="@json($isMultiple) ? selected.length + ' ملف محدد' : '1 ملف محدد'"></span>
                <button type="button" @click="@json($isMultiple) ? selected = [] : selected = null" class="text-green-600 dark:text-green-400 hover:text-red-500 dark:hover:text-red-400 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <div x-show="showModal" x-cloak @click.self="showModal = false" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" style="display: none;">
        <div @click.stop class="bg-white dark:bg-gray-900 rounded-3xl shadow-2xl overflow-hidden flex flex-col" style="width: 1200px; max-width: 95vw; height: 800px; max-height: 90vh;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95">

            <div class="flex items-center justify-between p-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 border-b border-blue-100 dark:border-gray-700">
                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                    <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 dark:text-white text-xl">مكتبة الوسائط</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <span x-text="currentFolder ? currentFolder.name : 'جميع المجلدات'"></span> •
                            <span x-text="currentFolder ? (currentFiles.length + ' ملف، ' + currentSubfolders.length + ' مجلد فرعي') : '{{ $folders->count() }} مجلد'"></span> •
                            {{ $isMultiple ? 'اختيار متعدد' : 'اختيار مفرد' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <template x-if="currentFolder">
                        <button @click="goBack()" class="flex items-center gap-2 px-3 py-2 bg-white dark:bg-gray-800 dark:text-white border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            <span>رجوع</span>
                        </button>
                    </template>

                    <span class="px-3 py-1 bg-white dark:bg-gray-800 border border-blue-200 dark:border-gray-600 rounded-full text-sm text-blue-600 dark:text-blue-400 font-medium">
                        {{ $directory ?: 'الكل' }}
                    </span>

                    <button type="button" @click="showModal = false" class="p-2 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-6" style="height: calc(800px - 180px); overflow-y: scroll;">
                <!-- Folders View -->
                <template x-if="!currentFolder">
                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">المجلدات الرئيسية</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                            @forelse ($folders as $folder)
                            <div class="cursor-pointer group" @click="openFolder({
                                     id: {{ $folder->id }},
                                     name: '{{ addslashes($folder->name) }}',
                                     files: {{ $folder->files->toJson() }},
                                     children: {{ $folder->children->toJson() }}
                                 })">
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-blue-900/30 dark:to-indigo-900/30 rounded-xl border-2 border-blue-200 dark:border-blue-700 p-4 transition-all duration-300 hover:shadow-lg hover:scale-105 hover:border-blue-400 dark:hover:border-blue-500">
                                    <div class="flex flex-col items-center text-center">
                                        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mb-3 group-hover:bg-blue-600 transition-colors">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                            </svg>
                                        </div>
                                        <h5 class="font-semibold text-gray-800 dark:text-white text-sm mb-1 line-clamp-2">
                                            {{ $folder->name }}
                                        </h5>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">
                                            {{ $folder->files->count() }} ملف
                                            @if($folder->children->count() > 0)
                                            • {{ $folder->children->count() }} مجلد فرعي
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-span-full text-center py-8">
                                <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-800 rounded-2xl flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">لا توجد مجلدات</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </template>

                <!-- Current Folder View -->
                <template x-if="currentFolder">
                    <div>
                        <!-- Subfolders Section -->
                        <template x-if="currentSubfolders.length > 0">
                            <div class="mb-6">
                                <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">المجلدات الفرعية</h4>
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                                    <template x-for="subfolder in currentSubfolders" :key="subfolder.id">
                                        <div class="cursor-pointer group" @click="openFolder({
                         id: subfolder.id,
                         name: subfolder.name,
                         files: subfolder.files || [],
                         children: subfolder.children || []
                     })">
                                            <div class="bg-gradient-to-br from-green-50 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30 rounded-xl border-2 border-green-200 dark:border-green-700 p-4 transition-all duration-300 hover:shadow-lg hover:scale-105 hover:border-green-400 dark:hover:border-green-500">
                                                <div class="flex flex-col items-center text-center">
                                                    <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center mb-3 group-hover:bg-green-600 transition-colors">
                                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                                        </svg>
                                                    </div>
                                                    <h5 class="font-semibold text-gray-800 dark:text-white text-sm mb-1 line-clamp-2" x-text="subfolder.name"></h5>
                                                    <p class="text-xs text-gray-600 dark:text-gray-400">
                                                        <span x-text="(subfolder.files ? subfolder.files.length : 0) + ' ملف'"></span>
                                                        <template x-if="subfolder.children && subfolder.children.length > 0">
                                                            <span x-text="' • ' + subfolder.children.length + ' مجلد فرعي'"></span>
                                                        </template>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>



                        <!-- Files Section -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 dark:text-white mb-4" x-text="'ملفات ' + currentFolder.name"></h4>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                                <template x-for="file in currentFiles" :key="file.id">
                                    <div class="relative group cursor-pointer transition-all duration-300 transform hover:scale-105" x-data="{ isHovered: false }" @mouseenter="isHovered = true; hoveredId = file.id" @mouseleave="isHovered = false; hoveredId = null" @click="toggle(file.id)">
                                        <div class="bg-white dark:bg-gray-800 rounded-xl border-2 transition-all duration-300 overflow-hidden shadow-sm hover:shadow-xl w-full aspect-[4/5]" :class="{
                                            'border-blue-500 ring-4 ring-blue-100 dark:ring-blue-900 shadow-lg': isSelected(file.id),
                                            'border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-600': !isSelected(file.id)
                                        }">
                                            <div class="relative bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 overflow-hidden w-full aspect-[4/3]">
                                                <template x-if="file.mime_type && file.mime_type.startsWith('image/')">
                                                    <img :src="'{{ asset('storage/') }}/' + file.path" :alt="file.name" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy">
                                                </template>
                                                <template x-if="file.mime_type && file.mime_type.startsWith('video/')">
                                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-purple-500 to-blue-500">
                                                        <div class="text-white text-4xl">🎬</div>
                                                        <div class="absolute bottom-3 right-3 bg-black/80 text-white text-xs px-2 py-1 rounded-full">
                                                            فيديو
                                                        </div>
                                                    </div>
                                                </template>
                                                <template x-if="file.mime_type && file.mime_type.startsWith('audio/')">
                                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-green-500 to-emerald-500">
                                                        <div class="text-white text-4xl">🎵</div>
                                                    </div>
                                                </template>
                                                <template x-if="file.mime_type === 'application/pdf'">
                                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-red-500 to-pink-500">
                                                        <div class="text-white text-4xl">📄</div>
                                                    </div>
                                                </template>
                                                <template x-if="!file.mime_type || (!file.mime_type.startsWith('image/') && !file.mime_type.startsWith('video/') && !file.mime_type.startsWith('audio/') && file.mime_type !== 'application/pdf')">
                                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-orange-500 to-amber-500 p-4">
                                                        <div class="text-white text-3xl mb-2">📁</div>
                                                        <div class="text-white text-xs font-bold text-center" x-text="file.name.split('.').pop().toUpperCase()"></div>
                                                    </div>
                                                </template>

                                                <!-- Selection Indicator -->
                                                <div class="absolute top-2 right-2 transition-all duration-300" :class="{
                                                    'opacity-100 transform scale-100': isSelected(file.id) || isHovered,
                                                    'opacity-0 transform scale-90': !isSelected(file.id) && !isHovered
                                                }">
                                                    <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center shadow-lg" :class="{
                                                        'bg-blue-500 border-blue-500': isSelected(file.id),
                                                        'bg-white/90 dark:bg-gray-800/90 border-gray-300 dark:border-gray-600': !isSelected(file.id)
                                                    }">
                                                        <svg x-show="isSelected(file.id)" class="w-3 h-3 text-white animate-bounce-in" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        <svg x-show="!isSelected(file.id) && isHovered" class="w-3 h-3 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                        </svg>
                                                    </div>
                                                </div>

                                                <!-- File Type Badge -->
                                                <div class="absolute top-2 left-2">
                                                    <span class="px-1.5 py-0.5 bg-black/70 text-white text-xs rounded-full font-medium" x-text="
                                                        file.mime_type ? (
                                                            file.mime_type.startsWith('image/') ? 'صورة' :
                                                            file.mime_type.startsWith('video/') ? 'فيديو' :
                                                            file.mime_type.startsWith('audio/') ? 'صوت' :
                                                            file.mime_type === 'application/pdf' ? 'PDF' :
                                                            file.name.split('.').pop().toUpperCase()
                                                        ) : file.name.split('.').pop().toUpperCase()
                                                    "></span>
                                                </div>

                                                <!-- Hover Overlay -->
                                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                                    <div class="text-white text-center transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                                        <div class="text-sm font-semibold">انقر للتحديد</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- File Info -->
                                            <div class="p-2 flex-1">
                                                <h4 class="font-semibold text-gray-800 dark:text-white text-xs mb-1 line-clamp-2 leading-tight" :title="file.name" x-text="file.name"></h4>
                                                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                                                    <span class="text-xs" x-text="formatFileSize(file.size)"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Image Editor Button -->
                                        <template x-if="file.mime_type && file.mime_type.startsWith('image/') && @json($imageEditor)">
                                            <div class="absolute bottom-16 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                                <button type="button" @click.stop="$dispatch('open-image-cropper', { id: file.id, url: '{{ asset('storage/') }}/' + file.path })" class="bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 px-2 py-1 rounded-full text-xs font-semibold shadow-lg border border-blue-200 dark:border-blue-700 hover:bg-blue-50 dark:hover:bg-blue-900 transition-colors duration-200 flex items-center space-x-1 rtl:space-x-reverse">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                                    </svg>
                                                    <span>تعديل</span>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                <!-- Empty Files State -->
                                <template x-if="currentFiles.length === 0 && currentSubfolders.length === 0">
                                    <div class="col-span-full text-center py-16">
                                        <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 rounded-3xl flex items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-600 dark:text-gray-300 mb-2">لا توجد ملفات</h3>
                                        <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto" x-text="'لا توجد ملفات في مجلد ' + currentFolder.name"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="p-6 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <template x-if="@json($isMultiple) ? (selected && selected.length > 0) : selected">
                            <div class="flex items-center gap-2 px-4 py-2 bg-green-100 dark:bg-green-900 border border-green-300 dark:border-green-700 rounded-lg">
                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-green-700 dark:text-green-300 font-semibold" x-text="@json($isMultiple) ? selected.length + ' ملف محدد' : '1 ملف محدد'"></span>
                            </div>
                        </template>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" @click="showModal = false" class="px-6 py-2.5 bg-gray-200 dark:bg-gray-700 dark:text-white text-gray-700 dark:text-gray-300 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                            إلغاء
                        </button>
                        <button type="button" @click="confirmSelection" class="px-6 text-white py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                            تأكيد الاختيار
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] {
        display: none !important;
    }

    .overflow-y-auto::-webkit-scrollbar {
        width: 10px;
    }

    .overflow-y-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .dark .overflow-y-auto::-webkit-scrollbar-track {
        background: #374151;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #3b82f6;
        border-radius: 10px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: #2563eb;
    }

    .animate-bounce-in {
        animation: bounceIn 0.3s ease-out;
    }

    @keyframes bounceIn {
        0% {
            transform: scale(0.3);
            opacity: 0;
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

</style>
