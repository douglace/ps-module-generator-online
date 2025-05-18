<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Install;

class Database
{
    /**
     * @return array
     */
    public static function installQueries(): array
    {
        $queries = [];

        $queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "press` (
    `id_press` INT(11) AUTO_INCREMENT NOT NULL,
    `active` TINYINT(1) NOT NULL,
    `rating` INT(11) NOT NULL,
    `position` INT(11) NOT NULL,
    `date_add` DATETIME NOT NULL,
    `date_upd` DATETIME NOT NULL,
    PRIMARY KEY (`id_press`)
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "press_lang` (
    `id_lang` INT(11) NOT NULL,
    `id_press` INT(11) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    PRIMARY KEY (`id_press`, `id_lang`)
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "product_press` (
    `id_product` INT(11) NOT NULL,
    `id_press` INT(11) NOT NULL
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";



        return $queries;
    }

    /**
     * @return array
     */
    public static function uninstallQueries(): array
    {
        $queries = [];

        $queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "press_lang`";
$queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "press`";
$queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "product_press`";

        return $queries;
    }

}