<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    public $baseURL = 'http://localhost:8080/';

    public $indexPage = '';

    public $uriProtocol = 'REQUEST_URI';

    public $defaultLocale = 'id';

    public $negotiateLocale = false;

    public $supportedLocales = ['id', 'en'];

    public $appTimezone = 'Asia/Jakarta';

    public $charset = 'UTF-8';

    public $forceGlobalSecureRequests = false;

    public $sessionDriver = 'CodeIgniter\Session\Handlers\FileHandler';

    public $sessionCookieName = 'ci_session';

    public $sessionExpiration = 7200;

    public $sessionSavePath = WRITEPATH . 'session';

    public $sessionMatchIP = false;

    public $sessionTimeToUpdate = 300;

    public $sessionRegenerateDestroy = false;

    public $cookiePrefix = '';

    public $cookieDomain = '';

    public $cookiePath = '/';

    public $cookieSecure = false;

    public $cookieHTTPOnly = true;

    public $cookieSameSite = 'Lax';

    // PERBAIKAN: Ubah dari string menjadi array
    public $proxyIPs = [];

    public $CSRFTokenName = 'csrf_test_name';

    public $CSRFHeaderName = 'X-CSRF-TOKEN';

    public $CSRFCookieName = 'csrf_cookie_name';

    public $CSRFExpire = 7200;

    public $CSRFRegenerate = true;

    public $CSRFRedirect = true;

    public $CSPEnabled = false;

    // Tambahkan properti ini untuk mengatasi error
    public $allowedHostnames = [];

    // Jika menggunakan CodeIgniter 4.4+, tambahkan juga properti ini
    public $deniedIPAddr = [];
    public $trustedHostnames = [];
    public $uriAllowedPorts = [80, 443];
}