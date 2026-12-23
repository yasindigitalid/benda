<?php
/**
 * Admin authentication: password_verify (+ automatic rehash), session ID regeneration on login,
 * lockout after repeated failures, idle timeout and user-agent binding.
 */
declare(strict_types=1);

final class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 300;   // 5 minutes
    private const IDLE_TIMEOUT = 7200;  // 2 hours

    private static ?array $user = null;

    public static function check(): bool
    {
        $id = $_SESSION['admin_id'] ?? null;
        if (!$id) {
            return false;
        }
        $fp = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        if (($_SESSION['admin_fp'] ?? '') !== $fp || time() - (int) ($_SESSION['admin_last'] ?? 0) > self::IDLE_TIMEOUT) {
            self::logout();
            return false;
        }
        $_SESSION['admin_last'] = time();
        return true;
    }

    public static function user(): ?array
    {
        if (self::$user === null && self::check()) {
            self::$user = Db::one(
                'SELECT id, nama, username, email, last_login_at FROM admin_users WHERE id = :id AND aktif = 1',
                ['id' => (int) $_SESSION['admin_id']]
            );
        }
        return self::$user;
    }

    public static function lockedSeconds(): int
    {
        return max(0, (int) ($_SESSION['login_locked_until'] ?? 0) - time());
    }

    public static function attempt(string $username, string $password): bool
    {
        if (self::lockedSeconds() > 0) {
            return false;
        }
        $user = Db::one('SELECT * FROM admin_users WHERE username = :u AND aktif = 1 LIMIT 1', ['u' => $username]);
        // Always run password_verify, even for unknown users (timing-attack mitigation).
        $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        if (!password_verify($password, $hash) || !$user) {
            $attempts = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
            $_SESSION['login_attempts'] = $attempts;
            if ($attempts >= self::MAX_ATTEMPTS) {
                $_SESSION['login_locked_until'] = time() + self::LOCK_SECONDS;
                $_SESSION['login_attempts'] = 0;
            }
            return false;
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            Db::run('UPDATE admin_users SET password_hash = :h WHERE id = :id',
                ['h' => password_hash($password, PASSWORD_DEFAULT), 'id' => $user['id']]);
        }

        session_regenerate_id(true);
        unset($_SESSION['login_attempts']);
        $_SESSION['admin_id']   = (int) $user['id'];
        $_SESSION['admin_fp']   = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        $_SESSION['admin_last'] = time();
        csrf_rotate();
        Db::run('UPDATE admin_users SET last_login_at = NOW() WHERE id = :id', ['id' => $user['id']]);
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['admin_fp'], $_SESSION['admin_last']);
        self::$user = null;
        session_regenerate_id(true);
    }
}
