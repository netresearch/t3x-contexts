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

namespace Netresearch\Contexts\Context\Type\Combination;

use Exception;

/**
 * Exception for parsing and evaluation errors.
 *
 * @author  Christian Opitz <christian.opitz@lufox.de>
 * @author  Rico Sonntag <rico.sonntag@lufox.de>
 * @license AGPL-3.0-or-later
 *
 * @see    https://www.lufox.de/
 */
class LogicalExpressionEvaluatorException extends Exception {}
