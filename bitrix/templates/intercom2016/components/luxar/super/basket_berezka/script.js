var berezka = {

  ajaxUrl: '',
  ajaxTimer: false,

  products: {},

  init: function () {
    $(document).on('click', '.basket-item-amount-btn-plus, .basket-item-amount-btn-minus', function () {

      var $item = $(this).closest('.basket-items-list-item-container'),
        id = $item.data('id'),
        count = parseInt($('#basket-item-quantity-'+ id).val());

      if (isNaN(count)) {
        count = 1;
      }

      if ($(this).hasClass('basket-item-amount-btn-plus')) {
        count++;
      }
      else {
        count--;
      }

      if (count === 1) {
        $('#basket-item-'+ id +' .basket-item-amount-btn-minus').addClass('disabled');
      }
      else {
        $('#basket-item-'+ id +' .basket-item-amount-btn-minus').removeClass('disabled');
      }

      $('#basket-item-quantity-'+ id).val(count);

      berezka.setRequestTimer();

      return false;
    });

    $(document).on('keyup change', '.basket-item-amount-filed', function () {
      var $item = $(this).closest('.basket-items-list-item-container'),
        id = $item.data('id'),
        count = parseInt($('#basket-item-quantity-'+ id).val());

      if (isNaN(count)) {
        count = 1;
      }

      if (count === 1) {
        $('#basket-item-'+ id +' .basket-item-amount-btn-minus').addClass('disabled');
      }
      else {
        $('#basket-item-'+ id +' .basket-item-amount-btn-minus').removeClass('disabled');
      }

      $('#basket-item-quantity-'+ id).val(count);

      berezka.setRequestTimer();

      return false;
    });

    $(document).on('click', '.basket-item-actions-remove', function () {

      if (!confirm('Вы действительно хотите удалить данный товар из корзины?')) return false;

      var $item = $(this).closest('.basket-items-list-item-container'),
        id = $item.data('id');

      $item.remove();

      delete berezka.products[id];

      berezka.delete(id);

      return false;
    });
    $(document).on('click', '.basket-checkout-block.basket-checkout-block-btn button', function () {
      berezka.doOrder();
      return false;
    });


  },

  calc: function () {
    var sum = 0;
    var linkParams = [];
    $.each($('.basket-items-list-item-container'), function (i, item) {

      var id = $(item).data('id'),
        count = parseInt($(item).find('.basket-item-amount-filed').val());

      if (isNaN(count)) {
        count = 1;
        $(item).find('.basket-item-amount-filed').val(count);
      }

      berezka.products[id].QUANTITY = count;

      var sumItem = berezka.products[id].PRICE * count;

      sum+= sumItem;

      linkParams.push(berezka.products[id].PRODUCT.PROPERTY_ID_VALUE +'*'+ berezka.products[id].QUANTITY +'*'+ berezka.products[id].PRICE);

      $('#basket-item-sum-price-'+ id).html(BX.util.number_format(sumItem, 0, '', '&nbsp;') +' <span>руб</span>');

    });

    $('[data-entity="basket-total-price"]').html(BX.util.number_format(sum, 0, '', '&nbsp;') +' <span>руб</span>');

    $('.basket-checkout-section [name="artlist"]').val(linkParams.join('~'));
  },

  setRequestTimer: function () {
    clearTimeout(berezka.ajaxTimer);

    berezka.calc();

    berezka.ajaxTimer = setTimeout(function () {
      berezka.sendRequest();
    }, 1000);
  },

  sendRequest: function () {

    var products = berezka.products;

    $.ajax({
      url: berezka.ajaxUrl,
      method: 'post',
      dataType: 'json',
      data: {
        action: 'updateCart',
        products: berezka.products,
        sessid: BX.bitrix_sessid()
      },
      success: function (data) {
        console.log(data);
      }
    });
  },

  delete: function (id) {

    berezka.calc();

    $.ajax({
      url: berezka.ajaxUrl,
      method: 'post',
      dataType: 'json',
      data: {
        action: 'delete',
        id: id,
        sessid: BX.bitrix_sessid()
      },
      success: function (data) {
        console.log(data);

        BX.onCustomEvent('OnBasketChange');
      }
    });
  },


  doOrder: function (id) {

    $.ajax({
      url: berezka.ajaxUrl,
      method: 'post',
      dataType: 'json',
      data: {
        action: 'doOrder',
        products: berezka.products,
        sessid: BX.bitrix_sessid()
      },
      success: function (data) {
        console.log(data);
        if (data.status == 'ok') {
          window.location.href = data.result.cartlink;
        }
        else {
          alert(data.msg);
        }


      }
    });
  },

  submitCart: function () {

    /*var artList = [];

    $.each(berezka.products, function (i, item){
      artList.push({
        art: item.PRODUCT.PROPERTY_ID_VALUE,
        cnt: item.QUANTITY,
        price: item.PRICE
      });
    });

    $.ajax({
      url: 'https://torgeat.ru/data/eatcart',
      method: 'post',
      dataType: 'json',
      data: {
        seller: 'komusrazvitie',
        artlist: artList
      },
      success: function (data) {
        console.log(data);
      }
    });*/
  }

};

$(document).ready(function () {
  berezka.init();
});