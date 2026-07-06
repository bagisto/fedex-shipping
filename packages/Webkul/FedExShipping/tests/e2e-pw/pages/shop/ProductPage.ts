import type { Locator, Page, Response } from "@playwright/test";
import { BasePage } from "../BasePage";

export class ProductPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async openBySlug(slug: string): Promise<Response | null> {
        return this.visit(slug);
    }

    async waitUntilLoaded(): Promise<void> {
        await this.page.waitForLoadState("domcontentloaded");
    }

    private addToCartButton(): Locator {
        return this.page.getByRole("button", { name: /add to cart/i }).first();
    }

    private categoryProductCardLinks(): Locator {
        return this.page.locator("a[aria-label]").filter({
            has: this.page.locator("img"),
        });
    }

    private visibleSelects(): Locator {
        return this.page.locator("select");
    }

    private cartApiResponse(
        response: import("@playwright/test").Response,
    ): boolean {
        return (
            response.url().includes("/api/checkout/cart") &&
            response.request().method() === "POST"
        );
    }

    async navigateToCategory(categorySlug: string): Promise<void> {
        await this.visit(categorySlug);
        await this.page.waitForLoadState("domcontentloaded");
    }

    async clickFirstProductCard(): Promise<boolean> {
        const card = this.categoryProductCardLinks().first();
        try {
            await card.waitFor({ state: "visible", timeout: 15_000 });
        } catch {
            return false;
        }
        await card.click();
        await this.page.waitForLoadState("domcontentloaded");
        return true;
    }

    async selectAllConfigurableAttributes(): Promise<void> {
        const selects = this.visibleSelects();
        const count = await selects.count();
        for (let i = 0; i < count; i++) {
            const sel = selects.nth(i);
            if (!(await sel.isVisible())) continue;
            const opts = sel.locator("option");
            const optCount = await opts.count();
            if (optCount > 1) {
                const firstValue = await opts.nth(1).getAttribute("value");
                if (firstValue) {
                    await sel.selectOption(firstValue);
                    await sel.dispatchEvent("change");
                    await this.page.waitForTimeout(1_500);
                }
            }
        }
    }

    async addToCartAndWaitForApi(): Promise<boolean> {
        try {
            await this.addToCartButton().waitFor({
                state: "visible",
                timeout: 10_000,
            });
        } catch {
            return false;
        }
        try {
            await Promise.all([
                this.page.waitForResponse(this.cartApiResponse, {
                    timeout: 15_000,
                }),
                this.addToCartButton().click(),
            ]);
        } catch {
            return false;
        }
        return true;
    }

    async addFirstMensProductToCart(): Promise<boolean> {
        await this.navigateToCategory("mens");
        if (!(await this.clickFirstProductCard())) return false;
        await this.selectAllConfigurableAttributes();
        return this.addToCartAndWaitForApi();
    }
}
