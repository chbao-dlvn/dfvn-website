// import '../leaflet';
//
// $(document).ready(function () {
//     let map, markers = [];
//     /* ----------------------------- Initialize Map ----------------------------- */
//     init();
//
//     function init() {
//         map = L.map('map', {
//             zoom: 9,
//         });
//
//         L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
//             attribution: '© OpenStreetMap',
//         }).addTo(map);
//
//         map.on('click', mapClicked);
//
//         $('.item-dai-ly').click(function (map) {
//             let lat = $(this).attr('data-lat');
//             let lng = $(this).attr('data-lng');
//
//             let image = $(this).attr('data-image');
//             let name = $(this).attr('data-name');
//             let address = $(this).attr('data-address');
//             let phone = $(this).attr('data-phone');
//
//             let modal = `
//                 <div class="info" style="max-width: 200px">
//                     <img class="img-fluid w-100 mg-bottom-xs-2" alt="${image}" src="${image}">
//                     <p class="store-title d-inline-block" tabindex="0">${name}</p>
//                     <p class="address">${address}</p>
//                     <p class="hotline">Điện thoại: <a href="tel:${phone}">${phone}</a></p>
//                 </div>
//             `;
//
//             map.setView({
//                 lat: lat,
//                 lng: lng,
//             }, 14)
//
//             L.popup()
//                 .setLatLng([lat,lng])
//                 .setContent(modal)
//                 .openOn(map);
//
//         })
//
//         $('.khu-vuc .custom-option').on('click', function (e) {
//             e.preventDefault();
//             if ($(this).attr('data-value') === undefined)
//                 return false;
//
//             let data = {area : $(this).attr('data-value')};
//             console.log(data);
//             $.ajax({
//                 type:'POST',
//                 url: '/api/get-province-by-area',
//                 dataType : "json",
//                 contentType: "application/json; charset=utf-8",
//                 data : JSON.stringify(data),
//                 processData: false,
//                 headers: {
//                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: (response) => {
//                     if (response.status === 'success'){
//                         let options = '<span class="custom-option selected label">Tỉnh thành</span>';
//                         let optionsList = '<option value="">Tỉnh/Thành phố</option>';
//
//                         if (Object.keys(response.data.province).length > 0){
//                             $.each( response.data.province, function( key, value ) {
//                                 options += `<span class="custom-option" data-value="${key}">${value}</span>`;
//                                 optionsList += `<option value="${key}">${value}</option>`;
//                             });
//
//                             $('.tinh-thanh .custom-options').html('').append(options);
//                             $('.tinh-thanh .swap-span span').text('Tỉnh thành');
//                             $('.tinh-thanh .sl-tinh-thanh').html('').append(optionsList);
//                             refesh();
//                         }
//                         else {
//                             let options = '<span class="custom-option selected label">Tỉnh thành</span>';
//                             let optionsList = '<option value="">Tỉnh/Thành phố</option>';
//
//                             $('.tinh-thanh .custom-options').html('').append(options);
//                             $('.tinh-thanh .swap-span span').text('Tỉnh thành');
//                             $('.tinh-thanh .sl-tinh-thanh').html('').append(optionsList);
//                             refesh();
//                         }
//
//                         if (Object.keys(response.data.agents).length > 0){
//                             renderAgent(response.data.agents)
//                         }
//                         else {
//                             $('.list-dai-ly').html('');
//                         }
//
//                     }
//                     else {
//                         alert(response.message)
//                     }
//                 },
//                 error: function(response){
//                     alert(response.message)
//                 }
//             });
//         })
//
//         function refesh() {
//             for (const option of document.querySelectorAll(".tinh-thanh .custom-option")) {
//                 option.addEventListener('click', function() {
//                     if (!this.classList.contains('selected')) {
//                         this.parentNode.querySelector('.custom-option.selected').classList.remove('selected');
//                         this.classList.add('selected');
//                         this.closest('.select').querySelector('.select__trigger span').textContent = this.textContent;
//
//                         $(this).closest('.select-wrapper').find('option').removeAttr('selected');
//                         $(this).closest('.select-wrapper').find('option[value="'+$(this).attr('data-value')+'"]').attr('selected', 'selected')
//
//                         getAgents();
//                     }
//                 })
//             }
//         }
//
//         function refeshAgents() {
//             for (const option of document.querySelectorAll(".item-dai-ly")) {
//                 option.addEventListener('click', function() {
//                     let lat = $(this).attr('data-lat');
//                     let lng = $(this).attr('data-lng');
//
//                     let image = $(this).attr('data-image');
//                     let name = $(this).attr('data-name');
//                     let address = $(this).attr('data-address');
//                     let phone = $(this).attr('data-phone');
//
//                     let modal = `
//                         <div class="info" style="max-width: 200px">
//                             <img class="img-fluid w-100 mg-bottom-xs-2" alt="${image}" src="${image}">
//                             <p class="store-title d-inline-block" tabindex="0">${name}</p>
//                             <p class="address">${address}</p>
//                             <p class="hotline">Điện thoại: <a href="tel:${phone}">${phone}</a></p>
//                         </div>
//                     `;
//
//                     map.setView({
//                         lat: lat,
//                         lng: lng,
//                     },14)
//
//                     L.popup()
//                         .setLatLng([lat,lng])
//                         .setContent(modal)
//                         .openOn(map);
//                 })
//             }
//         }
//
//         function getAgents() {
//             let data = {
//                 area : $('.sl-khu-vuc').val(),
//                 tinh_thanh : $('.sl-tinh-thanh').val(),
//             };
//
//             $.ajax({
//                 type:'POST',
//                 url: '/api/get-province-by-area',
//                 dataType : "json",
//                 contentType: "application/json; charset=utf-8",
//                 data : JSON.stringify(data),
//                 processData: false,
//                 headers: {
//                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: (response) => {
//                     if (response.status === 'success'){
//                         if (Object.keys(response.data.agents).length > 0){
//                             renderAgent(response.data.agents);
//                         }
//                         else {
//                             $('.list-dai-ly').html('');
//                         }
//
//                     }
//                     else {
//                         alert(response.message)
//                     }
//                 },
//                 error: function(response){
//                     alert(response.message)
//                 }
//             });
//         }
//
//         function renderAgent(data) {
//             let listAgent = '';
//             $.each( data, function( key, value ) {
//                 listAgent += `<div class="item-dai-ly" data-lat="${value.lat}" data-lng="${value.lng}"
//                         data-image="${value.image}" data-name="${value.name}" data-address="${value.address}" data-phone="${value.phone}">
//                     <p class="title1">${value.name}</p>
//                     <p class="title2">${value.address}</p>
//                     <p class="title3">
//                         <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
//                             <path d="M15.1969 16.1335C10.8312 20.4993 -2.49928 7.16883 1.86648 2.80307L3.08889 1.58066C3.30349 1.36623 3.5644 1.20386 3.85157 1.10602C4.13873 1.00819 4.4445 0.977496 4.74538 1.0163C5.04626 1.05511 5.33423 1.16239 5.58717 1.32988C5.84012 1.49738 6.05128 1.72064 6.20446 1.98251L6.7343 2.88939C6.92333 3.2125 7.01712 3.58249 7.00483 3.95663C6.99254 4.33077 6.87467 4.6938 6.66485 5.00381L6.30467 5.53465C6.11072 5.82116 6.02265 6.1663 6.05561 6.51072C6.08857 6.85513 6.24049 7.17731 6.48525 7.42185L8.53121 9.46879L10.5782 11.5147C10.8228 11.7594 11.145 11.9111 11.4895 11.9439C11.8339 11.9766 12.1789 11.8884 12.4654 11.6943L12.9962 11.3352C13.3062 11.1253 13.6692 11.0075 14.0434 10.9952C14.4175 10.9829 14.7875 11.0767 15.1106 11.2657L16.0175 11.7955C16.2793 11.9488 16.5025 12.16 16.6699 12.413C16.8373 12.666 16.9444 12.954 16.9832 13.2549C17.0219 13.5557 16.9911 13.8615 16.8932 14.1486C16.7953 14.4357 16.6328 14.6966 16.4183 14.9111L15.1969 16.1335Z" stroke="#606579" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
//                         </svg>
//                         ${value.phone}
//                     </p>
//                 </div>`;
//             });
//
//             $('.list-dai-ly').html('').append(listAgent);
//             refeshAgents();
//         }
//
//         function firstLoad() {
//             let data = {
//                 area : $('.sl-khu-vuc').val()
//             };
//
//             if (data.area === undefined)
//                 return false;
//
//             $.ajax({
//                 type:'POST',
//                 url: '/api/get-province-by-area',
//                 dataType : "json",
//                 contentType: "application/json; charset=utf-8",
//                 data : JSON.stringify(data),
//                 processData: false,
//                 headers: {
//                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: (response) => {
//                     if (response.status === 'success'){
//                         let options = '<span class="custom-option selected label">Tỉnh thành</span>';
//                         let optionsList = '<option value="">Tỉnh/Thành phố</option>';
//
//                         if (Object.keys(response.data.province).length > 0){
//                             $.each( response.data.province, function( key, value ) {
//                                 options += `<span class="custom-option" data-value="${key}">${value}</span>`;
//                                 optionsList += `<option value="${key}">${value}</option>`;
//                             });
//
//                             $('.tinh-thanh .custom-options').html('').append(options);
//                             $('.tinh-thanh .swap-span span').text('Tỉnh thành');
//                             $('.tinh-thanh .sl-tinh-thanh').html('').append(optionsList);
//                             refesh();
//                         }
//                         else {
//                             let options = '<span class="custom-option selected label">Tỉnh thành</span>';
//                             let optionsList = '<option value="">Tỉnh/Thành phố</option>';
//
//                             $('.tinh-thanh .custom-options').html('').append(options);
//                             $('.tinh-thanh .swap-span span').text('Tỉnh thành');
//                             $('.tinh-thanh .sl-tinh-thanh').html('').append(optionsList);
//                             refesh();
//                         }
//
//                         if (Object.keys(response.data.agents).length > 0){
//                             renderAgent(response.data.agents)
//                         }
//                         else {
//                             $('.list-dai-ly').html('');
//                         }
//
//                     }
//                     else {
//                         alert(response.message)
//                     }
//                 },
//                 error: function(response){
//                     alert(response.message)
//                 }
//             });
//         }
//
//         firstLoad();
//         initMarkers();
//     }
//
//     function initMarkers() {
//         const initialMarkers = jQuery.parseJSON($('.dataTest').attr('data-value'), true);
//
//         for (let index = 0; index < initialMarkers.length; index++) {
//
//             const data = initialMarkers[index];
//             const marker = generateMarker(data, index);
//             let modal = `
//                 <div class="info">
//                     <img class="img-fluid w-100 mg-bottom-xs-2" alt="${data.position.image}" src="${data.position.image}">
//                     <p class="store-title d-inline-block" tabindex="0">${data.position.name}</p>
//                     <p class="address">${data.position.address}</p>
//                     <p class="hotline">Điện thoại: <a href="tel:${data.position.phone}">${data.position.phone}</a></p>
//                 </div>
//             `;
//
//             marker.addTo(map).bindPopup(modal,{
//                 maxWidth : 200
//             });
//             map.panTo(data.position);
//             markers.push(marker)
//         }
//     }
//
//     function generateMarker(data, index) {
//         var century21icon = L.icon({
//             iconUrl: $('.dataTest').attr('data-icon'),
//             iconSize: [30, '30'],
//             iconAnchor: [15, 30]
//         });
//         return L.marker(data.position, {
//             draggable: data.draggable,
//             icon: century21icon
//         })
//             .on('click', (event) => markerClicked(event, index))
//             .on('dragend', (event) => markerDragEnd(event, index));
//     }
//
//     /* ------------------------- Handle Map Click Event ------------------------- */
//     function mapClicked($event) {
//         console.log(map);
//         console.log($event.latlng.lat, $event.latlng.lng);
//     }
//
//     /* ------------------------ Handle Marker Click Event ----------------------- */
//     function markerClicked($event, index) {
//         console.log(map);
//         console.log($event.latlng.lat, $event.latlng.lng);
//     }
//
//     /* ----------------------- Handle Marker DragEnd Event ---------------------- */
//     function markerDragEnd($event, index) {
//         console.log(map);
//         console.log($event.target.getLatLng());
//     }
//
// });
//

import jQuery from "jquery";
window.$ = jQuery;

$(document).ready(function () {

    let $dataMaps = $('.dataMaps');
    let GOOGLE_MAP_API = $dataMaps.attr('data-key');
    let infowindow;
    let Markers = {};
    const initialMarkers = jQuery.parseJSON($dataMaps.attr('data-value'), true);
    let map;

    window.initialize = initialize;
    let script = document.createElement( 'script' );
    script.type = 'text/javascript';
    script.src = 'https://maps.google.com/maps/api/js?key=' + GOOGLE_MAP_API + '&callback=initialize';
    $("body").append( script );

    async function initialize() {

        // console.log(initialMarkers);
        const myLatLng = { lat: initialMarkers[1]['lat'], lng: initialMarkers[1]['lng'] };
        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 8,
            center: myLatLng,
        });

        infowindow = new google.maps.InfoWindow();

        for(let i = 0; i < initialMarkers.length; i++){

            let myLatLng = new google.maps.LatLng(initialMarkers[i]['lat'], initialMarkers[i]['lng']);
            let marker = new google.maps.Marker({
                position: myLatLng,
                map: map,
                labelClass: "labels"
            });

            google.maps.event.addListener(marker,'click', (function(marker,i){
                return function() {
                    //Set content
                    let modal = `
                        <div class="info">
                            <img class="img-fluid w-100 mg-bottom-xs-2" alt="${initialMarkers[i]['image']}" src="${initialMarkers[i]['image']}">
                            <p class="store-title d-inline-block" tabindex="0">${initialMarkers[i]['name']}</p>
                            <p class="address">${initialMarkers[i]['address']}</p>
                            <p class="hotline">Điện thoại: <a href="tel:${initialMarkers[i]['phone']}">${initialMarkers[i]['phone']}</a></p>
                            <p class="hotline"><a target="_blank" href="https://www.google.com/maps/search/${initialMarkers[i]['address']}">Chỉ đường</a></p>
                        </div>
                    `;
                    infowindow.setContent(modal);
                    infowindow.open(map, marker);
                }
            })(marker,i));

            Markers[initialMarkers[i]['id']] = marker;
        }
    }

    firstLoad();


    $('.khu-vuc .custom-option').on('click', function (e) {
        e.preventDefault();
        if ($(this).attr('data-value') === undefined)
            return false;

        let data = {area : $(this).attr('data-value')};
        console.log(data);
        $.ajax({
            type:'POST',
            url: '/api/get-province-by-area',
            dataType : "json",
            contentType: "application/json; charset=utf-8",
            data : JSON.stringify(data),
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: (response) => {
                if (response.status === 'success'){
                    let options = '<span class="custom-option selected label">Tỉnh thành</span>';
                    let optionsList = '<option value="">Tỉnh/Thành phố</option>';

                    if (Object.keys(response.data.province).length > 0){
                        $.each( response.data.province, function( key, value ) {
                            options += `<span class="custom-option" data-value="${key}">${value}</span>`;
                            optionsList += `<option value="${key}">${value}</option>`;
                        });

                        $('.tinh-thanh .custom-options').html('').append(options);
                        $('.tinh-thanh .swap-span span').text('Tỉnh thành');
                        $('.tinh-thanh .sl-tinh-thanh').html('').append(optionsList);


                        for (const option of document.querySelectorAll(".tinh-thanh .custom-option")) {
                            option.addEventListener('click', function() {
                                if (!this.classList.contains('selected')) {
                                    this.parentNode.querySelector('.custom-option.selected').classList.remove('selected');
                                    this.classList.add('selected');
                                    this.closest('.select').querySelector('.select__trigger span').textContent = this.textContent;

                                    $(this).closest('.select-wrapper').find('option').removeAttr('selected');
                                    $(this).closest('.select-wrapper').find('option[value="'+$(this).attr('data-value')+'"]').attr('selected', 'selected')

                                    getAgents();
                                }
                            })
                        }
                    }
                    else {
                        let options = '<span class="custom-option selected label">Tỉnh thành</span>';
                        let optionsList = '<option value="">Tỉnh/Thành phố</option>';

                        $('.tinh-thanh .custom-options').html('').append(options);
                        $('.tinh-thanh .swap-span span').text('Tỉnh thành');
                        $('.tinh-thanh .sl-tinh-thanh').html('').append(optionsList);
                        refesh();
                    }

                    if (Object.keys(response.data.agents).length > 0){
                        renderAgent(response.data.agents)
                    }
                    else {
                        $('.list-dai-ly').html('');
                    }

                }
                else {
                    alert(response.message)
                }
            },
            error: function(response){
                alert(response.message)
            }
        });
    })

    function refesh() {
        for (const option of document.querySelectorAll(".tinh-thanh .custom-option")) {
            option.addEventListener('click', function() {
                if (!this.classList.contains('selected')) {
                    this.parentNode.querySelector('.custom-option.selected').classList.remove('selected');
                    this.classList.add('selected');
                    this.closest('.select').querySelector('.select__trigger span').textContent = this.textContent;

                    $(this).closest('.select-wrapper').find('option').removeAttr('selected');
                    $(this).closest('.select-wrapper').find('option[value="'+$(this).attr('data-value')+'"]').attr('selected', 'selected')

                    getAgents();
                }
            })
        }
    }

    function refeshAgents() {
        for (const option of document.querySelectorAll(".item-dai-ly")) {
            option.addEventListener('click', function() {
                let marker_id = $(this).attr('data-id');

                locate(marker_id);
            })
        }
    }

    function getAgents() {
        let data = {
            area : $('.sl-khu-vuc').val(),
            tinh_thanh : document.querySelector(".sl-tinh-thanh option[selected=selected]").getAttribute("value"),
        };

        $.ajax({
            type:'POST',
            url: '/api/get-province-by-area',
            dataType : "json",
            contentType: "application/json; charset=utf-8",
            data : JSON.stringify(data),
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: (response) => {
                // alert(JSON.stringify(data) + ' == '+JSON.stringify(response));
                if (response.status === 'success'){
                    if (Object.keys(response.data.agents).length > 0){
                        renderAgent(response.data.agents);
                    }
                    else {
                        $('.list-dai-ly').html('');
                    }

                }
                else {
                    alert(response.message)
                }
            },
            error: function(response){
                alert(response.message)
            }
        });
    }

    function renderAgent(data) {
        let listAgent = '';
        $.each( data, function( key, value ) {
            listAgent += `<div class="item-dai-ly" data-lat="${value.lat}" data-lng="${value.lng}" data-id="${value.id}"
                    data-image="${value.image}" data-name="${value.name}" data-address="${value.address}" data-phone="${value.phone}">
                <h3 class="title1">${value.name}</h3>
                <p class="title2">${value.address}</p>`;

            if(value.phone !== '--' && value.phone !== '0'){
                listAgent += `<a class="title3" href="tel:${value.phone}">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.1969 16.1335C10.8312 20.4993 -2.49928 7.16883 1.86648 2.80307L3.08889 1.58066C3.30349 1.36623 3.5644 1.20386 3.85157 1.10602C4.13873 1.00819 4.4445 0.977496 4.74538 1.0163C5.04626 1.05511 5.33423 1.16239 5.58717 1.32988C5.84012 1.49738 6.05128 1.72064 6.20446 1.98251L6.7343 2.88939C6.92333 3.2125 7.01712 3.58249 7.00483 3.95663C6.99254 4.33077 6.87467 4.6938 6.66485 5.00381L6.30467 5.53465C6.11072 5.82116 6.02265 6.1663 6.05561 6.51072C6.08857 6.85513 6.24049 7.17731 6.48525 7.42185L8.53121 9.46879L10.5782 11.5147C10.8228 11.7594 11.145 11.9111 11.4895 11.9439C11.8339 11.9766 12.1789 11.8884 12.4654 11.6943L12.9962 11.3352C13.3062 11.1253 13.6692 11.0075 14.0434 10.9952C14.4175 10.9829 14.7875 11.0767 15.1106 11.2657L16.0175 11.7955C16.2793 11.9488 16.5025 12.16 16.6699 12.413C16.8373 12.666 16.9444 12.954 16.9832 13.2549C17.0219 13.5557 16.9911 13.8615 16.8932 14.1486C16.7953 14.4357 16.6328 14.6966 16.4183 14.9111L15.1969 16.1335Z" stroke="#606579" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        ${value.phone}
                    </a>
                    <a target="_blank" class="title3 ms-3" href="https://www.google.com/maps/search/${encodeURIComponent(value.address)}">
                        <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 9.96777C10.2426 9.96777 11.25 8.96041 11.25 7.71777C11.25 6.47513 10.2426 5.46777 9 5.46777C7.75736 5.46777 6.75 6.47513 6.75 7.71777C6.75 8.96041 7.75736 9.96777 9 9.96777Z" stroke="#717A97" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M14.625 7.71777C14.625 12.7803 9 16.7178 9 16.7178C9 16.7178 3.375 12.7803 3.375 7.71777C3.375 6.22593 3.96763 4.79519 5.02252 3.7403C6.07742 2.68541 7.50816 2.09277 9 2.09277C10.4918 2.09277 11.9226 2.68541 12.9775 3.7403C14.0324 4.79519 14.625 6.22593 14.625 7.71777V7.71777Z" stroke="#717A97" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        Chỉ đường
                    </a>
                </div>`;
            }
            else{
                listAgent += `</div>`;
            }
        });

        $('.list-dai-ly').html('').append(listAgent);
        refeshAgents();
    }

    function firstLoad() {
        let data = {
            area : $('.sl-khu-vuc').val()
        };

        if (data.area === undefined)
            return false;

        $.ajax({
            type:'POST',
            url: '/api/get-province-by-area',
            dataType : "json",
            contentType: "application/json; charset=utf-8",
            data : JSON.stringify(data),
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: (response) => {
                if (response.status === 'success'){
                    let options = '<span class="custom-option selected label">Tỉnh thành</span>';
                    let optionsList = '<option value="">Tỉnh/Thành phố</option>';

                    if (Object.keys(response.data.province).length > 0){
                        $.each( response.data.province, function( key, value ) {
                            options += `<span class="custom-option" data-value="${key}">${value}</span>`;
                            optionsList += `<option value="${key}">${value}</option>`;
                        });

                        $('.tinh-thanh .custom-options').html('').append(options);
                        $('.tinh-thanh .swap-span span').text('Tỉnh thành');
                        $('.tinh-thanh .sl-tinh-thanh').html('').append(optionsList);
                        refesh();
                    }
                    else {
                        let options = '<span class="custom-option selected label">Tỉnh thành</span>';
                        let optionsList = '<option value="">Tỉnh/Thành phố</option>';

                        $('.tinh-thanh .custom-options').html('').append(options);
                        $('.tinh-thanh .swap-span span').text('Tỉnh thành');
                        $('.tinh-thanh .sl-tinh-thanh').html('').append(optionsList);
                        refesh();
                    }

                    if (Object.keys(response.data.agents).length > 0){
                        renderAgent(response.data.agents)
                    }
                    else {
                        $('.list-dai-ly').html('');
                    }

                }
                else {
                    alert(response.message)
                }
            },
            error: function(response){
                alert(response.message)
            }
        });
    }

    function locate(marker_id) {
        let myMarker = Markers[marker_id];
        let markerPosition = myMarker.getPosition();
        map.setCenter(markerPosition);
        map.setZoom(15);
        google.maps.event.trigger(myMarker, 'click');

        // $('html, body').animate({
        //     scrollTop: $(".info").offset().top - 100
        // }, 1000);
    }
})

