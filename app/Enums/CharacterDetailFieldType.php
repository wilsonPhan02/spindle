<?php

namespace App\Enums;

enum CharacterDetailFieldType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Number = 'number';
    case Date = 'date';
    case Time = 'time';
    case Select = 'select';
    case Boolean = 'boolean';

    public function label(): string
    {
        return match ($this) {
            self::Text => __('Text'),
            self::Textarea => __('Long Text'),
            self::Number => __('Number'),
            self::Date => __('Date'),
            self::Time => __('Time'),
            self::Select => __('Dropdown'),
            self::Boolean => __('Yes / No'),
        };
    }

    /**
     * Short badge shown next to a field name in the schema editor.
     */
    public function badge(): string
    {
        return match ($this) {
            self::Text => __('Text'),
            self::Textarea => __('Long Text'),
            self::Number => __('Number'),
            self::Date => __('Date'),
            self::Time => __('Time'),
            self::Select => __('Dropdown'),
            self::Boolean => __('Yes/No'),
        };
    }

    /**
     * Whether this type stores/needs a predefined list of options.
     */
    public function needsOptions(): bool
    {
        return $this === self::Select;
    }

    /**
     * ['value' => 'label', ...] map for populating a type picker <select>.
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $type) => [$type->value => $type->label()])->all();
    }
}
