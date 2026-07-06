import { test, expect } from "../../../../fixtures/test";
import { ShipmentsPage } from "../../../../pages/admin/sales/ShipmentsPage";

test.describe("Admin — sales › shipments", () => {
    test("shipments listing page loads", async ({ page }) => {
        const shipmentsPage = new ShipmentsPage(page);

        const response = await shipmentsPage.open();
        expect(
            response,
            "No response from shipments listing page.",
        ).not.toBeNull();
        expect(
            response!.ok(),
            `Expected 2xx but got HTTP ${response!.status()}.`,
        ).toBeTruthy();

        await shipmentsPage.waitUntilLoaded();
        expect(page.url()).toMatch(/\/admin\/sales\/shipments\/?$/);
    });
});
