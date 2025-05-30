<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Install;

class Database
{
    /**
     * @return array
     */
    public static function installQueries(): array
    {
        $queries = [];

        $queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "custom_product_gcfproductprofile` (
    `id` INT(11) AUTO_INCREMENT NOT NULL,
    `id_product` INT(11) NOT NULL,
    `id_shop` INT(11) NOT NULL,
    `fruite` INT(11) NULL,
    `frais` INT(11) NULL,
    `leger` INT(11) NULL,
    `sec` INT(11) NULL,
    `date_add` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `date_upd` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `id_product` (`id_product`),
    KEY `id_shop` (`id_shop`)
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$queries[] = "CREATE TABLE IF NOT EXISTS `" . _DB_PREFIX_ . "custom_product_gcfproductprofile_lang` (
    `id_custom_product` INT(11) NOT NULL,
    `id_lang` INT(11) NOT NULL,
    `title` VARCHAR(255) NULL,
    `description` TEXT NULL,
    PRIMARY KEY (`id_custom_product`, `id_lang`)
) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";



        return $queries;
    }

    /**
     * @return array
     */
    public static function uninstallQueries(): array
    {
        $queries = [];

        $queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "custom_product_gcfproductprofile_lang`";
$queries[] = "DROP TABLE IF EXISTS `" . _DB_PREFIX_ . "custom_product_gcfproductprofile`";

        return $queries;
    }

}