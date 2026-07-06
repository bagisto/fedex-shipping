import type { Locator, Page, Response } from "@playwright/test";
import { BasePage } from "../../BasePage";

export type FedExConfigDraft = {
    status: boolean;
    sandboxMode: string;
    packagingType: string;
    weightUnit: string;
    lengthClass: string;
    pickupPackageLocation: string;
    pickupBuildingType: string;
};

export class FedExConfigPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<Response | null> {
        return this.visit("admin/configuration/sales/carriers");
    }

    async waitUntilLoaded(): Promise<void> {
        await this.page.waitForURL("**/admin/configuration/sales/carriers");
    }

    private fedexSection(): Locator {
        return this.page.getByText("FedEx Shipping").first();
    }

    private formContainer(): Locator {
        return this.page.locator('[enctype="multipart/form-data"]');
    }

    private sandboxModeSelect(): Locator {
        return this.page.locator(
            'select[name="sales\\[carriers\\]\\[fedex\\]\\[sandbox_mode\\]"]',
        );
    }

    private packagingTypeSelect(): Locator {
        return this.page.locator(
            'select[name="sales\\[carriers\\]\\[fedex\\]\\[packaging_type\\]"]',
        );
    }

    private weightUnitSelect(): Locator {
        return this.page.locator(
            'select[name="sales\\[carriers\\]\\[fedex\\]\\[weight_unit\\]"]',
        );
    }

    private lengthClassSelect(): Locator {
        return this.page.locator(
            'select[name="sales\\[carriers\\]\\[fedex\\]\\[length_class\\]"]',
        );
    }

    private pickupPackageLocationSelect(): Locator {
        return this.page.locator(
            'select[name="sales\\[carriers\\]\\[fedex\\]\\[pickup_package_location\\]"]',
        );
    }

    private pickupBuildingTypeSelect(): Locator {
        return this.page.locator(
            'select[name="sales\\[carriers\\]\\[fedex\\]\\[pickup_building_type\\]"]',
        );
    }

    private saveButton(): Locator {
        return this.page.locator(
            'button.primary-button:has-text("Save Configuration")',
        );
    }

    private successFlash(): Locator {
        return this.page.getByText("Configuration saved successfully").first();
    }

    async isFedexSectionVisible(): Promise<boolean> {
        return this.fedexSection().isVisible();
    }

    async isFormVisible(): Promise<boolean> {
        return this.formContainer().isVisible();
    }

    async isSandboxModeSelectVisible(): Promise<boolean> {
        return this.sandboxModeSelect().isVisible();
    }

    async isPackagingTypeSelectVisible(): Promise<boolean> {
        return this.packagingTypeSelect().isVisible();
    }

    async isWeightUnitSelectVisible(): Promise<boolean> {
        return this.weightUnitSelect().isVisible();
    }

    async saveConfiguration(draft: FedExConfigDraft): Promise<void> {
        await this.open();
        await this.waitUntilLoaded();

        await this.sandboxModeSelect().selectOption(draft.sandboxMode);
        await this.packagingTypeSelect().selectOption(draft.packagingType);
        await this.weightUnitSelect().selectOption(draft.weightUnit);
        await this.lengthClassSelect().selectOption(draft.lengthClass);
        await this.pickupPackageLocationSelect().selectOption(
            draft.pickupPackageLocation,
        );
        await this.pickupBuildingTypeSelect().selectOption(
            draft.pickupBuildingType,
        );

        await Promise.all([
            this.page.waitForLoadState("networkidle"),
            this.saveButton().click(),
        ]);

        await this.successFlash().waitFor({
            state: "visible",
            timeout: 30_000,
        });
    }
}
