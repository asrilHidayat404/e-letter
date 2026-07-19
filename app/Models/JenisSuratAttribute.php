<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSuratAttribute extends Model
{

    protected $table = 'jenis_surat_attributes';

    protected $fillable = [
        'jenis_surat_id',
        'key',
        'label',
        'type',
        'is_required',
        'options',
        'default_value',
        'placeholder',
        'help_text',
        'order',
        'is_show_in_table',
        'is_show_in_form',
        'is_show_in_surat',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'is_show_in_table' => 'boolean',
        'is_show_in_form' => 'boolean',
        'is_show_in_surat' => 'boolean',
    ];

    // ⭐ Relasi ke jenis surat
    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class);
    }

    // ⭐ Scope untuk yang aktif di form
    public function scopeFormActive($query)
    {
        return $query->where('is_show_in_form', true);
    }

    // ⭐ Scope untuk yang aktif di surat
    public function scopeSuratActive($query)
    {
        return $query->where('is_show_in_surat', true);
    }

    // ⭐ Scope untuk yang aktif di tabel
    public function scopeTableActive($query)
    {
        return $query->where('is_show_in_table', true);
    }

    // ⭐ Scope untuk required
    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }

    // ⭐ Accessor untuk options sebagai array
    public function getOptionsArrayAttribute()
    {
        return is_array($this->options) ? $this->options : [];
    }

    // ⭐ Accessor untuk type label
    public function getTypeLabelAttribute()
    {
        $types = [
            'text' => 'Text',
            'textarea' => 'Textarea',
            'number' => 'Number',
            'date' => 'Date',
            'datetime' => 'DateTime',
            'time' => 'Time',
            'email' => 'Email',
            'phone' => 'Phone',
            'url' => 'URL',
            'select' => 'Select Dropdown',
            'checkbox' => 'Checkbox',
            'radio' => 'Radio Button',
            'file' => 'File Upload',
            'image' => 'Image Upload',
            'color' => 'Color Picker',
        ];
        return $types[$this->type] ?? $this->type;
    }
}
