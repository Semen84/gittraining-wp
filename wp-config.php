<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'git_training_db' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'root' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', '' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'do@m.?LrH>FD`)0n%&A)`@6*HSF%3v~(eicw-fKOzNs;lt$8et|izr4rZ7Dr;lNB' );
define( 'SECURE_AUTH_KEY',  '?+nXFHf3$obxnwrC$,JqRx+b,90@9l*;|}yl([RU_O]*>UQrnlV&K`!8wr:=aV.<' );
define( 'LOGGED_IN_KEY',    '[t2a}lHne>EJP*7)$4m_j3Dvz;q8)y)kkH}htN5%X*Ka;?nw6q,z:pO[*z0F9ov~' );
define( 'NONCE_KEY',        'zst,KYC.C_h;%XU!GAs^O{GmKn$4Z>Mpa#SyMws{sflt!Q%1|I`ARCIgQE{&Eh l' );
define( 'AUTH_SALT',        'a5t68Y/rb8)&aG~__vqz-inuodS5+Ax,yzOcE`kwi-jXLTODg>3m%0^|gaw8tDYn' );
define( 'SECURE_AUTH_SALT', 'EB[C|gPJ^Ct-uzbz{RUX;t{~TI3RQk_Sk9ieYmnBC[4K;3;sKDT_b.0Wc+{M3z[,' );
define( 'LOGGED_IN_SALT',   'DLJH]sBD^j<<)m!h,nyH-+E2F4CR]pBw&!MUh&51nE1cmxR<q/8>*^s)_&1<_V:G' );
define( 'NONCE_SALT',       '[<59.Vts6:POx8pFRBQUSe_f2A4dD@GGk;.Xsh4^]|oy!Sg Rfv@UMi`[,n o_.t' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 *
 * В процессе установки указанный префикс добавляется к именам таблиц базы данных.
 * Если изменить это значение после установки WordPress, то сайт снова перейдёт
 * в режим установки.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
