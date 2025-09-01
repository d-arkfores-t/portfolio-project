<?php

namespace App\Models;

use App\Traits\Models\HasCompositePrimaryKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExemptClientEmailAddress extends Model
{
    use HasFactory, HasCompositePrimaryKey;

    public const TABLE_NAME = 'exempt_client_email_address';
    protected $table = self::TABLE_NAME;
    protected $primaryKey = ['email_address', 'scope'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'email_address',
        'scope',
    ];

    public static function isEmailExemptForClient(string $clientId, string $email): bool
    {
        return static::where('email_address', $email)
            ->where('scope', $clientId)
            ->exists();
    }

    /**
     * Get the email addresses that are exempt from licencing checks for the specified scope.
     *
     * @param int $scope
     * @param bool $includeGlobal
     * @return mixed
     */
    public function getExemptEmailsForScope(int $scope, bool $includeGlobal = false): mixed
    {
        $query = $this->where('scope', $scope);

        if ($includeGlobal) {
            $query->orWhere('scope', 'global');
        }

        return $query
            ->select('email_address')
            ->distinct()
            ->get();
    }

    public function getGlobalExemptEmails()
    {
        return $this->getExemptEmailsForScope('global');
    }
}
