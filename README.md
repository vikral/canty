# canty

## Install locally with XAMPP

1. Install XAMPP with a PHP version compatible with the bundled WordPress core and the theme and plugins you plan to use. Start Apache and MySQL.
2. From your XAMPP `htdocs` folder, clone this repository:

   ```sh
   git clone https://github.com/vikral/canty.git canty
   ```

3. Open [phpMyAdmin](http://localhost/phpmyadmin/) and create an empty local database, for example `canty_local`.
4. Open [http://localhost/canty/wp-admin/install.php](http://localhost/canty/wp-admin/install.php). Follow the setup prompts and use your local database name, username, password, and host (usually `localhost`). If WordPress cannot write its configuration, copy `wp-config-sample.php` to `wp-config.php`, enter your local settings, and reload the installer.
5. Sign in at [http://localhost/canty/wp-admin/](http://localhost/canty/wp-admin/). Activate the theme under **Appearance → Themes**, and install or activate its required plugins. Obtain any omitted or licensed dependencies from their official sources.

## Restore existing site content

The steps above create a fresh WordPress database. To reproduce the original site, obtain an authorized database export and a copy of its media. Import the export into an empty local database instead of running the fresh installer, configure `wp-config.php` for that database (including its table prefix), and restore the media under `wp-content/uploads`. Use a WordPress-aware search-and-replace tool to update the old site URL to `http://localhost/canty`, then resave **Settings → Permalinks**.

Keep local credentials, database exports, and media backups out of Git.
