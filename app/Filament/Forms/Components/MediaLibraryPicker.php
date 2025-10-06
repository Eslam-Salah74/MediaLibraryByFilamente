<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Field;
use Closure;
use Illuminate\Contracts\Support\Htmlable;

class MediaLibraryPicker extends Field
{
    protected string $view = 'filament.forms.components.media-library-picker';

    protected bool $isMultiple = false;
    protected string $directory = '';
    protected array $acceptedFileTypes = [];
    protected int $maxSize = 0;
    protected bool $imageEditor = false;
    protected array $imageEditorAspectRatios = [];
    protected int $maxFiles = 1;
    protected bool $imageOnly = false;

    public function multiple(bool $multiple = true): static
    {
        $this->isMultiple = $multiple;
        return $this;
    }

    public function isMultiple(): bool
    {
        return $this->isMultiple;
    }

    public function directory(string $directory): static
    {
        $this->directory = $directory;
        return $this;
    }

    public function getDirectory(): string
    {
        return $this->directory;
    }

    public function acceptedFileTypes(array $types): static
    {
        $this->acceptedFileTypes = $types;
        return $this;
    }

    public function getAcceptedFileTypes(): array
    {
        return $this->acceptedFileTypes;
    }

    public function maxSize(int $size): static
    {
        $this->maxSize = $size;
        return $this;
    }

    public function getMaxSize(): int
    {
        return $this->maxSize;
    }

    public function imageEditor(bool $enabled = true): static
    {
        $this->imageEditor = $enabled;
        return $this;
    }

    public function getImageEditor(): bool
    {
        return $this->imageEditor;
    }

    public function imageEditorAspectRatios(array $ratios): static
    {
        $this->imageEditorAspectRatios = $ratios;
        return $this;
    }

    public function getImageEditorAspectRatios(): array
    {
        return $this->imageEditorAspectRatios;
    }

    public function maxFiles(int $maxFiles): static
    {
        $this->maxFiles = $maxFiles;
        return $this;
    }

    public function getMaxFiles(): int
    {
        return $this->maxFiles;
    }

    public function image(bool $imageOnly = true): static
    {
        $this->imageOnly = $imageOnly;
        if ($imageOnly) {
            $this->acceptedFileTypes(['image/*']);
        }
        return $this;
    }

    public function isImageOnly(): bool
    {
        return $this->imageOnly;
    }

    // دالة للحصول على نص الزر تلقائياً
    public function getButtonLabel()
    {
        $fieldLabel = $this->getLabel();

        if ($fieldLabel && $fieldLabel !== '') {
            return $fieldLabel;
        }
    }

    public function required(Closure|bool $condition = true): static
    {
        parent::required($condition);
        return $this;
    }
}
