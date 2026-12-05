<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object describes the type of a query from a widget. Currently, it can be one of
 * - WidgetQueryTypeData
 * - WidgetQueryTypeSignData
 * - WidgetQueryTypeSentTransaction
 * 
 * @see https://core.telegram.org/bots/api#widgetquerytype
 */
interface WidgetQueryType {}
