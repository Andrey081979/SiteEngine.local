<?php 

abstract class Config {

    const SITENAME = "MyRusakov.ru";
    const SECRET = "DGLJDG5";
    // const ADDRESS = "http://SiteEngine.local";       ???
    const ADDRESS = "http://lesson.local";          //  ???
    const ADM_NAME = "Михаил Русаков";
    const ADM_EMAIL = "admin@myrusakov.ru";

    const DB_HOST = "localhost";
    const DB_USER = "root";
    const DB_PASSWORD = "";
    const DB_NAME = "SiteEngine";
    const DB_PREFIX = "xyz_";
    const DB_SYM_QUERY = "?";

    const DIR_IMG = "/images/";
    const DIR_IMG_ARTICLES = "/images/articles/";
    const DIR_IMG_AVATAR = "/images/avatars/";
    const DIR_TMPL = "/webserver/domains/SiteEngine.local/tmpl/";
    const DIR_EMAILS = "/webserver/domains/SiteEngine.local/tmpl/emails";

    const FILE_MESSAGES = "/webserver/domains/SiteEngine.local/text/messages.ini";

    const FORMAT_DATE = "%d.%m.%Y %H:%M:%S";

    const COUNT_ARTICLES_ON_PAGE = 3;
    const COUNT_SHOW_PAGES = 10;

    const MIN_SEARCH_LEN = 3;
    const LEN_SEARCH_RES = 255;

    const DEFAULT_AVATAR = "default.png";
    const MAX_SIZE_AVATAR = 51200;

}

?>

