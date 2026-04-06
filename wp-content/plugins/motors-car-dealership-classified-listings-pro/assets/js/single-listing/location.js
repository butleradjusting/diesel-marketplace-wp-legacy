window.addEventListener('load', () => {
    if (typeof google.maps.LatLng !== 'undefined') {
        const mapElement = document.querySelector('.single-listing-location-map');
        const geocoder = new google.maps.Geocoder();

        geocoder.geocode({ 'address': mapElement.getAttribute('data-address') }, function (results, status) {
            if (status === 'OK') {
                const center = results[0].geometry.location;
                const mapOptions = {
                    zoom: 15,
                    center: center,
                    fullscreenControl: true,
                    scrollwheel: false
                };

                const map = new google.maps.Map(mapElement, mapOptions);

                new google.maps.Marker({
                    position: center,
                    map: map
                });
            }
        });

    }
});
