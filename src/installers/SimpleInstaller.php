<?php

namespace TotaraInstaller\installers;

use Composer\Installer\LibraryInstaller;
use Composer\Package\PackageInterface;

/**
 * Installer that installs one package in one location,
 * based on the plugin-type.
 *
 * type = totara-key (where key = a listed type below)
 */
class SimpleInstaller extends LibraryInstaller {
    use DropInLocations;

    /**
     * Calculate the path to install this plugin in.
     *
     * @param PackageInterface $package
     * @return string
     * @throws \InvalidArgumentException When the package type is not a supported Totara plugin type.
     */
    public function getInstallPath(PackageInterface $package) {
        $location = self::getLocationFromPackageType($package->getType());
        if ($location === null) {
            throw new \InvalidArgumentException(
                'Unsupported package type: ' . $package->getType()
            );
        }

        $name = basename($package->getName());

        // Let the plugin choose a new name instead if it likes
        if (!empty($package->getExtra()['installer-name'])) {
            $name = $package->getExtra()['installer-name'];
        }

        return str_replace('{$name}', $name, $location);
    }

    /**
     * Confirm we support that specific Totara plugin.
     *
     * @param string $packageType
     * @return bool
     */
    public function supports(string $packageType) {
        if (self::getLocationFromPackageType($packageType) !== null) {
            $this->io->debug('Totara plugin matched - ' . $packageType);
            return true;
        }

        return false;
    }
}