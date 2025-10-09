<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;  // Si en algún momento deseas implementar borrado lógico

/**
 * Modelo TitularTarjeta
 *
 * Representa a los titulares de tarjetas en la base de datos.
 */
class TitularTarjeta extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada al modelo.
     */
    protected $table = 'titular_tarjetas';

    /**
     * Los atributos que son asignables en masa.
     */
    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'direccion',
    ];

    /**
     * Los atributos que se ocultan en las respuestas JSON.
     */
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     */
    protected $casts = [
        'correo' => 'string',
        'telefono' => 'string',
    ];

    /**
     * Definición de relaciones con otros modelos (si es necesario).
     * Por ejemplo, podrías tener cuentas bancarias asociadas al titular.
     */
    public function cuentas()
    {
        return $this->hasMany(Cuenta::class, 'propietario_id');  // Relación uno a muchos con el modelo Cuenta
    }

    /**
     * Mutador para capitalizar el nombre al momento de guardar.
     */
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucwords(strtolower($value));
    }

    /**
     * Accesor para formatear el teléfono.
     */
    protected function telefono(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => '+51 ' . $value  // Asume que es un número de Perú
        );
    }

    /**
     * Query Scope: Filtra por nombre.
     */
    public function scopeBuscarPorNombre($query, $nombre)
    {
        return $query->where('nombre', 'LIKE', '%' . $nombre . '%');
    }

    /**
     * Función personalizada para verificar si el correo ya existe.
     */
    public static function correoExiste($correo)
    {
        return self::where('correo', $correo)->exists();
    }
}