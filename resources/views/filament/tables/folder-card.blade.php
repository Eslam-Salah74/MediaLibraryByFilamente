@php
$record = $getRecord();
$folderColor = $record->color ?? '#3b82f6';
$folderIcon = $record->icon ?? 'heroicon-o-folder';
@endphp

<div class="folder-container group cursor-pointer transition-all duration-300 hover:scale-105" style="--folder-color: {{ $folderColor }};">


    <div class="folder-main relative">
        <div class="folder-back absolute"></div>
        <div class="folder-front relative flex flex-col items-center justify-center">
            <div class="folder-icon mb-2">
                <x-filament::icon :icon="$folderIcon" class="text-white w-6 h-6" />
            </div>
            <h3 class="folder-name text-white font-bold text-sm drop-shadow-sm text-center line-clamp-2">
                {{ $record->name }}
            </h3>
            @if($record->description)
            <p class="text-white/90 text-xs mb-2 line-clamp-2 drop-shadow-sm">
                {{ $record->description }}
            </p>
            @endif
        </div>
    </div>

    <div class="folder-info mt-3 text-center">
        <div class="flex justify-between items-center text-xs text-white/80">
            <div class="flex items-center space-x-1 rtl:space-x-reverse">
                <x-filament::icon icon="heroicon-o-clock" class="h-3 w-3" />
                <span>{{ $record->created_at->diffForHumans() }}</span>
            </div>
            @if($record->media_count > 0)
            <div class="flex items-center space-x-1 rtl:space-x-reverse">
                <x-filament::icon icon="heroicon-o-document" class="h-3 w-3" />
                <span>{{ $record->media_count }}</span>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .folder-container {
        width: 180px;
        perspective: 500px;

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
        background: color-mix(in srgb, var(--folder-color) 80%, black 20%);
        border-radius: 5px 12px 12px 5px;
        transform: rotateX(15deg) rotateY(-5deg) translateY(10px);
        box-shadow: 3px 5px 10px rgba(0, 0, 0, 0.3);
    }

    .folder-front {
        width: 120px;
        height: 90px;
        background: var(--folder-color);
        border-radius: 6px 15px 12px 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        padding: 15px 10px;
        z-index: 10;
        transition: all 0.3s ease;
    }

    /* لسان المجلد */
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
    }

    .folder-icon {
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .folder-name {
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
    }

    /* تأثيرات الـ hover */
    .group:hover .folder-front {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .group:hover .folder-back {
        transform: rotateX(15deg) rotateY(-5deg) translateY(8px);
    }

</style>
