<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'category',
        'amount',
        'expense_date',
        'description',
        'vendor',
        'receipt_path',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expense_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Property, Expense>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Categorías de gastos disponibles con nombres amigables e íconos.
     *
     * @return array<string, array{label: string, icon: string, color: string}>
     */
    public static function categories(): array
    {
        return [
            'maintenance' => [
                'label' => 'Mantenimiento Preventivo',
                'label_en' => 'Maintenance',
                'icon' => 'fa-screwdriver-wrench',
                'color' => 'bg-amber-50 text-amber-700 border-amber-200',
            ],
            'repairs' => [
                'label' => 'Reparaciones y Daños',
                'label_en' => 'Repairs',
                'icon' => 'fa-hammer',
                'color' => 'bg-rose-50 text-rose-700 border-rose-200',
            ],
            'utilities' => [
                'label' => 'Servicios Públicos (Agua/Luz/Gas)',
                'label_en' => 'Utilities',
                'icon' => 'fa-bolt',
                'color' => 'bg-sky-50 text-sky-700 border-sky-200',
            ],
            'taxes' => [
                'label' => 'Impuestos / Predial',
                'label_en' => 'Property Taxes',
                'icon' => 'fa-landmark',
                'color' => 'bg-purple-50 text-purple-700 border-purple-200',
            ],
            'insurance' => [
                'label' => 'Póliza de Seguro',
                'label_en' => 'Insurance',
                'icon' => 'fa-shield-halved',
                'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
            'hoa_fees' => [
                'label' => 'Cuota de Administración (PH)',
                'label_en' => 'HOA / Condo Fees',
                'icon' => 'fa-building',
                'color' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            ],
            'mortgage' => [
                'label' => 'Hipoteca / Crédito Inmobiliario',
                'label_en' => 'Mortgage',
                'icon' => 'fa-money-bill-transfer',
                'color' => 'bg-blue-50 text-blue-700 border-blue-200',
            ],
            'legal' => [
                'label' => 'Honorarios Legales / Notaría',
                'label_en' => 'Legal & Accounting',
                'icon' => 'fa-scale-balanced',
                'color' => 'bg-teal-50 text-teal-700 border-teal-200',
            ],
            'supplies' => [
                'label' => 'Suministros y Mejoras',
                'label_en' => 'Supplies & Upgrades',
                'icon' => 'fa-paint-roller',
                'color' => 'bg-orange-50 text-orange-700 border-orange-200',
            ],
            'other' => [
                'label' => 'Otros Gastos Operativos',
                'label_en' => 'Other Expenses',
                'icon' => 'fa-receipt',
                'color' => 'bg-slate-50 text-slate-700 border-slate-200',
            ],
        ];
    }

    public function categoryMeta(): array
    {
        $cats = static::categories();

        return $cats[$this->category] ?? [
            'label' => ucfirst($this->category),
            'label_en' => ucfirst($this->category),
            'icon' => 'fa-receipt',
            'color' => 'bg-slate-50 text-slate-700 border-slate-200',
        ];
    }
}
