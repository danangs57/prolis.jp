import "./bootstrap";

const body = document.body;

if (body) {
    const route = body.getAttribute("data-admin-heartbeat-route");
    const intervalAttribute = body.getAttribute("data-admin-heartbeat-interval");
    const csrfToken = body.getAttribute("data-csrf-token");

    const intervalSeconds = Number(intervalAttribute);
    const intervalMilliseconds = Number.isFinite(intervalSeconds)
        ? Math.max(intervalSeconds * 1000, 1000)
        : null;

    if (route && intervalMilliseconds && csrfToken && window.axios) {
        let timerId = null;

        const sendHeartbeat = async () => {
            try {
                await window.axios.post(
                    route,
                    {},
                    {
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                        },
                    }
                );
            } catch (error) {
                const status = error?.response?.status ?? null;
                if (status === 401 || status === 419) {
                    window.location.href = "/auth/login";
                    return;
                }
                if (status === 409) {
                    window.location.href = "/auth/login";
                    return;
                }
                console.warn("admin heartbeat failed", error);
            }
        };

        const startHeartbeat = () => {
            if (timerId !== null) {
                return;
            }
            timerId = window.setInterval(sendHeartbeat, intervalMilliseconds);
            void sendHeartbeat();
        };

        const stopHeartbeat = () => {
            if (timerId !== null) {
                window.clearInterval(timerId);
                timerId = null;
            }
        };

        document.addEventListener("visibilitychange", () => {
            if (document.visibilityState === "visible") {
                startHeartbeat();
            }
        });

        window.addEventListener("beforeunload", () => {
            stopHeartbeat();
        });

        startHeartbeat();
    }
}

