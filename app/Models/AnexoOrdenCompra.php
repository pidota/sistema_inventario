<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AnexoOrdenCompra extends Model
{
    use HasFactory;

    protected $table = 'anexos_orden_compra';

    protected $fillable = [
        'orden_compra_id',
        'nombre_archivo',
        'ruta_archivo',
        'tipo_documento',
        'extension',
        'tamanio',
        'usuario_id'
    ];

    // Relaciones
    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    // Métodos útiles
    public function getUrlAttribute()
    {
        return Storage::url($this->ruta_archivo);
    }

    public function getTamanioFormateadoAttribute()
    {
        if (!$this->tamanio) return 'N/A';
        
        $bytes = $this->tamanio;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }

    public function getIconoAttribute()
    {
        return match($this->extension) {
            'pdf' => 'fa-file-pdf text-danger',
            'jpg', 'jpeg', 'png' => 'fa-file-image text-primary',
            'doc', 'docx' => 'fa-file-word text-info',
            'xls', 'xlsx' => 'fa-file-excel text-success',
            default => 'fa-file text-secondary'
        };
    }
}
