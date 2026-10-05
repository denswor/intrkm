var basket_stores = {
  map_started: false,
  map: false,
  icon: {},
  shops: {},
  oldSum: 0,
  delivery: false,

  init: function () {
    if (basket_stores.delivery == 5) {
      ymaps.ready(function () {
        basket_stores.startMap();
      });
    }

    BX.addCustomEvent('onAjaxSuccess', function(){
      console.log();
      basket_stores.checkOrderSum();
    });
  },

  startMap: function () {

    if (!basket_stores.map_started) {

      $('#branches_map').css('height', 250);

      basket_stores.map = new ymaps.Map("branches_map", {
        center: [55.009091695756, 61.560273472166],
        zoom: 7,
        controls: ["zoomControl", "fullscreenControl"]
      });

      basket_stores.map_started = true;

    }
    else {
      basket_stores.map.geoObjects.removeAll();
    }

    premiumContent = ymaps.templateLayoutFactory.createClass(
      '<div class="icn_premium">$[properties.icnContent]</div>',
      {
        build: function () {
          this.constructor.superclass.build.call(this);
        }
      }
    );

    $.each(basket_stores.shops, function (filialID, arFilial) {

      var balloonContent = '<div class="map-item-container">' +
        '<div class="map-image"><img src="'+ arFilial.PREVIEW_PICTURE.SRC +'" alt="" /></div>' +
        '<div class="map-title">'+ arFilial.NAME +'</div>' +
        '<div class="map-props">' +
        '<div><b>Телефон:</b> '+ arFilial.PROPERTY_PHONE_VALUE +'</div>' +
        '<div><b>Режим работы:</b> '+ arFilial.PROPERTY_WORKING_HOURS_VALUE +'</div>' +
        '<div><div class="percent"><div class="percent__line"><span style="width:'+arFilial.PERCENT+'%;"></span></div><div class="percent__title">'+arFilial.PERCENT+' %</div></div></div>' +
        '<div><a href="/order/?shop='+ arFilial.PROPERTY_STORE_ID_VALUE +'" class="btn btn-sm">Выбрать магазин</a></div>' +
        '</div>' +
        '</div>';

      var Placemark = new ymaps.Placemark(
        [arFilial.coord[0], arFilial.coord[1]],
        {
          hintContent: arFilial.NAME,
          balloonContent: balloonContent,
          icnContent: "<div class=\"premium_ballun\" style=\"width:"+ basket_stores.icon.width +"px; height:"+ basket_stores.icon.height +"px;\"><img src=\""+ basket_stores.icon.src +"\" alt=\"\" /></div>",
        },
        {
          iconLayout: premiumContent,
          preset: "twirl#greyStretchyIcon",
          iconOffset: [basket_stores.icon.offset[0], basket_stores.icon.offset[1]],
          iconShape: {
            type: "Rectangle",
            coordinates: [
              [0, 0], [basket_stores.icon.width, basket_stores.icon.height]
            ]
          }
        }
      );

      Placemark.events.add('click', function () {

        /*$.cookie('BRANCH_CITY_' + cityId, arFilial.NAME);
        $('#' + top.BX.saleOrderAjax.branchSelect).val(arFilial.NAME);*/

      });
      basket_stores.map.geoObjects.add(Placemark);
    });

    basket_stores.map.setBounds(
      basket_stores.map.geoObjects.getBounds(),
      {checkZoomRange: true, margin: 10}
    );

  },

  checkOrderSum: function () {
    var msg;

    var current_sum = BX.Sale.BasketComponent.result.allSum;

    if (current_sum != basket_stores.oldSum) {

      console.log(current_sum, basket_stores.oldSum);

      if ($('#popup-cart').length) {
        $.fancybox.open({
          src  : '#popup-cart',
          type : 'inline',
        });
      }

      if (current_sum >= 3000 && basket_stores.oldSum < 3000) {
        $('#basket_stores_tabs a[data-delivery="8"]').removeClass('disabled');

        if (basket_stores.delivery == 8) {
          $('[data-entity="basket-checkout-button"]').removeClass('disabled');
        }

        msg = 'Вы можете оформить <a href="/order/?DELIVERY=8" style="color: #fff;">доставку лично в руки</a>';
        BX.UI.Notification.Center.notify({
          content: msg,
          position: "bottom-center"
        });

      }
      else if (current_sum < 3000 && (basket_stores.oldSum >= 3000 || basket_stores.oldSum == 0)) {
        $('#basket_stores_tabs [data-delivery="8"]').addClass('disabled');

        if (basket_stores.delivery == 8) {
          $('[data-entity="basket-checkout-button"]').addClass('disabled');
        }

        msg = 'Вы не можете оформить доставку лично в руки, т.к. стоимость заказа меньше 3 000 руб.';
        BX.UI.Notification.Center.notify({
          content: msg,
          position: "bottom-center"
        });
      }

      basket_stores.oldSum = current_sum;
    }
  }

};


$(document).ready(function () {



});