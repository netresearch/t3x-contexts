<?php

/*
 * Copyright (c) 2025-2026 Lufox Digital GmbH
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

/**
 * This file is part of the package netresearch/contexts.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Netresearch\Contexts\ExpressionLanguage;

use Netresearch\Contexts\ExpressionLanguage\FunctionsProvider\ContextFunctionsProvider;
use TYPO3\CMS\Core\ExpressionLanguage\AbstractProvider;

/**
 * Class ContextConditionProvider.
 *
 * @author  Rico Sonntag <rico.sonntag@lufox.de>
 * @license AGPL-3.0-or-later
 *
 * @see    https://www.lufox.de/
 */
class ContextConditionProvider extends AbstractProvider
{
    /**
     * ContextConditionProvider constructor.
     */
    public function __construct()
    {
        $this->expressionLanguageProviders[] = ContextFunctionsProvider::class;
    }
}
