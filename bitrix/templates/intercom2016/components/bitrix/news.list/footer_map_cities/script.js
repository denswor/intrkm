$(document).ready(function () {
  $('#current_city').on('change', function () {
    initMap($(this).val());

    BX.setCookie('BITRIX_SM_CURRENT_CITY', $(this).val(), {expires: 31536000, path: '/', secure: true});
  });
});

var Placemark = [];
var footerMap, premiumContent;
var mapInited = false;
function initMap(city_id) {
  ymaps.ready(function () {

    if (!mapInited) {
      premiumContent = ymaps.templateLayoutFactory.createClass(
        '<div class="icn_premium">$[properties.icnContent]</div>',
        {
          build: function () {
            this.constructor.superclass.build.call(this);
          }
        }
      );
      footerMap = new ymaps.Map("footer_map", {
        center: [55.009091695756, 61.560273472166],
        zoom: 7,
        controls: ["zoomControl","fullscreenControl"]
      });
      mapInited = true;
    }

    var num = 0;
    var k = 0;
    var cnt = addresses[city_id].length;
    var html = '';
    $('#footer-address-list').html('');

    $.each(addresses[city_id], function (i, v) {
      num++;
      k++;

      if (num == 1) {
        html += '<ul>';
      }
      html += '<li><a href="#" id="addr_' + v.ID + '">' + v.ADDRESS + '</a></li>';

      if (num == 3 || k == cnt) {
        html += '</ul>';
        num = 0;
      }
    });
    $('#footer-address-list').append(html);

    footerMap.geoObjects.removeAll();
    var coord;
    $.each(addresses[city_id], function (i, v) {
      coord = v.COORD;
      Placemark[v.ID] = new ymaps.Placemark(
        v.COORD,
        {
          balloonContent: v.BALOON,
          hintContent: v.NAME,
          icnContent: v.ICON.html
        }, {
          iconLayout: premiumContent,
          preset: "twirl#greyStretchyIcon",
          iconOffset: v.ICON.offset,
          iconShape: {
            type: "Rectangle",
            coordinates: [
              [0, 0], [32,52]
            ]
          }
        });
      $("#addr_"+ v.ID).click(function(){
        footerMap.setCenter(v.COORD, 13, { duration: 400 });
        Placemark[v.ID].balloon.open();
        return false;
      });

      footerMap.geoObjects.add(Placemark[v.ID]);
    });

    if (addresses[city_id].length > 1) {
      footerMap.setBounds(footerMap.geoObjects.getBounds(), {checkZoomRange:true, margin: [75, 0, 10, 0]});
    }
    else {
      footerMap.setCenter(coord, 13, { duration: 400 });
    }

  });
}
