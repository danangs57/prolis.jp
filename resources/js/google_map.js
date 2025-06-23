$(function () {
    $(".google_map").each(function () {
        const address = $(this).data("address");
        const self = this; // ← jQueryループ内の this を保存

        const geocoder = new google.maps.Geocoder();

        geocoder.geocode(
            {
                address: address,
            },
            function (results, status) {
                if (status === google.maps.GeocoderStatus.OK) {
                    const map = new google.maps.Map(self, {
                        zoom: 15,
                        center: results[0].geometry.location,
                    });

                    new google.maps.Marker({
                        map: map,
                        position: results[0].geometry.location,
                    });
                } else {
                    alert("地図の取得に失敗しました: " + status);
                }
            }
        );
    });
});
