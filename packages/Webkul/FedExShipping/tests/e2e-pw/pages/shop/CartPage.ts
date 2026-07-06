import type { Locator, Page, Response } from "@playwright/test";
import { BasePage } from "../BasePage";

export class CartPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<Response | null> {
        return this.visit("checkout/cart");
    }

    async waitUntilLoaded(): Promise<void> {
        await this.page.waitForLoadState("domcontentloaded");
    }

    private proceedToCheckoutButton(): Locator {
        return this.page
            .getByRole("link", { name: /proceed to checkout/i })
            .first();
    }

    private emptyCartMessage(): Locator {
        return this.page
            .getByText(/you don.*t have a product in your cart/i)
            .first();
    }

    async isCartEmpty(): Promise<boolean> {
        return this.emptyCartMessage().isVisible();
    }

    async hasItems(): Promise<boolean> {
        const isEmpty = await this.emptyCartMessage()
            .isVisible({ timeout: 5_000 })
            .catch(() => false);
        return !isEmpty;
    }

    async proceedToCheckout(): Promise<void> {
        await this.proceedToCheckoutButton().click();
        await this.page.waitForLoadState("domcontentloaded");
    }
}
