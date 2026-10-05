var ucenka = {

  url: '/include/ucenka.php',

  obPopupWin: null,
  id: null,
  cartUrl: '/catalog/utsenennye-tovary/order/',

  nameNode: null,
  buttonNode: null,

  add: function (id) {

    ucenka.id = id;
    ucenka.InitPopupWindow();
    var $arItem;

    if ($('.bx_item_detail[data-id="'+ id +'"]').length > 0) {
      $arItem = $('.bx_item_detail[data-id="'+ id +'"]');
    }
    else {
      $arItem = $('.bx_catalog_item[data-id="'+ id +'"]');
    }


    $.ajax({
      url: ucenka.url,
      type: 'POST',
      dataType: 'json',
      data: {
        action: 'add',
        id: id,
        sessid: BX.bitrix_sessid()
      },
      success: function(data){
        console.log(data)
        if (data.status == 'error')
        {
          alert(data.msg);
          return false;
        }
        else if (data.status == 'ok')
        {

        }
        $("#header_cart").load('/include/update_small_cart.php');
      }
    });

    var popupTitle = {
        content: BX.create('div', {
          style: {marginRight: '30px', whiteSpace: 'nowrap'},
          text: 'Товар добавлен в корзину'
        })
      };

    var popupContent;

    if ($arItem.find('.bx_item_title h1').length > 0) {
      var img = $arItem.find('.index-slider-list img').get(0);

      popupContent = '<div style="text-align: center;">' +
        '<div><img src=\''+ $(img).attr('src') +'\' style=\'height: 130px; width:auto;\'>' +
        '<p>'+ $arItem.find('.bx_item_title h1').text() +'</p>' +
        '</div>';
    }
    else if ($arItem.find('.bx_catalog_item_images').length > 0) {
      popupContent = '<div style="text-align: center;">' +
        '<div><div style=\'background: '+ $arItem.find('.bx_catalog_item_images').css('backgroundImage') +' no-repeat center center; background-size: contain; height: 130px;\'></div>' +
        '<p>'+ $arItem.find('.bx_catalog_item_title').text() +'</p>' +
        '</div>';
    }

    ucenka.obPopupWin.setTitleBar(popupTitle);
    ucenka.obPopupWin.setContent(popupContent);
    ucenka.obPopupWin.show();
    $('.popup-window-buttons .popup-window-button').removeClass('popup-window-button');

    return false;
  },

  remove: function () {

  },

  print: function () {

  },

  InitPopupWindow: function()
  {
    ucenka.obPopupWin = BX.PopupWindowManager.create('popup' + ucenka.id, null, {
      autoHide: false,
      offsetLeft: 0,
      offsetTop: 0,
      overlay : true,
      closeByEsc: true,
      titleBar: true,
      closeIcon: {top: '10px', right: '10px'},
      buttons: [
        new BX.PopupWindowButton({
          text: "Перейти в корзину",
          className: "btn btn-red",
          style: { marginRight: 15 },
          events: {click: function(){
              location.href=ucenka.cartUrl;
          }}
        }),
        new BX.PopupWindowButton({
          text: "Продолжить покупки",
          className: "btn btn-black",
          events: {click: function(){
              this.popupWindow.close();
            }}
        })
      ]
    });
  },

  timer: false,

  setQuantity: function (id, count, type) {

    var cnt = parseInt($('#QUANTITY_'+ id).val());
    if (isNaN(cnt)) {
      cnt = 1;
    }

    if (type === 'down') {
      cnt-= count;

      if (cnt < 1) {
        cnt = 1;
      }
    }
    else if (type === 'up') {
      cnt+= count;
    }

    $('#QUANTITY_'+ id).val(cnt);
    $('#QUANTITY_INPUT_'+ id).val(cnt);

    clearTimeout(ucenka.timer);
    ucenka.timer = setTimeout(function () {
      $('#ucenka_basket_form').submit();
    }, 1000);
  },

  updateQuantity: function (id, obj) {

    var cnt = parseInt($('#QUANTITY_INPUT_'+ id).val());
    if (isNaN(cnt)) {
      cnt = 1;
    }

    $('#QUANTITY_'+ id).val(cnt);
    $('#QUANTITY_INPUT_'+ id).val(cnt);

    clearTimeout(ucenka.timer);
    ucenka.timer = setTimeout(function () {
      $('#ucenka_basket_form').submit();
    }, 1000);
  }


};
