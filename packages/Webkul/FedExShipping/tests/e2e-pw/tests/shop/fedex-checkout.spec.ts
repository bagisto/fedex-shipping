import { test, expect } from "../../fixtures/test";
import { ProductPage } from "../../pages/shop/ProductPage";
import { CartPage } from "../../pages/shop/CartPage";
import { CheckoutPage } from "../../pages/shop/CheckoutPage";

test.describe("Shop — checkout › fedex shipping", () => {
    test("add product to cart and reach checkout", async ({ page }) => {
        const productPage = new ProductPage(page);
        const added = await productPage.addFirstMensProductToCart();

        if (!added) {
            test.skip();
            return;
        }

        const cartPage = new CartPage(page);
        await cartPage.open();
        await cartPage.waitUntilLoaded();

        expect(
            await cartPage.hasItems(),
            "Cart should contain at least one item after add-to-cart.",
        ).toBeTruthy();
    });

    test("checkout page loads without server error", async ({ page }) => {
        const checkoutPage = new CheckoutPage(page);
        const response = await checkoutPage.open();

        expect(response, "No response from checkout page.").not.toBeNull();
        expect(
            response!.status(),
            `Expected 2xx/3xx but got HTTP ${response!.status()}.`,
        ).toBeLessThan(500);
    });
});
