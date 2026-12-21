<?php

declare(strict_types=1);

namespace Gingerminds\CmsBundle\Tests\Application;

use ApiPlatform\Symfony\Bundle\ApiPlatformBundle;
use DAMA\DoctrineTestBundle\DAMADoctrineTestBundle;
use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Gingerminds\CmsBundle\GingermindsCmsBundle;
use Gingerminds\CoreBundle\GingermindsCoreBundle;
use Gingerminds\MediaManagerBundle\GingermindsMediaManagerBundle;
use Gingerminds\MultisiteBundle\GingermindsMultisiteBundle;
use League\FlysystemBundle\FlysystemBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\SecurityBundle\SecurityBundle;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\Component\KeyManagement\KeyManagementBundle;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Symfony\UX\Autocomplete\AutocompleteBundle;
use Symfony\UX\StimulusBundle\StimulusBundle;
use Symfony\UX\Turbo\TurboBundle;
use Symfonycasts\SassBundle\SymfonycastsSassBundle;
use Twig\Extra\TwigExtraBundle\TwigExtraBundle;

final class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->import(__DIR__ . '/config/packages.yaml');
        $container->import(__DIR__ . '/config/services.yaml');
        $container->import(__DIR__ . '/config/project.yaml');

        if ('bundle_site' === $this->environment) {
            $container->import(__DIR__ . '/config/bundle_site.yaml');
        }

        if ('test_no_fallback' === $this->environment) {
            $container->import(__DIR__ . '/config/no_fallback.yaml');
        }

        if ('test_override' === $this->environment) {
            $container->import(__DIR__ . '/config/override.yaml');
        }

        if ('test_memory_search' === $this->environment) {
            $container->import(__DIR__ . '/config/memory_search.yaml');
        }
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import(__DIR__ . '/config/routes.yaml');
    }

    /**
     * KeyManagementBundle (required by the multisite bundle) is a DependencyInjection bundle
     * (Symfony 8.2), adapted by the kernel.
     *
     * @return iterable<BundleInterface|\Symfony\Component\DependencyInjection\Kernel\BundleInterface>
     */
    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new SecurityBundle();
        yield new TwigBundle();
        yield new TwigExtraBundle();
        yield new DoctrineBundle();
        yield new KeyManagementBundle();
        yield new ApiPlatformBundle();
        yield new StimulusBundle();
        yield new TurboBundle();
        yield new AutocompleteBundle();
        yield new SymfonycastsSassBundle();
        yield new FlysystemBundle();
        yield new GingermindsCoreBundle();
        yield new GingermindsMediaManagerBundle();
        yield new GingermindsMultisiteBundle();
        yield new GingermindsCmsBundle();

        if (str_starts_with($this->environment, 'test')) {
            yield new DAMADoctrineTestBundle();
        }
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return $this->getVarDir() . '/cache/' . $this->environment;
    }

    public function getLogDir(): string
    {
        return $this->getVarDir() . '/log';
    }

    // PHPUnit uses its own directory so it never wipes a manually started test app.
    private function getVarDir(): string
    {
        $dir = $_SERVER['GINGERMINDS_VAR_DIR'] ?? $_ENV['GINGERMINDS_VAR_DIR'] ?? null;

        return \is_string($dir) && '' !== $dir ? $dir : sys_get_temp_dir() . '/gingerminds-cms-bundle';
    }
}
