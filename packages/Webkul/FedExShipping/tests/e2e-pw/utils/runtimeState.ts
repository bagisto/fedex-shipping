import fs from "fs";
import path from "path";
import { E2E_ROOT_PATH } from "./paths";

export type RuntimeState = {
    fedexEnabled?: boolean;
    configSaved?: boolean;
};

const RUNTIME_STATE_PATH = path.join(E2E_ROOT_PATH, "runtimeState.json");

export const runtimeState = {
    load(): RuntimeState {
        if (!fs.existsSync(RUNTIME_STATE_PATH)) {
            return {};
        }

        try {
            return JSON.parse(fs.readFileSync(RUNTIME_STATE_PATH, "utf-8"));
        } catch {
            return {};
        }
    },

    save(state: RuntimeState): void {
        fs.writeFileSync(
            RUNTIME_STATE_PATH,
            JSON.stringify(state, null, 4),
            "utf-8",
        );
    },

    clear(): void {
        if (fs.existsSync(RUNTIME_STATE_PATH)) {
            fs.unlinkSync(RUNTIME_STATE_PATH);
        }
    },
};
