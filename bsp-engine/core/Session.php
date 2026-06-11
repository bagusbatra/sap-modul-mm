<?php

namespace BspEngine;

/**
 * Wraps PHP's native session and exposes SAP-style system fields
 * (sy-uname, sy-mandt, sy-sysid, sy-langu) plus a free-form data bag
 * analogous to BSP Application Class / Controller Class attributes
 * that persist across pages within one user session.
 */
class Session
{
    private const SYSTEM_ID = 'B01';
    private const CLIENT    = '100';

    public function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['sap'])) {
            $_SESSION['sap'] = [
                'uname'      => null,
                'mandt'      => self::CLIENT,
                'sysid'      => self::SYSTEM_ID,
                'langu'      => 'EN',
                'login_time' => null,
                'login_date' => null,
                'data'       => [],
            ];
        }
    }

    public function isLoggedIn(): bool
    {
        return !empty($_SESSION['sap']['uname']);
    }

    public function login(string $uname): void
    {
        $_SESSION['sap']['uname']      = strtoupper($uname);
        $_SESSION['sap']['login_time'] = date('H:i:s');
        $_SESSION['sap']['login_date'] = date('d.m.Y');
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public function uname(): string
    {
        return $_SESSION['sap']['uname'] ?? '';
    }

    public function mandt(): string
    {
        return $_SESSION['sap']['mandt'];
    }

    public function sysid(): string
    {
        return $_SESSION['sap']['sysid'];
    }

    public function langu(): string
    {
        return $_SESSION['sap']['langu'];
    }

    public function loginTime(): string
    {
        return $_SESSION['sap']['login_time'] ?? '-';
    }

    public function loginDate(): string
    {
        return $_SESSION['sap']['login_date'] ?? '-';
    }

    /**
     * Generic per-session data bag — analogous to attributes stored on a
     * BSP Application Class / Controller Class that persist across pages.
     */
    public function set(string $key, $value): void
    {
        $_SESSION['sap']['data'][$key] = $value;
    }

    public function get(string $key, $default = null)
    {
        return $_SESSION['sap']['data'][$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION['sap']['data'][$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION['sap']['data'][$key]);
    }

    public function all(): array
    {
        return $_SESSION['sap']['data'] ?? [];
    }

    public function clearData(): void
    {
        $_SESSION['sap']['data'] = [];
    }
}
