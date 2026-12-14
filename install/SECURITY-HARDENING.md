Web server hardening for ORSEE
==============================

ORSEE ships `.htaccess` files that (on Apache with `AllowOverride All`):

* deny `config/` and `install/` completely,
* deny direct requests to the PHP include files in `tagsets/` and `style/`,
* return 404 for dot-files and dot-directories (e.g. `.git/`, `.env`),
* disable directory listings,
* send `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`,
  `Permissions-Policy` and a conservative `Content-Security-Policy`.

If your server ignores `.htaccess` (`AllowOverride None`, or nginx), put the
equivalent rules into the server/vhost configuration.

Settings that can only be made at server level:

Apache (e.g. `/etc/httpd/conf.d/security.conf`):

    ServerTokens Prod
    ServerSignature Off
    TraceEnable Off

PHP (e.g. `/etc/php.d/99-security.ini`, then restart php-fpm):

    expose_php = Off
    display_errors = Off
    log_errors = On
    session.cookie_httponly = 1
    session.use_strict_mode = 1

When the site runs on HTTPS (strongly recommended: it carries passwords
and personal data), also:

    # Apache, in the HTTPS vhost
    Header always set Strict-Transport-Security "max-age=31536000"

and in `config/settings.php` add `'secure'=>true` to the
`session_set_cookie_params()` array.

Deployment: do not serve a git checkout's `.git` directory. Either keep the
`.htaccess` rule above active, or deploy with `git archive`/rsync excluding `.git`.
Check with: `curl -I https://your.site/orsee/.git/HEAD` (must not be 200).

Accounts after installation
---------------------------

The installation creates the administrator `orsee_install` with the password
`install`. Anyone who knows ORSEE can log in with it, and the account has every
right (installer type).

* ORSEE now forces a password change when someone logs in with the shipped
  password, and refuses `install` as a new password. Do not rely on that alone:
* log in once right after installing, set a strong password (or create your own
  administrator account and then disable `orsee_install` in User management),
* check from outside: logging in as `orsee_install` / `install` must fail.
  (The workbench test "the shipped installer password ... is not active" does this.)

Give staff the least privileged admin type that works for them. The
`experimenter` type can see and edit every experiment unless you enable
"allow experiment restriction" in the general settings and remove
`experiment_restriction_override` from that type.

Sessions
--------

Session ids are stored only as SHA-256 hashes in `or_http_sessions`. Keep
`session.use_strict_mode = 1` (above): together with the session handler's
`validateId()` it makes PHP reject session ids it did not issue.
