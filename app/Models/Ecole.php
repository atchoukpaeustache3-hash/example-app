

<?php
use Illuminate\Database\Eloquent\Factories\HasFactory;

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ecole extends Model
{
    use HasFactory ;
    
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'profil',
        'password',
        'telephone',
        'role',
    ];
    
    //
}
