<?php

namespace Sunnysideup\UnderConstruction\Tasks;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use SilverStripe\Control\HTTPRequest;
use ReflectionException;
use SilverStripe\Dev\BuildTask;
use SilverStripe\SiteConfig\SiteConfig;

class GoOffline extends BuildTask
{
    protected string $title = 'Go Offline / Start Under Construction';

    protected static string $description = 'Careful - makes the site inaccessible for everyone except you.  Risky action!';

    protected static string $commandName = 'go-offline-or-under-construction';

    /**
     * @param HTTPRequest $request
     * @throws ReflectionException
     */
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        if ($this->isReady()) {
            $path = $this->getHtAccessPath();
            $currentContent = file_get_contents($path);
            $contentToAdd = $this->getHtAccessContent();
            if (!str_contains($currentContent, $contentToAdd)) {
                $currentContent = $contentToAdd . $currentContent;
            }
            file_put_contents($path, $currentContent);

            return 'Your site is now offline.';
        }
        return 'Your site is not ready to go offline.';
        return Command::SUCCESS;
    }

    protected function getHtAccessPath(): string
    {
        $siteConfig = SiteConfig::current_site_config();
        return $siteConfig->getUnderConstructionCalculatedValues()->getHtAccessPath();
    }

    protected function getHtAccessContent(): string
    {
        $siteConfig = SiteConfig::current_site_config();

        return $siteConfig->getUnderConstructionCalculatedValues()->getHtAccessContent();
    }

    protected function isReady(): bool
    {
        $siteConfig = SiteConfig::current_site_config();

        return $siteConfig->getUnderConstructionCalculatedValues()->UnderConstructionIsReady();
    }
}
