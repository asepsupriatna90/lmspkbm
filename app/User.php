<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends \Modules\Core\Entities\User
{
    use HasFactory;

    // Compatibility shim. The actual User entity implementation resides in Modules/Core/Entities/User.php.
}
