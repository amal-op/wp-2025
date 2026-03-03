<?php
/*
 *  Copyright (c) 2025 Borlabs GmbH. All rights reserved.
 *  This file may not be redistributed in whole or significant part.
 *  Content of this file is protected by international copyright laws.
 *
 *  ----------------- Borlabs Cookie IS NOT FREE SOFTWARE -----------------
 *
 *  @copyright Borlabs GmbH, https://borlabs.io
 */

declare(strict_types=1);

namespace Borlabs\Cookie\ScheduleEvent;

use Borlabs\Cookie\Adapter\WpFunction;
use Borlabs\Cookie\Exception\GenericException;
use Borlabs\Cookie\System\CloudScan\CloudScanService;
use Exception;

final class ScannerPageSelectionKeywordDatabaseUpdateEvent implements ScheduleEventInterface
{
    public const EVENT_NAME = 'ScannerPageSelectionKeywordDatabaseUpdate';

    private CloudScanService $cloudScanService;

    private WpFunction $wpFunction;

    public function __construct(
        CloudScanService $cloudScanService,
        WpFunction $wpFunction
    ) {
        $this->cloudScanService = $cloudScanService;
        $this->wpFunction = $wpFunction;
    }

    public function deregister(): void
    {
        $this->wpFunction->wpClearScheduledHook(ScheduleEventManager::EVENT_PREFIX . self::EVENT_NAME);
    }

    public function register(): void
    {
        $this->wpFunction->addAction(ScheduleEventManager::EVENT_PREFIX . self::EVENT_NAME, [$this, 'run']);

        if (!$this->wpFunction->wpNextScheduled(ScheduleEventManager::EVENT_PREFIX . self::EVENT_NAME)) {
            $this->wpFunction->wpScheduleEvent(
                time(),
                'daily',
                ScheduleEventManager::EVENT_PREFIX . self::EVENT_NAME,
            );
        }
    }

    /**
     * @throws Exception
     */
    public function run(): void
    {
        try {
            $this->cloudScanService->downloadKeywordDatabase();
        } catch (GenericException $e) {
            // Log error
        }
    }
}
