import { test, expect } from "../../../../fixtures/test";
import {
    FedExConfigPage,
    type FedExConfigDraft,
} from "../../../../pages/admin/configuration/FedExConfigPage";
import { runtimeState } from "../../../../utils/runtimeState";
import defaults from "../../../../data/configuration/fedex/defaults.json";

const draft: FedExConfigDraft = {
    status: defaults.status,
    sandboxMode: defaults.sandboxMode,
    packagingType: defaults.packagingType,
    weightUnit: defaults.weightUnit,
    lengthClass: defaults.lengthClass,
    pickupPackageLocation: defaults.pickupPackageLocation,
    pickupBuildingType: defaults.pickupBuildingType,
};

test.describe("Admin — configuration › carriers › fedex", () => {
    test("fedex config page loads and section is visible", async ({ page }) => {
        const configPage = new FedExConfigPage(page);

        const response = await configPage.open();
        expect(
            response,
            "No response from carriers configuration page.",
        ).not.toBeNull();
        expect(
            response!.ok(),
            `Expected 2xx but got HTTP ${response!.status()}.`,
        ).toBeTruthy();

        await configPage.waitUntilLoaded();
        expect(page.url()).toMatch(
            /\/admin\/configuration\/sales\/carriers\/?$/,
        );
        expect(await configPage.isFedexSectionVisible()).toBeTruthy();
        expect(await configPage.isFormVisible()).toBeTruthy();
    });

    test("save fedex configuration with defaults", async ({ page }) => {
        const configPage = new FedExConfigPage(page);

        await configPage.saveConfiguration(draft);

        const state = runtimeState.load();
        state.configSaved = true;
        runtimeState.save(state);

        expect(page.url()).toMatch(
            /\/admin\/configuration\/sales\/carriers\/?$/,
        );
    });
});
