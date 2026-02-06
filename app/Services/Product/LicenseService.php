<?php

namespace App\Services\Product;

use App\Models\Sales\LicenseKey;
use App\Models\Sales\ProductLicense;
use Illuminate\Database\Eloquent\Collection;

class LicenseService
{
    /**
     * Generate a new license key for a product
     */
    public function generateLicense(
        int $productId,
        int $productLicenseId,
        ?string $customerName = null,
        ?string $customerEmail = null,
        int $quantity = 1,
        $expiresAt = null
    ): array {
        $generatedLicenses = [];

        for ($i = 0; $i < $quantity; $i++) {
            $productLicense = ProductLicense::find($productLicenseId);
            $product = $productLicense->product;

            $licenseKey = LicenseKey::create([
                'license_key' => LicenseKey::generateLicenseKey($product->product_code),
                'product_id' => $productId,
                'product_license_id' => $productLicenseId,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'expires_at' => $expiresAt,
            ]);

            $generatedLicenses[] = $licenseKey;
        }

        return $generatedLicenses;
    }

    /**
     * Activate a license key
     */
    public function activateLicense(string $licenseKey, array $activationDetails = []): LicenseKey
    {
        $license = LicenseKey::where('license_key', $licenseKey)
            ->firstOrFail();

        $license->activate($activationDetails);

        return $license;
    }

    /**
     * Deactivate a license key
     */
    public function deactivateLicense(string $licenseKey): LicenseKey
    {
        $license = LicenseKey::where('license_key', $licenseKey)
            ->firstOrFail();

        $license->deactivate();

        return $license;
    }

    /**
     * Validate a license key
     */
    public function validateLicense(string $licenseKey): bool
    {
        $license = LicenseKey::where('license_key', $licenseKey)->first();

        if (!$license) {
            return false;
        }

        return $license->isValid();
    }

    /**
     * Get license details
     */
    public function getLicenseDetails(string $licenseKey): ?LicenseKey
    {
        return LicenseKey::where('license_key', $licenseKey)
            ->with('product', 'productLicense.licenseType')
            ->first();
    }

    /**
     * Get all active licenses for a customer
     */
    public function getCustomerLicenses(string $email): Collection
    {
        return LicenseKey::where('customer_email', $email)
            ->active()
            ->with('product', 'productLicense.licenseType')
            ->get();
    }

    /**
     * Get expiring licenses
     */
    public function getExpiringLicenses(int $daysUntilExpiry = 30): Collection
    {
        return LicenseKey::where('is_activated', true)
            ->where('expires_at', '<', now()->addDays($daysUntilExpiry))
            ->where('expires_at', '>', now())
            ->with('product', 'customer')
            ->get();
    }

    /**
     * Get expired licenses
     */
    public function getExpiredLicenses(): Collection
    {
        return LicenseKey::expired()->get();
    }

    /**
     * Renew a subscription license
     */
    public function renewLicense(string $licenseKey, $expiresAt): LicenseKey
    {
        $license = LicenseKey::where('license_key', $licenseKey)
            ->firstOrFail();

        $license->update(['expires_at' => $expiresAt]);

        return $license;
    }

    /**
     * Get license usage details
     */
    public function getLicenseUsage(string $licenseKey): array
    {
        $license = $this->getLicenseDetails($licenseKey);

        if (!$license) {
            return [];
        }

        return [
            'license_key' => $license->license_key,
            'product_name' => $license->product->name,
            'license_type' => $license->productLicense->licenseType->name,
            'customer_name' => $license->customer_name,
            'is_activated' => $license->is_activated,
            'activated_at' => $license->activated_at,
            'expires_at' => $license->expires_at,
            'seat_count' => $license->seat_count,
            'usage_allowance' => $license->usage_allowance,
            'is_valid' => $license->isValid(),
        ];
    }
}
