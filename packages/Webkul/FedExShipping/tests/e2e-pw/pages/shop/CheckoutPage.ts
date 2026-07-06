import type { Locator, Page, Response } from "@playwright/test";
import { BasePage } from "../BasePage";

export type CheckoutAddress = {
    firstName: string;
    lastName: string;
    email: string;
    street: string;
    country: string;
    state: string;
    city: string;
    postcode: string;
    phone: string;
};

export class CheckoutPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<Response | null> {
        return this.visit("checkout/onepage");
    }

    async waitUntilLoaded(): Promise<void> {
        await this.page.waitForLoadState("domcontentloaded");
    }

    private firstNameInput(): Locator {
        return this.page.locator('input[name="billing.first_name"]').first();
    }

    private lastNameInput(): Locator {
        return this.page.locator('input[name="billing.last_name"]').first();
    }

    private emailInput(): Locator {
        return this.page.locator('input[name="billing.email"]').first();
    }

    private streetInput(): Locator {
        return this.page.locator('input[name="billing.address.[0]"]').first();
    }

    private countrySelect(): Locator {
        return this.page.locator('select[name="billing.country"]').first();
    }

    private stateSelect(): Locator {
        return this.page.locator('select[name="billing.state"]').first();
    }

    private cityInput(): Locator {
        return this.page.locator('input[name="billing.city"]').first();
    }

    private postcodeInput(): Locator {
        return this.page.locator('input[name="billing.postcode"]').first();
    }

    private phoneInput(): Locator {
        return this.page.locator('input[name="billing.phone"]').first();
    }

    private proceedButton(): Locator {
        return this.page.getByRole("button", { name: "Proceed" }).first();
    }

    private shippingMethodsSection(): Locator {
        return this.page.getByText("Shipping Method").first();
    }

    async isAddressFormVisible(): Promise<boolean> {
        try {
            await this.firstNameInput().waitFor({
                state: "visible",
                timeout: 10_000,
            });
            return true;
        } catch {
            return false;
        }
    }

    async fillAddress(address: CheckoutAddress): Promise<void> {
        await this.firstNameInput().fill(address.firstName);
        await this.lastNameInput().fill(address.lastName);
        await this.emailInput().fill(address.email);
        await this.streetInput().fill(address.street);
        await this.countrySelect().selectOption(address.country);
        await this.page.waitForTimeout(1000);
        await this.stateSelect().selectOption(address.state);
        await this.cityInput().fill(address.city);
        await this.postcodeInput().fill(address.postcode);
        await this.phoneInput().fill(address.phone);
    }

    async proceedToShipping(): Promise<void> {
        await this.proceedButton().click();
        await this.page.waitForLoadState("domcontentloaded");
    }

    async isShippingMethodsSectionVisible(): Promise<boolean> {
        try {
            await this.shippingMethodsSection().waitFor({
                state: "visible",
                timeout: 15_000,
            });
            return true;
        } catch {
            return false;
        }
    }

    fedexShippingOption(): Locator {
        return this.page.getByText("FedEx").first();
    }

    async isFedexShippingVisible(): Promise<boolean> {
        try {
            await this.fedexShippingOption().waitFor({
                state: "visible",
                timeout: 10_000,
            });
            return true;
        } catch {
            return false;
        }
    }
}
