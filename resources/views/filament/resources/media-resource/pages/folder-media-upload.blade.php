<x-filament::page>
    <div class="space-y-6">
        <h2 class="text-xl font-bold mb-4">
            محتوى المجلد: {{ $record->name }}
        </h2>
        <form method="POST" action="{{ route('filament.resources.media-resource.upload', ['folderId' => $record->id]) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="media" class="block text-sm font-medium text-gray-700 dark:text-gray-300">اختر ملفات للتحميل</label>
                <input type="file" name="media[]" id="media" multiple class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
            </div>
            <div>
                <button type="submit" class="fi-btn fi-btn-color-primary fi-btn-size-md">
                    رفع الملفات
                </button>
                <a href="{{ \App\Filament\Resources\MediaResource::getUrl('folder', ['record' => $record->id]) }}" class="fi-btn fi-btn-color-secondary fi-btn-size-md">
                    رجوع إلى المجلد
                </a>
            </div>
</x-filament::page>

