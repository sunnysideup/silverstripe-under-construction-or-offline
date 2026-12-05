<?php

namespace Sunnysideup\UnderConstruction\Tasks;

use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use SilverStripe\Control\HTTPRequest;
use ReflectionException;

class GoOnline extends GoOffline
{
    protected string $title = 'Go Online / End Under Construction Period';

    protected static string $commandName = 'go-online-or-finish-construction';

    /**
     * @param HTTPRequest $request
     * @throws ReflectionException
     */
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $path = $this->getHtAccessPath();
        $currentContent = file_get_contents($path);
        $contentToRemove = $this->getHtAccessContent();
        if (str_contains($currentContent, $contentToRemove)) {
            $currentContent = str_replace($contentToRemove, '', $currentContent);
            $currentContent = str_replace($contentToRemove, '', $currentContent);
            $currentContent = str_replace($contentToRemove, '', $currentContent);
        }
        file_put_contents($path, $currentContent);
        return 'Your site is now offline.';
        return Command::SUCCESS;
    }
}
