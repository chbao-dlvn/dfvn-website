<?php
namespace App\Enums\Customer;

// a Laravel specific base class
use Spatie\Enum\Laravel\Enum;

/**
 * @method static self INACTIVATED()
 * @method static self DELETED()
 * @method static self ACTIVATED()
 */
final class StatusEnum extends Enum {

    protected static function values(): array
    {
        return [
            'INACTIVATED' => 0,
            'DELETED' => 2,
            'ACTIVATED'  => 1,
        ];
    }
    //
    protected static function labels(): array
    {
        return [
            'INACTIVATED' => 'Inactive',
            'DELETED' => 'Deleted',
            'ACTIVATED'  => 'Active',
        ];
    }
}