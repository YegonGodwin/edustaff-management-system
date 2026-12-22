<?php

namespace App\Models;

use App\Core\Model;

/**
 * User Model
 */
class User extends Model
{
    protected string $table = 'users';

    /**
     * Find user by username
     */
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Find user by username (teacher number) or email address
     */
    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = :username OR email = :email LIMIT 1");
        $stmt->execute([
            'username' => $identifier,
            'email' => $identifier,
        ]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Hash password
     */
    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    /**
     * Generate a readable, cryptographically secure temporary password
     * Excludes ambiguous characters (0, O, 1, l, I).
     */
    public static function generateTempPassword(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $max = strlen($alphabet) - 1;
        $groups = [];

        for ($g = 0; $g < 3; $g++) {
            $chunk = '';
            for ($i = 0; $i < 4; $i++) {
                $chunk .= $alphabet[random_int(0, $max)];
            }
            $groups[] = $chunk;
        }

        return implode('-', $groups); // e.g. K7mP-9xQ2-Lw4B
    }

    /**
     * Validate a portal username candidate
     */
    public function validateUsername(string $username): ?string
    {
        $username = trim($username);
        if ($username === '') {
            return 'Username is required when creating a portal account.';
        }
        if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
            return 'Username must be 3–50 characters (letters, numbers, dots, underscores, or hyphens).';
        }
        if ($this->findByUsername($username)) {
            return "Username '{$username}' is already taken. Please choose another.";
        }
        return null;
    }

    /**
     * Provision a Teacher Portal login account for a teacher record
     * Returns ['user_id', 'username', 'email', 'temp_password'] or throws on conflict.
     */
    public function createTeacherAccount(array $teacher, ?string $customUsername = null): array
    {
        $username = trim((string)($customUsername ?? ''));
        if ($username === '') {
            $username = trim($teacher['teacher_number'] ?? '');
        }
        $email = trim($teacher['email'] ?? '');
        $fullName = trim(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? ''));

        if ($email === '') {
            throw new \InvalidArgumentException('Email is required to create a login account.');
        }

        $usernameError = $this->validateUsername($username);
        if ($usernameError !== null) {
            throw new \RuntimeException($usernameError);
        }

        if ($this->findByEmail($email)) {
            throw new \RuntimeException("A user account with email '{$email}' already exists.");
        }

        $tempPassword = self::generateTempPassword();

        $userId = $this->create([
            'username' => $username,
            'email' => $email,
            'password' => $this->hashPassword($tempPassword),
            'full_name' => $fullName !== '' ? $fullName : $username,
            'role' => 'teacher',
            'must_change_password' => 1,
        ]);

        if (!$userId) {
            throw new \RuntimeException('Failed to create teacher login account.');
        }

        return [
            'user_id' => (int)$userId,
            'username' => $username,
            'email' => $email,
            'temp_password' => $tempPassword,
        ];
    }

    /**
     * Issue a fresh temporary password and require change on next login
     */
    public function resetTempPassword(int $userId): string
    {
        $tempPassword = self::generateTempPassword();

        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET password = :password, must_change_password = 1
            WHERE id = :id
        ");
        $ok = $stmt->execute([
            'password' => $this->hashPassword($tempPassword),
            'id' => $userId,
        ]);

        if (!$ok) {
            throw new \RuntimeException('Failed to reset temporary password.');
        }

        return $tempPassword;
    }

    /**
     * Update a user's password and clear the forced password change flag
     */
    public function updatePassword(int $userId, string $newPassword): bool
    {
        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET password = :password, must_change_password = 0
            WHERE id = :id
        ");
        return $stmt->execute([
            'password' => $this->hashPassword($newPassword),
            'id' => $userId,
        ]);
    }

    /**
     * Authenticate user by username (or teacher number) or email
     */
    public function authenticate(string $identifier, string $password): ?array
    {
        $user = $this->findByUsernameOrEmail($identifier);

        if ($user && $this->verifyPassword($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }

        return null;
    }
}
