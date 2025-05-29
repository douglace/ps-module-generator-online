<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Install;

class Database
{
    /**
     * @return array
     */
    public static function installQueries(): array
    {
        $queries = [];

        $queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "gcblog_category` (
    `id_gcblog_category` INT(11) AUTO_INCREMENT NOT NULL,
    `active` TINYINT(1) NOT NULL,
    `position` INT(11) NOT NULL,
    `date_add` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `date_upd` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_gcblog_category`)
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "gcblog_category_lang` (
    `id_lang` INT(11) NOT NULL,
    `id_gcblog_category` INT(11) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    PRIMARY KEY (`id_gcblog_category`, `id_lang`)
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "gcblog_article` (
    `id_gcblog_article` INT(11) AUTO_INCREMENT NOT NULL,
    `active` TINYINT(1) NOT NULL,
    `date_add` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `date_upd` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_gcblog_article`)
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "gcblog_article_lang` (
    `id_lang` INT(11) NOT NULL,
    `id_gcblog_article` INT(11) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `description_short` TEXT NOT NULL,
    PRIMARY KEY (`id_gcblog_article`, `id_lang`)
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";



        return $queries;
    }

    /**
     * @return array
     */
    public static function uninstallQueries(): array
    {
        $queries = [];

        $queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "gcblog_category_lang`";
$queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "gcblog_category`";
$queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "gcblog_article_lang`";
$queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "gcblog_article`";

        return $queries;
    }

}