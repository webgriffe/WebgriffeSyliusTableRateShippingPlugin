<?php

declare(strict_types=1);

namespace Webgriffe\SyliusTableRateShippingPlugin\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Sylius\Bundle\CoreBundle\Doctrine\Migrations\AbstractPostgreSQLMigration;

/**
 * @psalm-api
 */
final class Version20250923083845 extends AbstractPostgreSQLMigration
{
    #[\Override]
    public function up(Schema $schema): void
    {
        if ($schema->hasTable('webgriffe_sylius_shipping_table_rate')) {
            return;
        }
        $this->addSql('CREATE SEQUENCE webgriffe_sylius_shipping_table_rate_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE webgriffe_sylius_shipping_table_rate (id INT NOT NULL, currency_id INT NOT NULL, code VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, weightLimitToRate JSON NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1D5F4E4177153098 ON webgriffe_sylius_shipping_table_rate (code)');
        $this->addSql('CREATE INDEX IDX_1D5F4E4138248176 ON webgriffe_sylius_shipping_table_rate (currency_id)');
        $this->addSql('ALTER TABLE webgriffe_sylius_shipping_table_rate ADD CONSTRAINT FK_1D5F4E4138248176 FOREIGN KEY (currency_id) REFERENCES sylius_currency (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    #[\Override]
    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE webgriffe_sylius_shipping_table_rate DROP CONSTRAINT FK_1D5F4E4138248176');
        $this->addSql('DROP SEQUENCE webgriffe_sylius_shipping_table_rate_id_seq CASCADE');
        $this->addSql('DROP TABLE webgriffe_sylius_shipping_table_rate');
    }
}
