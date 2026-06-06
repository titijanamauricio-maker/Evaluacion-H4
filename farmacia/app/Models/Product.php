<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    protected $table = 'productos';
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'principio_activo',
        'presentacion',
        'categoria_id',
        'laboratorio_id',
        'precio_costo',
        'precio_venta',
        'requiere_receta',
        'activo',
    ];

    protected $appends = ['code', 'name', 'price', 'stock', 'laboratory'];

    protected $casts = [
        'precio_venta' => 'decimal:2',
    ];

    public static function mapFormData(array $data, ?int $fallbackLaboratoryId = null): array
    {
        $laboratoryId = $fallbackLaboratoryId;

        if (! empty($data['laboratory'] ?? null)) {
            try {
                $resolvedLaboratoryId = (int) DB::table('laboratorios')
                    ->where('nombre', trim((string) $data['laboratory']))
                    ->value('id');

                if ($resolvedLaboratoryId > 0) {
                    $laboratoryId = $resolvedLaboratoryId;
                }
            } catch (\Throwable $e) {
                $laboratoryId = $laboratoryId ?? 1;
            }
        }

        return [
            'codigo' => (string) ($data['code'] ?? ''),
            'nombre' => (string) ($data['name'] ?? ''),
            'precio_venta' => (float) ($data['price'] ?? 0),
            'laboratorio_id' => $laboratoryId ?? 1,
        ];
    }

    public function getCodeAttribute(): ?string
    {
        return $this->attributes['codigo'] ?? null;
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['nombre'] ?? null;
    }

    public function getPriceAttribute(): float
    {
        return (float) ($this->attributes['precio_venta'] ?? 0);
    }

    public function getStockAttribute(): int
    {
        return (int) DB::table('stock')
            ->where('producto_id', $this->getKey())
            ->sum('cantidad');
    }

    public function getLaboratoryAttribute(): ?string
    {
        return DB::table('laboratorios')
            ->where('id', $this->attributes['laboratorio_id'] ?? null)
            ->value('nombre');
    }
}
