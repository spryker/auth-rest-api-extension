<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\AuthRestApiExtension\Dependency\Plugin;

/**
 * Use this plugin to provide the identity providers that customers can sign in with through the Storefront API.
 * An identity provider adapter implements this interface together with {@link \Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface} and {@link \Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface}.
 */
interface CustomerIdentityProviderPluginInterface
{
    /**
     * Specification:
     * - Returns the identity providers that are enabled for the Storefront API in the current store.
     * - Sets `name`, `linkText` and `redirectUris` on each identity provider. `redirectUris` are the approved redirect URIs.
     * - Returns an empty array when no identity provider is enabled.
     *
     * @api
     *
     * @return array<\Generated\Shared\Transfer\IdentityProviderTransfer>
     */
    public function getIdentityProviders(): array;
}
