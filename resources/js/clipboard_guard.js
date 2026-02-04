import { toast } from "./_/util";

const initializeClipboardGuard = () => {
    const body = document.body;
    if (!body || body.dataset.disableCopy !== "1") {
        return;
    }

    const showNotice = (() => {
        let lastShownAt = 0;
        return () => {
            const now = Date.now();
            if (now - lastShownAt < 1500) {
                return;
            }
            lastShownAt = now;
            toast("コピー・切り取りは禁止されています");
        };
    })();

    const shouldBlock = (event) => {
        const key = event.key?.toLowerCase();
        return (event.ctrlKey || event.metaKey) && (key === "c" || key === "x");
    };

    document.addEventListener(
        "keydown",
        (event) => {
            if (shouldBlock(event)) {
                event.preventDefault();
                event.stopPropagation();
                showNotice();
            }
        },
        { capture: true }
    );

    ["copy", "cut"].forEach((type) => {
        document.addEventListener(
            type,
            (event) => {
                event.preventDefault();
                event.stopPropagation();
                showNotice();
            },
            true
        );
    });
};

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeClipboardGuard);
} else {
    initializeClipboardGuard();
}
