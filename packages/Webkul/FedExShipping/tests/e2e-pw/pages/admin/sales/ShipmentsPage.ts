import type { Locator, Page, Response } from "@playwright/test";
import { BasePage } from "../../BasePage";

export class ShipmentsPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<Response | null> {
        return this.visit("admin/sales/shipments");
    }

    async waitUntilLoaded(): Promise<void> {
        await this.page.waitForURL("**/admin/sales/shipments");
    }

    private pageHeading(): Locator {
        return this.page.getByText("Shipments").first();
    }

    async isHeadingVisible(): Promise<boolean> {
        return this.pageHeading().isVisible();
    }
}
