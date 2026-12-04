<?php

/*
 * SPDX-License-Identifier: GPL-2.0-or-later
 * SPDX-FileCopyrightText: Lufox Digital GmbH
 */

declare(strict_types=1);

// Shared org PHP-CS-Fixer config (netresearch/typo3-ci-workflows
// config/php-cs-fixer/config.php): rule set, header and finder.
$createConfig = require __DIR__ . '/.Build/vendor/netresearch/typo3-ci-workflows/config/php-cs-fixer/config.php';

return $createConfig(
    <<<'EOF'
        SPDX-License-Identifier: GPL-2.0-or-later
        SPDX-FileCopyrightText: Lufox Digital GmbH
        EOF,
    __DIR__,
    [],
    [],
);
