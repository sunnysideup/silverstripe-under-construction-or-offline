<?php

namespace Sunnysideup\UnderConstruction\Tasks;

use SilverStripe\Control\HTTPRequest;
use ReflectionException;

class GoOnline extends GoOffline
{
    protected $title = 'Go Online / End Under Construction Period';

    private static $segment = 'go-online-or-finish-construction';

    /**
     * @param HTTPRequest $request
     * @throws ReflectionException
     */
    public function run($request)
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
    }
}
