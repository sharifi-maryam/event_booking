<?php


namespace App\Repositories\V1\User;

use App\Models\V1\User\User;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
use RuntimeException;

class UserRepository extends BaseRepository
{
    /**
     * @return string
     */
    public function model(): string
    {
        return User::class;
    }

    /**
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * @param array $data
     * @return User
     */
    public function create(array $data): User
    {
        $payload = [
            'name' => $data['name'] ?? null,
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'] ?? null,
        ];

        return User::create($payload);
    }
}
