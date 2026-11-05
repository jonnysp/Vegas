<?php
namespace Jonnysp\Vegas\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;

use Jonnysp\Vegas\JonnyspVegas;

class Plugin implements BundlePluginInterface
{
    /**
     * {@inheritdoc}
    */
    public function getBundles(ParserInterface $parser)
    {
        return [
            BundleConfig::create(JonnyspVegas::class)
                ->setLoadAfter([ContaoCoreBundle::class])
                ->setReplace(['vegas']),
        ];
    }
}
