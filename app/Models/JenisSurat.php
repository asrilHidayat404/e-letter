<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\JenisSuratAttribute;

class JenisSurat extends Model
{
    use SoftDeletes;

    protected $table = 'jenis_surats';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'icon',
        'warna',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ⭐ Relasi ke atribut
    public function attributes()
    {
        return $this->hasMany(JenisSuratAttribute::class)->orderBy('order');
    }

    // ⭐ Relasi ke template
    public function templates()
    {
        return $this->hasMany(SuratTemplate::class);
    }

    // ⭐ Relasi ke pengajuan
    public function pengajuans()
    {
        return $this->hasMany(PengajuanPermohonan::class);
    }

    // ⭐ Scope untuk yang aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ⭐ Scope untuk search
    public function scopeSearch($query, $search)
    {
        return $query->where('kode', 'LIKE', "%{$search}%")
                     ->orWhere('nama', 'LIKE', "%{$search}%")
                     ->orWhere('deskripsi', 'LIKE', "%{$search}%");
    }

    // ⭐ Accessor untuk badge color
    public function getBadgeColorAttribute()
    {
        return $this->is_active ? 'success' : 'danger';
    }

    // ⭐ Accessor untuk status text
    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'Aktif' : 'Nonaktif';
    }

    // ⭐ Ambil atribut yang aktif di form
    public function getFormAttributes()
    {
        return $this->attributes()->where('is_show_in_form', true)->get();
    }

    // ⭐ Ambil atribut yang aktif di surat
    public function getSuratAttributes()
    {
        return $this->attributes()->where('is_show_in_surat', true)->get();
    }

    // ⭐ Generate form fields
    public function getFormFields()
    {
        $fields = [];
        foreach ($this->getFormAttributes() as $attr) {
            $field = [
                'key' => $attr->key,
                'label' => $attr->label,
                'type' => $attr->type,
                'required' => $attr->is_required,
                'placeholder' => $attr->placeholder,
                'help_text' => $attr->help_text,
                'default' => $attr->default_value,
                'order' => $attr->order,
            ];

            if (in_array($attr->type, ['select', 'checkbox', 'radio'])) {
                $field['options'] = $attr->options ?? [];
            }

            $fields[] = $field;
        }
        return $fields;
    }

    // ⭐ Validasi data berdasarkan atribut
    public function validateData($data)
    {
        $rules = [];
        $messages = [];

        foreach ($this->attributes as $attr) {
            $rule = [];

            if ($attr->is_required) {
                $rule[] = 'required';
                $messages[$attr->key . '.required'] = $attr->label . ' wajib diisi.';
            }

            switch ($attr->type) {
                case 'email':
                    $rule[] = 'email';
                    $messages[$attr->key . '.email'] = $attr->label . ' harus berupa email yang valid.';
                    break;
                case 'number':
                    $rule[] = 'numeric';
                    $messages[$attr->key . '.numeric'] = $attr->label . ' harus berupa angka.';
                    break;
                case 'date':
                    $rule[] = 'date';
                    $messages[$attr->key . '.date'] = $attr->label . ' harus berupa tanggal yang valid.';
                    break;
                case 'datetime':
                    $rule[] = 'date_format:Y-m-d H:i:s';
                    break;
                case 'url':
                    $rule[] = 'url';
                    $messages[$attr->key . '.url'] = $attr->label . ' harus berupa URL yang valid.';
                    break;
                case 'phone':
                    $rule[] = 'regex:/^[0-9+\-\s()]*$/';
                    $messages[$attr->key . '.regex'] = $attr->label . ' harus berupa nomor telepon yang valid.';
                    break;
                case 'select':
                case 'radio':
                    if ($attr->options) {
                        $rule[] = 'in:' . implode(',', $attr->options);
                        $messages[$attr->key . '.in'] = $attr->label . ' harus salah satu dari pilihan yang tersedia.';
                    }
                    break;
                case 'file':
                case 'image':
                    $rule[] = 'file';
                    $rule[] = 'max:2048'; // 2MB
                    $messages[$attr->key . '.max'] = $attr->label . ' maksimal 2MB.';
                    if ($attr->type === 'image') {
                        $rule[] = 'image';
                        $messages[$attr->key . '.image'] = $attr->label . ' harus berupa gambar.';
                    }
                    break;
            }

            if (!empty($rule)) {
                $rules[$attr->key] = implode('|', $rule);
            }
        }

        return validator($data, $rules, $messages);
    }
}
