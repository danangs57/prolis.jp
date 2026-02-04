import "./bootstrap";
import { postGetData, toast } from "./_/util";

$(function () {
    const reminderSoundPath = "/images/reminder.mp3";
    const reminderAudioElement = document.getElementById("reminder-audio");
    const reminderAudio =
        reminderAudioElement instanceof HTMLAudioElement
            ? reminderAudioElement
            : new Audio(reminderSoundPath);

    if (!(reminderAudioElement instanceof HTMLAudioElement)) {
        reminderAudio.preload = "auto";
    }

    let reminderAudioUnlocked = false;
    let reminderAudioPending = false;
    let reminderPlayTimer = null;

    const playReminderAudio = () => {
        if (!reminderAudio) {
            console.error("reminder audio element unavailable");
            return;
        }

        if (reminderPlayTimer) {
            clearTimeout(reminderPlayTimer);
            reminderPlayTimer = null;
        }

        reminderPlayTimer = setTimeout(() => {
            reminderPlayTimer = null;
            if (!reminderAudioUnlocked) {
                console.debug("reminder audio play skipped: locked");
                reminderAudioPending = true;
                return;
            }

            reminderAudioPending = false;
            try {
                reminderAudio.currentTime = 0;
            } catch (error) {
                console.error("reminder audio currentTime reset failed", error);
            }
            const playPromise = reminderAudio.play();
            if (playPromise instanceof Promise) {
                playPromise
                    .then(() => {
                        reminderAudioPending = false;
                    })
                    .catch((error) => {
                        reminderAudioPending = true;
                        console.error("reminder audio play blocked", error);
                    });
            }
            if (!(playPromise instanceof Promise)) {
                reminderAudioPending = false;
            }
        }, 300);
    };

    const requestReminderAudio = () => {
        if (!reminderAudioUnlocked) {
            reminderAudioPending = true;
        }
        playReminderAudio();
    };

    const unlockEvents = [
        "click",
        "touchstart",
        "keydown",
        "pointerdown",
        "mousedown",
    ];

    const removeUnlockListeners = () => {
        unlockEvents.forEach((eventName) =>
            document.removeEventListener(eventName, unlockReminderAudio)
        );
    };

    const attemptUnlockReminderAudio = (fromUserGesture = false) => {
        if (!reminderAudio || reminderAudioUnlocked) {
            return;
        }
        try {
            reminderAudio.muted = true;
            reminderAudio.volume = 0;
        } catch (error) {
            console.error("reminder audio mute failed", error);
        }
        console.debug(
            `reminder audio unlock attempt${
                fromUserGesture ? " (gesture)" : ""
            }`
        );
        const unlockAttempt = reminderAudio.play();
        const finalizeUnlock = () => {
            try {
                reminderAudio.pause();
                reminderAudio.currentTime = 0;
                reminderAudio.muted = false;
                reminderAudio.volume = 1;
            } catch (error) {
                console.error("reminder audio unlock reset failed", error);
            }
            reminderAudioUnlocked = true;
            removeUnlockListeners();
            console.debug("reminder audio unlocked");
            if (reminderAudioPending) {
                playReminderAudio();
            }
        };
        const handleUnlockFailure = (error) => {
            try {
                reminderAudio.pause();
                reminderAudio.muted = false;
                reminderAudio.volume = 1;
            } catch (resetError) {}
        };

        if (unlockAttempt instanceof Promise) {
            unlockAttempt.then(finalizeUnlock).catch(handleUnlockFailure);
        } else {
            finalizeUnlock();
        }
    };

    const unlockReminderAudio = () => attemptUnlockReminderAudio(true);

    unlockEvents.forEach((eventName) =>
        document.addEventListener(eventName, unlockReminderAudio)
    );

    attemptUnlockReminderAudio(false);

    const notifyParentLatestMemoUpdated = (buildingRoomOrId) => {
        let buildingRoomId = null;
        if (
            typeof buildingRoomOrId === "object" &&
            buildingRoomOrId !== null
        ) {
            buildingRoomId =
                buildingRoomOrId.id ||
                buildingRoomOrId.building_room_id ||
                buildingRoomOrId.buildingRoomId ||
                null;
        } else if (
            typeof buildingRoomOrId === "number" ||
            typeof buildingRoomOrId === "string"
        ) {
            buildingRoomId = buildingRoomOrId;
        }

        if (!buildingRoomId) {
            return;
        }

        const numericId = Number(buildingRoomId);
        if (!numericId) {
            return;
        }

        if (window.parent && window.parent !== window) {
            try {
                window.parent.postMessage(
                    {
                        type: "building-room-latest-memo-updated",
                        buildingRoomId: numericId,
                    },
                    window.location.origin
                );
            } catch (error) {}
        } else if (typeof window.requestLatestMemoUpdate === "function") {
            window.requestLatestMemoUpdate();
        }
    };

    /**
     * ステータス変更
     */
    $(".building_room_status_change").on("click", async function () {
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const status_type_id = $('[name="_status_type_id"]').val();
        const res = await postGetData(route, csrf_token, { status_type_id });
        if (res.status === "success") {
            toast(res.message);
            $(".memo-list").prepend(res.view);
            const $container = $(this).closest(".management_contents");
            if ($container.length > 0) {
                $container.removeClass(
                    "warning constraint reminder status-no-connection status-sold"
                );
                if (res.bg_class) {
                    $container.addClass(res.bg_class);
                }
            }
        } else {
            toast(res.message);
        }
    });

    /**
     * 一覧でのステータス変更
     */
    $(".list_status_change").on("change", async function () {
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const status_type_id = $(this).val();
        const res = await postGetData(route, csrf_token, { status_type_id });
        if (res.status === "success") {
            toast(res.message);
            const $line = $(this).closest(".line");
            $line.removeClass(
                "warning constraint reminder status-no-connection status-sold"
            );
            if (res.bg_class) {
                $line.addClass(res.bg_class);
            }
        } else {
            toast(res.message);
        }
    });

    /**
     * リマインドボタン
     */
    $(document).on("click", ".reminder_check", async function () {
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const res = await postGetData(route, csrf_token);
        if (res.status === "success") {
            $("#popup-container-in").html(res.view);
            $("#popup-container").fadeIn(200);
        } else {
            toast(res.message);
        }
    });

    /**
     * リマインド登録ボタン
     */
    $(document).on("click", ".create_reminder_btn", async function () {
        const building_room_id = $(this).attr("data-building_room_id");
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");

        const params = {
            create_reminder_date: $("[name='create_reminder_date']").val(),
            create_reminder_hour: $("[name='create_reminder_hour']").val(),
            create_reminder_minute: $("[name='create_reminder_minute']").val(),
        };
        const res = await postGetData(route, csrf_token, params);
        if (res.status === "success") {
            toast(res.message);
            if (
                res.view &&
                typeof res.view === "string" &&
                res.view.trim() !== ""
            ) {
                $(".reminder_pending_list").prepend(res.view);
            }
            // reminder_show_list内のreminder_register_itemをdata-reminder_at順に並び替える
            let $list = $(".reminder_pending_list");
            let $items = $list.children(".reminder_register_item").get();

            $items.sort(function (a, b) {
                // data-reminder_at属性を取得
                let atA = $(a).data("reminder_at");
                let atB = $(b).data("reminder_at");
                // 日付として比較
                if (atA < atB) return -1;
                if (atA > atB) return 1;
                return 0;
            });

            // 並び替えた順にDOMを再配置
            $.each($items, function (idx, item) {
                $list.append(item);
            });
            $(`.reminder_check[data-building_room_id="${building_room_id}"]`)
                .find(".material-icons")
                .css("color", "#c4ac2e")
                .html("notifications");
            $(`.reminder_check[data-building_room_id="${building_room_id}"]`)
                .closest(".line")
                .addClass("reminder");

            if (res.next_reminder_view) {
                const $line = $(
                    `.reminder_check[data-building_room_id="${building_room_id}"]`
                ).closest(".line");
                $line
                    .find(".reminder_list_check")
                    .replaceWith(res.next_reminder_view);
            }

            if (res.memo_view) {
                $(".memo-list").prepend(res.memo_view);
            }
        } else {
            toast(res.message);
        }
    });
    /**
     * リマインド削除
     */
    $(document).on(
        "click",
        ".building_room_reminder_delete",
        async function () {
            const route = $(this).attr("route");
            const csrf_token = $(this).attr("csrf_token");
            const res = await postGetData(route, csrf_token);
            if (res.status === "success") {
                toast(res.message);
                $(this).closest(".reminder_register_item").remove();
            } else {
                toast(res.message);
            }
        }
    );

    /**
     * リマインド削除
     */
    $(document).on("click", ".complete_reminder_btn", async function () {
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const res = await postGetData(route, csrf_token);
        if (res.status === "success") {
            toast(res.message);
            const $item = $(this).closest(".reminder_register_item");
            $item.remove();
            if (res.completed_view && typeof res.completed_view === "string") {
                const trimmed = res.completed_view.trim();
                if (trimmed !== "") {
                    const $completedList = $(".reminder_completed_list");
                    if ($completedList.length) {
                        $completedList.find(".reminder-completed-empty").remove();
                        $completedList.prepend(trimmed);
                    }
                }
            }
        } else {
            toast(res.message);
        }
    });

    const reorderMemoList = () => {
        const $memoList = $(".memo-list");
        if ($memoList.length === 0) {
            return;
        }
        const items = $memoList.children(".memo-item").get();
        items.sort((a, b) => {
            const pinA = Number($(a).attr("data-is_pinned")) || 0;
            const pinB = Number($(b).attr("data-is_pinned")) || 0;
            if (pinA !== pinB) {
                return pinB - pinA;
            }
            const idA = Number($(a).attr("data-memo-id")) || 0;
            const idB = Number($(b).attr("data-memo-id")) || 0;
            return idB - idA;
        });
        $memoList.append(items);
    };

    $(document).on("click", ".memo-pin-btn", async function (event) {
        event.preventDefault();
        event.stopPropagation();
        const $button = $(this);
        const $memoItem = $button.closest(".memo-item");
        const route = $button.attr("route");
        const csrf_token = $memoItem.attr("csrf_token");

        const res = await postGetData(route, csrf_token);
        if (res.status === "success") {
            const isPinned = !!res.is_pinned;
            $memoItem.toggleClass("is-pinned", isPinned);
            $memoItem.attr("data-is_pinned", isPinned ? "1" : "0");
            const $icon = $button.find("img");
            if (res.icon) {
                $icon.attr("src", res.icon);
            }

            toast(res.message);
            reorderMemoList();
            notifyParentLatestMemoUpdated(
                res.building_room || $memoItem.data("building-room-id")
            );
        } else {
            toast(res.message);
        }
    });

    let typing_timer;

    $(document).on("input", ".memo-item-in textarea", function () {
        clearTimeout(typing_timer);
        const $this = $(this);
        typing_timer = setTimeout(() => {
            save_memo($this);
        }, 500); // 500ms止まったら発火
    });

    $(document).on("change", ".memo-item-in select", function () {
        const $this = $(this);
        save_memo($this);
        $(this).blur();
    });

    async function save_memo($target) {
        const $memo_dom = $target.closest(".memo-item");
        const save_route = $memo_dom.attr("save_route");
        const csrf_token = $memo_dom.attr("csrf_token");
        const status_type_id = $memo_dom.find("[name='_status_type_id']").val();
        const phone_support_human_type_id = $memo_dom
            .find("[name='_phone_support_human_type_id']")
            .val();
        const memo_content = $memo_dom.find("[name='_memo_content']").val();

        const res = await postGetData(save_route, csrf_token, {
            status_type_id,
            phone_support_human_type_id,
            memo_content,
        });
        if (res.status === "success") {
            toast(res.message);
            $("[name*='charge_admin_id']").val(
                res.building_room.charge_admin_id
            );
            notifyParentLatestMemoUpdated(
                res.building_room || $memo_dom.data("building-room-id")
            );
        } else {
            toast(res.message);
        }
    }
    /**
     * メモ削除ボタン
     */
    $(document).on("click", ".memo_delete_btn", async function () {
        if (!confirm("メモを削除しますか？")) {
            return;
        }
        const memo_dom = $(this).closest(".memo-item");
        const delete_route = memo_dom.attr("delete_route");
        const csrf_token = memo_dom.attr("csrf_token");
        const res = await postGetData(delete_route, csrf_token);
        if (res.status === "success") {
            memo_dom.remove();
            toast(res.message);
            notifyParentLatestMemoUpdated(memo_dom.data("building-room-id"));
        } else {
            toast(res.message);
        }
    });

    /**
     * メモ作成ボタン
     */
    $(".memo_create_btn").on("click", async function () {
        const memo_dom = $(this).closest(".memo-item");
        const create_route = memo_dom.attr("create_route");
        const csrf_token = memo_dom.attr("csrf_token");
        const res = await postGetData(create_route, csrf_token);
        if (res.status === "success") {
            const $memoList = $(".memo-list");
            if ($memoList.length && res.view) {
                const $newMemo = $(res.view);
                const $directMatch = $newMemo.filter(".memo-item");
                const $memoItem = $directMatch.length
                    ? $directMatch.first()
                    : $newMemo.find(".memo-item").first();
                if ($memoItem.length) {
                    $memoList.append($memoItem);
                    reorderMemoList();
                }
            }
            memo_dom.find("select").val("");
            memo_dom.find("textarea").val("");
            toast(res.message);
            $("[name*='charge_admin_id']").val(
                res.building_room.charge_admin_id
            );
            notifyParentLatestMemoUpdated(
                res.building_room || memo_dom.data("building-room-id")
            );
        } else {
            toast(res.message);
        }
    });

    $(document).on(
        "change",
        "[name*='building_start_year'],[name*='building_end_year']",
        function () {
            const building_start_year = $(
                "[name*='building_start_year']"
            ).val();
            const building_end_year = $("[name*='building_end_year']").val();
            if (building_end_year && building_start_year > building_end_year) {
                $(".building-year-warning").show();
                $(".building-year-warning").text(
                    "築年数（開始）は築年数（終了）より小さい値にしてください。"
                );
                $(this).closest("form").find("button").prop("disabled", true);
                $(this)
                    .closest("form")
                    .find("button")
                    .css("background-color", "#ccc");
            } else {
                $(".building-year-warning").hide();
                $(this).closest("form").find("button").prop("disabled", false);
                $(this)
                    .closest("form")
                    .find("button")
                    .css("background-color", "");
            }
        }
    );
    const $memoPanel = $("#memo-side-panel");
    const $memoPanelFrame = $memoPanel.find(".memo-side-panel__frame");
    const $memoPanelClose = $memoPanel.find(".memo-side-panel__close");
    let memoPanelLastTrigger = null;

    const openMemoPanel = (url) => {
        if (!$memoPanel.length) {
            window.open(
                url,
                `Memo_${Date.now()}`,
                "width=310,height=800,scrollbars=yes,resizable=yes"
            );
            return;
        }

        const currentSrc = $memoPanelFrame.attr("src");
        if (currentSrc === url) {
            const frameWindow = $memoPanelFrame.get(0)?.contentWindow;
            if (frameWindow && frameWindow.location) {
                try {
                    frameWindow.location.reload();
                } catch (error) {
                    $memoPanelFrame.attr("src", url);
                }
            }
        } else {
            $memoPanelFrame.attr("src", url);
        }

        $memoPanel.addClass("is-open").attr("aria-hidden", "false");
        setTimeout(() => {
            $memoPanelClose.trigger("focus");
        }, 50);
    };

    const closeMemoPanel = () => {
        if (!$memoPanel.length) {
            return;
        }
        $memoPanel.removeClass("is-open").attr("aria-hidden", "true");
        $memoPanelFrame.attr("src", "about:blank");
        if (memoPanelLastTrigger) {
            $(memoPanelLastTrigger).trigger("focus");
        }
    };

    if ($memoPanel.length) {
        $memoPanelClose.on("click", closeMemoPanel);

        $(document).on("keydown", function (event) {
            if (event.key === "Escape" && $memoPanel.hasClass("is-open")) {
                closeMemoPanel();
            }
        });
    }

    $(document).on("click", ".memo-panel-open-btn", function (event) {
        event.preventDefault();
        const url = $(this).data("memo-url");
        if (!url) {
            return;
        }
        memoPanelLastTrigger = this;
        openMemoPanel(url);
    });
    $(document).on("change", ".reminder_check_input input", async function () {
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const res = await postGetData(route, csrf_token);
        if (res.status === "success") {
            toast(res.message);
            $(this).closest(".reminder_list_check").addClass("completed");
        } else {
            toast(res.message);
        }
    });

    /**
     * footerリマインドボタン
     */
    const slideOutReminder = ($item) => {
        if (!$item || $item.length === 0) {
            return;
        }
        $item.addClass("is-exiting");
        setTimeout(() => {
            $item.remove();
        }, 260);
    };

    $(document).on("click", ".reminder_footer_item_close", async function () {
        slideOutReminder($(this).closest(".reminder_footer_item"));
    });

    $(document).on(
        "click",
        ".reminder_footer_item_complete",
        async function () {
            const route = $(this).attr("route");
            const csrf_token = $(this).attr("csrf_token");
            const res = await postGetData(route, csrf_token);
            if (res.status === "success") {
                toast(res.message);
                slideOutReminder($(this).closest(".reminder_footer_item"));
            } else {
                toast(res.message);
            }
        }
    );
    const reminderExcludeBuildingRoomId = $(
        "[data-reminder-exclude-building-room-id]"
    )
        .first()
        .data("reminder-exclude-building-room-id");

    const $reminderFooterContainer = $("#reminder-footer-list-container");
    if ($reminderFooterContainer.length > 0) {
        const reminder_footer_check = async function () {
            const route = $reminderFooterContainer.attr("route");
            const csrf_token = $reminderFooterContainer.attr("csrf_token");
            if (!route || !csrf_token) {
                return;
            }
            // view_idsをカンマ区切りの文字列で渡すように修正
            const view_ids = $(".reminder_footer_item")
                .map(function () {
                    return $(this).data("building_room_reminder_id");
                })
                .get()
                .join(",");
            const payload = {
                view_ids: view_ids,
            };
            if (reminderExcludeBuildingRoomId) {
                payload.exclude_building_room_id =
                    reminderExcludeBuildingRoomId;
            }
            const res = await postGetData(route, csrf_token, payload);
            if (
                res.status === "success" &&
                res.view &&
                typeof res.view === "string"
            ) {
                const viewContent = res.view.trim();
                if (viewContent !== "") {
                    $reminderFooterContainer.prepend(res.view);
                    requestReminderAudio();
                }
            }
        };
        reminder_footer_check();
        setInterval(reminder_footer_check, 60000);
    }

    const initLatestMemoHeartbeat = function () {
        window.requestLatestMemoUpdate = undefined;
        const $grid = $(".building-room-data-grid[data-latest-memo-route]");
        if ($grid.length === 0) {
            return;
        }

        const latestMemoRoute = $grid.data("latest-memo-route");
        const gridCsrfToken = $grid.data("latest-memo-csrf");
        if (!latestMemoRoute) {
            return;
        }

        const csrfToken =
            gridCsrfToken || $("meta[name='csrf-token']").attr("content");
        if (!csrfToken) {
            console.warn("latest memo heartbeat skipped: missing CSRF");
            return;
        }

        let isFetching = false;

        const fetchLatestMemos = async function () {
            if (isFetching) {
                return;
            }

            const $lines = $(".building-room-line[data-building-room-id]");
            if ($lines.length === 0) {
                return;
            }

            const buildingRoomIds = $lines
                .map(function () {
                    return $(this).attr("data-building-room-id");
                })
                .get()
                .filter(function (value) {
                    return Boolean(value);
                });

            if (buildingRoomIds.length === 0) {
                return;
            }

            isFetching = true;

            try {
                const payload = {
                    building_room_ids: buildingRoomIds.join(","),
                };
                const res = await postGetData(
                    latestMemoRoute,
                    csrfToken,
                    payload
                );

                if (
                    res &&
                    res.status === "success" &&
                    Array.isArray(res.data)
                ) {
                    res.data.forEach(function (item) {
                        const buildingRoomId = parseInt(
                            item.building_room_id,
                            10
                        );
                        if (!buildingRoomId) {
                            return;
                        }

                        const $line = $(
                            ".building-room-line[data-building-room-id='" +
                                buildingRoomId +
                                "']"
                        );
                        if ($line.length === 0) {
                            return;
                        }

                        const $cell = $line.find(".building-room-latest-memo");
                        if ($cell.length === 0) {
                            return;
                        }

                        const $content = $cell.find(".latest-memo-content");
                        if ($content.length === 0) {
                            return;
                        }

                        const newMemoIds = Array.isArray(
                            item.latest_memo_ids
                        )
                            ? item.latest_memo_ids.join(",")
                            : item.latest_memo_ids
                            ? String(item.latest_memo_ids)
                            : "";
                        const currentMemoIds = String(
                            $cell.attr("data-latest-memo-ids") || ""
                        );

                        const newContent =
                            typeof item.content === "string"
                                ? item.content.trim()
                                : "";
                        const currentContent = ($content.html() || "").trim();

                        if (
                            newMemoIds !== currentMemoIds ||
                            newContent !== currentContent
                        ) {
                            $cell.attr("data-latest-memo-ids", newMemoIds);
                            $content.html(newContent || "-");
                        }
                    });
                }
            } catch (error) {
            } finally {
                isFetching = false;
            }
        };

        window.requestLatestMemoUpdate = fetchLatestMemos;
        fetchLatestMemos();
        setInterval(fetchLatestMemos, 5000);
    };

    initLatestMemoHeartbeat();

    if (window === window.parent) {
        window.addEventListener("message", function (event) {
            if (event.origin !== window.location.origin) {
                return;
            }
            const data = event.data;
            if (!data || typeof data !== "object") {
                return;
            }
            if (data.type === "building-room-latest-memo-updated") {
                if (typeof window.requestLatestMemoUpdate === "function") {
                    window.requestLatestMemoUpdate();
                }
            }
        });
    }
});
