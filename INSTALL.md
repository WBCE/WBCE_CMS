# WBCE Installation Instructions

 1. Preparing your webspace
    - Login to your webspace account and create a database (or figure out the login credentials, e.g. server (usually localhost), database name, database user and database password)

 2. Download WBCE
    - Download WBCE from our website or GitHub
    - Unzip the package to your local machine

 3. Uploading
    - Upload all files inside subfolder `wbce` into the root folder of your webspace using your FTP tool of choice
    - We recommend uploading the files this way [Unzipper](https://addons.wbce.org/pages/addons.php?do=item&item=141)

 5. Installation
    - Point your web browser to the domain (URL) where WBCE will be installed (for example yourdomain.com)
    - The installation wizard starts automatically, checks the system requirements and will ask for database and login credentials and some more information
    - Follow the instructions of the installation wizard

 6. Wrap up
    - Check if the root folder of your webspace contains an `/install` folder and/or a `upgrade-script.php` file
    - Delete if necessary the folder and the file from your webspace using your FTP tool of choice (usually these files are deleted when loggin in the first time)
    - By default, the login to the WBCE backend can be found at yourdomain.com/admin
    - Have fun

## nginx and other servers without .htaccess support

Apache reads `media/.htaccess`; nginx does not. SVG uploads are allowed, but
an SVG opened directly in the browser can run script with the rights of the
logged-in user. On nginx add this to the server block so such files are served
inert (images embedded with `<img>` keep working):

```nginx
location ^~ /media/ {
    add_header X-Content-Type-Options "nosniff" always;
    location ~* \.(svg|svgz|xml|xsl|xslt|html?|xhtml|xht|shtml)$ {
        add_header X-Content-Type-Options "nosniff" always;
        add_header Content-Security-Policy "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'; font-src 'self' data:; sandbox" always;
    }
}
```

The path in the first line is the URL path of the media folder: if WBCE is
installed in a subdirectory (`/cms/`) or the media folder was renamed, adjust
it (`/cms/media/`). Reload nginx afterwards (`nginx -t && nginx -s reload`).

Check the result with an uploaded SVG (or the probe file WBCE creates itself):

```bash
curl -I https://example.org/media/wbce_access_check.xml
```

The response must contain `X-Content-Type-Options: nosniff` and a
`Content-Security-Policy` with `sandbox`. The backend start page runs the same
check and warns administrators when the headers do not arrive.

The same applies to `var/`
