<?php
/**
 * Aimane Couissi - https://aimanecouissi.com
 * Copyright © Aimane Couissi 2026–present. All rights reserved.
 * Licensed under the MIT License. See LICENSE for details.
 */

declare(strict_types=1);

namespace AimaneCouissi\NegotiableQuoteGridExpirationDate\Model\ResourceModel\Grid;

use Magento\NegotiableQuote\Api\Data\NegotiableQuoteInterface;
use Magento\NegotiableQuote\Model\ResourceModel\Grid\Collection as MagentoCollection;

class Collection extends MagentoCollection
{
    /**
     * @inheritDoc
     */
    protected function _initSelect(): static
    {
        parent::_initSelect();
        $this->addNegotiableQuoteJoin();
        $this->addFilterToMap(
            NegotiableQuoteInterface::EXPIRATION_PERIOD,
            $this->negotiableQuoteColumn(NegotiableQuoteInterface::EXPIRATION_PERIOD)
        );
        return $this;
    }

    /**
     * @return void
     */
    private function addNegotiableQuoteJoin(): void
    {
        $this->getSelect()->joinLeft(
            ['negotiable_quote' => $this->getTable('negotiable_quote')],
            sprintf(
                '%s = main_table.entity_id',
                $this->negotiableQuoteColumn(NegotiableQuoteInterface::QUOTE_ID)
            ),
            [NegotiableQuoteInterface::EXPIRATION_PERIOD]
        );
    }

    /**
     * @param string $column
     * @return string
     */
    private function negotiableQuoteColumn(string $column): string
    {
        return 'negotiable_quote.' . $column;
    }
}
