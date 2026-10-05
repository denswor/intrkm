var map_started = false;
top.BX.saleOrderAjax = { // bad solution, actually, a singleton at the page

  BXCallAllowed: false,

  options: {},
  indexCache: {},
  controls: {},

  modes: {},
  properties: {},

  filials: {},
  basketItems: {},
  currentBranch: '',
  branchSelect: '',
  branches_map: null,
  errorPickUp : '',

  SetFilials: function (cityId) {
    "use strict";
    /*top.BX.loadScript([
        '/bitrix/js/main/jquery/jquery-1.8.3.min.js',
        '/bitrix/templates/intercom2016/js/jquery.cookie.js',
        '/bitrix/templates/intercom2016/js/jquery.form.min.js'
    ]);*/

    $.cookie('BRANCH_CITY', cityId);
    console.log(BX.saleOrderAjax.buildStore)

    var html = '';
    var current_id = $.cookie('BRANCH_CITY_' + cityId);
    $.each(BX.saleOrderAjax.filials[cityId], function (filialID, arFilial) {
      html += '<option value="' + arFilial.NAME + '"' + (current_id == arFilial.NAME ? ' selected' : '') + '>' + arFilial.NAME + '</option>';
    });

    top.BX(top.BX.saleOrderAjax.branchSelect).innerHTML = html;

    $('#' + BX.saleOrderAjax.branchSelect).on('change', function () {
      $.cookie('BRANCH_CITY_' + cityId, $(this).val());
      BX.saleOrderAjax.checkFilialPayOnLine();
    });

    // Делаем карту
    ymaps.ready(function () {

      //console.log('yamaps started');

      if (true) {
        $('#branches_map').css('height', '300px'); //.html('');

        top.BX.saleOrderAjax.branches_map = new ymaps.Map("branches_map", {
          center: [55.009091695756, 61.560273472166],
          zoom: 7,
          controls: ["zoomControl", "fullscreenControl"]
        });
        map_started = true;
      } else {
        top.BX.saleOrderAjax.branches_map.geoObjects.removeAll();
      }
      $.each(top.BX.saleOrderAjax.filials[cityId], function (filialID, arFilial) {
        var Placemark = new ymaps.Placemark([arFilial.coord[0], arFilial.coord[1]], {hintContent: arFilial.NAME});
        Placemark.events.add('click', function () {
          $.cookie('BRANCH_CITY_' + cityId, arFilial.NAME);
          $('#' + top.BX.saleOrderAjax.branchSelect).val(arFilial.NAME);
        });
        top.BX.saleOrderAjax.branches_map.geoObjects.add(Placemark);
      });

      top.BX.saleOrderAjax.branches_map.setBounds(
        top.BX.saleOrderAjax.branches_map.geoObjects.getBounds(),
        {checkZoomRange: true}
      );
    });

    BX.saleOrderAjax.checkFilialPayOnLine();
  },

  checkFilialPayOnLine: function () {
    var cityId = $.cookie('BRANCH_CITY');
    var filialName = $('#' + BX.saleOrderAjax.branchSelect).val();
    var currentFilial = false;

    $.each(BX.saleOrderAjax.filials[cityId], function (id, filial) {
      if (filialName == filial.NAME) {
        currentFilial = filial;
      }
    });

    //console.log(this.basketItems);

    let available = true;
    if (currentFilial !== false) {
      let item_id = 0;
      let name = '';
      BX.saleOrderAjax.buildStore.map(product => {
        let count = 0;

        console.log(product)

        if(product.CAN_BUY) {
          count = parseInt(product.CAN_BUY);
        }

        if(product.AVAILABLE) {
          product.AVAILABLE.map(store => {
            // if(currentFilial.ID != "101988" && store.STORE && store.STORE.ID == "101988") {
            //   count += parseInt(store.COUNT);
            // } else 
            if(store.STORE && store.STORE.ID == currentFilial.ID) {
              count += parseInt(store.COUNT);
            }
          })
        } 
      
        if(!count) {
          available = false;
          item_id = product.PRODUCT_ID;
          name = product.NAME;
          BX.errorPickUp = `Товар <b>${name}</b> отсутствует в выбранном магазине, пожалуйста, выберите  другой магазин. Количество  товара в магазинах указано в таблице выше.`;

          $('#message-filial').html(`Товар <b>${name}</b> отсутствует в выбранном магазине, пожалуйста, выберите  другой магазин. Количество  товара в магазинах указано в таблице выше.`)
        }
      })

      if(available) {
        $('#message-filial').html("");
        BX.errorPickUp = "";
      } else {

      }
      console.log(currentFilial);
      console.log(BX.saleOrderAjax.buildStore);

      if (currentFilial.PROPERTY_NOT_PAY_ONLINE_ENUM_ID !== null) {
        console.log('запретить');

        if ($('#ID_PAY_SYSTEM_ID_28').length > 0) {
          var $pay = $('#ID_PAY_SYSTEM_ID_28');
          $pay.parents('.bx_block').hide();

          if ($('#ID_PAY_SYSTEM_ID_28').is(':checked')) {
            if ($('#ID_PAY_SYSTEM_ID_1').length > 0) {
              $('#ID_PAY_SYSTEM_ID_1').prop('checked', true);
              changePaySystem();
            } else {
              $.each($('input[name="PAY_SYSTEM_ID"]'), function (i, v) {
                if ($(v).parents('.bx_block').is(':visible')) {
                  $(v).prop('checked', true);
                  changePaySystem();
                }
              });
            }
          }
        }
      } else {
        console.log('разрешить');
        var $pay = $('#ID_PAY_SYSTEM_ID_28');
        $pay.parents('.bx_block').show();
      }
    }
  },

  checkConfirmOrder: function () {
    if(BX.errorPickUp) {
      $('#error_container').html(BX.errorPickUp);
      document.getElementById("error_container").scrollIntoView();
      return false;
    }
    if (intercom.errorPhones > 0) {
      $('#error_container').html('<div><font class="errortext">Укажите телефон в правильном формате</font></div>');

      top.BX.scrollToNode(top.BX('ORDER_FORM'));
      return false;
    }

    BX.showWait('order_form_div');

    $('#order_form_div .error_input').removeClass('error_input');

    $.ajax({
      url: window.location,
      type: 'POST',
      dataType: 'json',
      data: {
        orderAction: 'checkoutForm',
        form: $('#ORDER_FORM').serialize()
      },
      success: function (data) {

        BX.closeWait('order_form_div');

        if (data.status == 'error') {
          if (data.msg !== undefined) {
            alert(data.msg);
          } else if (data.errors !== undefined) {
            var html = '';
            $.each(data.errors, function (i, value) {
              $('#ORDER_PROP_' + value.ID).addClass('error_input');

              html += '<div><font class="errortext">Не заполнено обязательное поле &laquo;' + value.NAME + '&raquo;</font></div>';
            });

            $('#error_container').html(html);
          }
          top.BX.scrollToNode(top.BX('ORDER_FORM'));
          return false;
        } else if (data.status == 'ok')
        {
          var html = '<ul>';
          html += '<li>Способ доставки: <strong>' + data.delivery.NAME + '</strong></li>';
          html += '<li>Способ оплаты: <strong>' + data.payment.NAME + '</strong></li>';
          html += '</ul>';
          $('#order_params').html(html);

          var html = '<ul>';
          $.each(data.profile, function (i, value) {
            html += '<li>' + value.NAME + ': <strong>' + value.VALUE + '</strong></li>';
          });
          html += '</ul>';

          html += '<br><div><font class="errortext">Проверьте свои контактные данные. Это важная информация для получения заказа.</font></div>';

          $('#order_delivery').html(html);

          $('#order_step_3').show();
          $('#order_step_2').hide();

          $('.cart_steps_container ul li.current').removeClass('current').addClass('selected');
          $('.cart_steps_container ul li:nth-child(3)').addClass('current');

          top.BX.scrollToNode(top.BX('order_step_3'));
        }
      }
    });

    return false;
  },

  changeOrderData: function () {

    $('#order_step_3').hide();
    $('#order_step_2').show();

    $('.cart_steps_container ul li:nth-child(2)').addClass('current').removeClass('selected');
    $('.cart_steps_container ul li:nth-child(3)').removeClass('current');

    top.BX.scrollToNode(top.BX('page-wrapper'));

    return false;
  },

  // called once, on component load
  init: function (options) {

    var ctx = this;
    this.options = options;

    window.submitFormProxy = BX.proxy(function () {
      ctx.submitFormProxy.apply(ctx, arguments);
    }, this);

    BX(function () {
      ctx.initDeferredControl();
    });
    BX(function () {
      ctx.BXCallAllowed = true; // unlock form refresher
    });

    this.controls.scope = BX('bx-soa-order');

    // user presses "add location" when he cannot find location in popup mode
    BX.bindDelegate(this.controls.scope, 'click', {className: '-bx-popup-set-mode-add-loc'}, function () {

      var input = BX.create('input', {
        attrs: {
          type: 'hidden',
          name: 'PERMANENT_MODE_STEPS',
          value: '1'
        }
      });

      BX.prepend(input, BX('bx-soa-order'));

      ctx.BXCallAllowed = false;
      BX.Sale.OrderAjaxComponent.sendRequest();
    });

    window.intercom.initPhoneMask($('#ORDER_PROP_70'));
    window.intercom.initPhoneMask($('#ORDER_PROP_85'));
  },

  cleanUp: function () {

    for (var k in this.properties) {
      if (this.properties.hasOwnProperty(k)) {
        if (typeof this.properties[k].input != 'undefined') {
          BX.unbindAll(this.properties[k].input);
          this.properties[k].input = null;
        }

        if (typeof this.properties[k].control != 'undefined')
          BX.unbindAll(this.properties[k].control);
      }
    }

    this.properties = {};
  },

  addPropertyDesc: function (desc) {
    this.properties[desc.id] = desc.attributes;
    this.properties[desc.id].id = desc.id;
  },

  // called each time form refreshes
  initDeferredControl: function () {
    var ctx = this,
      k,
      row,
      input,
      locPropId,
      m,
      control,
      code,
      townInputFlag,
      adapter;

    // first, init all controls
    if (typeof window.BX.locationsDeferred != 'undefined') {

      this.BXCallAllowed = false;

      for (k in window.BX.locationsDeferred) {

        window.BX.locationsDeferred[k].call(this);
        window.BX.locationsDeferred[k] = null;
        delete (window.BX.locationsDeferred[k]);

        this.properties[k].control = window.BX.locationSelectors[k];
        delete (window.BX.locationSelectors[k]);
      }
    }

    for (k in this.properties) {

      // zip input handling
      if (this.properties[k].isZip) {
        row = this.controls.scope.querySelector('[data-property-id-row="' + k + '"]');
        if (BX.type.isElementNode(row)) {

          input = row.querySelector('input[type="text"]');
          if (BX.type.isElementNode(input)) {
            this.properties[k].input = input;

            // set value for the first "location" property met
            locPropId = false;
            for (m in this.properties) {
              if (this.properties[m].type == 'LOCATION') {
                locPropId = m;
                break;
              }
            }

            if (locPropId !== false) {
              BX.bindDebouncedChange(input, function (value) {

                input = null;
                row = null;

                if (BX.type.isNotEmptyString(value) && /^\s*\d+\s*$/.test(value) && value.length > 3) {

                  ctx.getLocationByZip(value, function (locationId) {
                    ctx.properties[locPropId].control.setValueByLocationId(locationId);
                  }, function () {
                    try {
                      ctx.properties[locPropId].control.clearSelected(locationId);
                    } catch (e) {
                    }
                  });
                }
              });
            }
          }
        }
      }

      // location handling, town property, etc...
      if (this.properties[k].type == 'LOCATION') {

        if (typeof this.properties[k].control != 'undefined') {

          control = this.properties[k].control; // reference to sale.location.selector.*
          code = control.getSysCode();

          // we have town property (alternative location)
          if (typeof this.properties[k].altLocationPropId != 'undefined') {
            if (code == 'sls') // for sale.location.selector.search
            {
              // replace default boring "nothing found" label for popup with "-bx-popup-set-mode-add-loc" inside
              control.replaceTemplate('nothing-found', this.options.messages.notFoundPrompt);
            }

            if (code == 'slst')  // for sale.location.selector.steps
            {
              (function (k, control) {

                // control can have "select other location" option
                control.setOption('pseudoValues', ['other']);

                // insert "other location" option to popup
                control.bindEvent('control-before-display-page', function (adapter) {

                  control = null;

                  var parentValue = adapter.getParentValue();

                  // you can choose "other" location only if parentNode is not root and is selectable
                  if (parentValue == this.getOption('rootNodeValue') || !this.checkCanSelectItem(parentValue))
                    return;

                  var controlInApater = adapter.getControl();

                  if (typeof controlInApater.vars.cache.nodes['other'] == 'undefined') {
                    controlInApater.fillCache([{
                      CODE: 'other',
                      DISPLAY: ctx.options.messages.otherLocation,
                      IS_PARENT: false,
                      VALUE: 'other'
                    }], {
                      modifyOrigin: true,
                      modifyOriginPosition: 'prepend'
                    });
                  }
                });

                townInputFlag = BX('LOCATION_ALT_PROP_DISPLAY_MANUAL[' + parseInt(k) + ']');

                control.bindEvent('after-select-real-value', function () {

                  // some location chosen
                  if (BX.type.isDomNode(townInputFlag))
                    townInputFlag.value = '0';
                });
                control.bindEvent('after-select-pseudo-value', function () {

                  // option "other location" chosen
                  if (BX.type.isDomNode(townInputFlag))
                    townInputFlag.value = '1';
                });

                // when user click at default location or call .setValueByLocation*()
                control.bindEvent('before-set-value', function () {
                  if (BX.type.isDomNode(townInputFlag))
                    townInputFlag.value = '0';
                });

                // restore "other location" label on the last control
                if (BX.type.isDomNode(townInputFlag) && townInputFlag.value == '1') {

                  // a little hack: set "other location" text display
                  adapter = control.getAdapterAtPosition(control.getStackSize() - 1);

                  if (typeof adapter != 'undefined' && adapter !== null)
                    adapter.setValuePair('other', ctx.options.messages.otherLocation);
                }

              })(k, control);
            }
          }
        }
      }
    }

    this.BXCallAllowed = true;

    //set location initialized flag and refresh region & property actual content
    if (BX.Sale.OrderAjaxComponent)
      BX.Sale.OrderAjaxComponent.locationsCompletion();
  },

  checkMode: function (propId, mode) {

    //if(typeof this.modes[propId] == 'undefined')
    //	this.modes[propId] = {};

    //if(typeof this.modes[propId] != 'undefined' && this.modes[propId][mode])
    //	return true;

    if (mode == 'altLocationChoosen') {

      if (this.checkAbility(propId, 'canHaveAltLocation')) {

        var input = this.getInputByPropId(this.properties[propId].altLocationPropId);
        var altPropId = this.properties[propId].altLocationPropId;

        if (input !== false && input.value.length > 0 && !input.disabled && this.properties[altPropId].valueSource != 'default') {

          //this.modes[propId][mode] = true;
          return true;
        }
      }
    }

    return false;
  },

  checkAbility: function (propId, ability) {
    if (typeof this.properties[propId] == 'undefined')
      this.properties[propId] = {};

    if (typeof this.properties[propId].abilities == 'undefined')
      this.properties[propId].abilities = {};

    if (typeof this.properties[propId].abilities != 'undefined' && this.properties[propId].abilities[ability])
      return true;

    if (ability == 'canHaveAltLocation') {

      if (this.properties[propId].type == 'LOCATION') {

        // try to find corresponding alternate location prop
        if (typeof this.properties[propId].altLocationPropId != 'undefined' && typeof this.properties[this.properties[propId].altLocationPropId]) {

          var altLocPropId = this.properties[propId].altLocationPropId;

          if (typeof this.properties[propId].control != 'undefined' && this.properties[propId].control.getSysCode() == 'slst') {

            if (this.getInputByPropId(altLocPropId) !== false) {
              this.properties[propId].abilities[ability] = true;
              return true;
            }
          }
        }
      }

    }

    return false;
  },

  getInputByPropId: function (propId) {
    if (typeof this.properties[propId].input != 'undefined')
      return this.properties[propId].input;

    var row = this.getRowByPropId(propId);
    if (BX.type.isElementNode(row)) {
      var input = row.querySelector('input[type="text"]');
      if (BX.type.isElementNode(input)) {
        this.properties[propId].input = input;
        return input;
      }
    }

    return false;
  },

  getRowByPropId: function (propId) {

    if (typeof this.properties[propId].row != 'undefined')
      return this.properties[propId].row;

    var row = this.controls.scope.querySelector('[data-property-id-row="' + propId + '"]');
    if (BX.type.isElementNode(row)) {
      this.properties[propId].row = row;
      return row;
    }

    return false;
  },

  getAltLocPropByRealLocProp: function (propId) {
    if (typeof this.properties[propId].altLocationPropId != 'undefined')
      return this.properties[this.properties[propId].altLocationPropId];

    return false;
  },

  toggleProperty: function (propId, way, dontModifyRow) {

    var prop = this.properties[propId];

    if (typeof prop.row == 'undefined')
      prop.row = this.getRowByPropId(propId);

    if (typeof prop.input == 'undefined')
      prop.input = this.getInputByPropId(propId);

    if (!way) {
      if (!dontModifyRow)
        BX.hide(prop.row);
      prop.input.disabled = true;
    } else {
      if (!dontModifyRow)
        BX.show(prop.row);
      prop.input.disabled = false;
    }
  },

  submitFormProxy: function (item, control) {
    var propId = false;
    for (var k in this.properties) {
      if (typeof this.properties[k].control != 'undefined' && this.properties[k].control == control) {
        propId = k;
        break;
      }
    }

    // turning LOCATION_ALT_PROP_DISPLAY_MANUAL on\off

    if (item != 'other') {

      if (this.BXCallAllowed) {

        this.BXCallAllowed = false;
        submitForm();
      }

    }
  },

  getPreviousAdapterSelectedNode: function (control, adapter) {

    var index = adapter.getIndex();
    var prevAdapter = control.getAdapterAtPosition(index - 1);

    if (typeof prevAdapter !== 'undefined' && prevAdapter != null) {
      var prevValue = prevAdapter.getControl().getValue();

      if (typeof prevValue != 'undefined') {
        var node = control.getNodeByValue(prevValue);

        if (typeof node != 'undefined')
          return node;

        return false;
      }
    }

    return false;
  },
  getLocationByZip: function (value, successCallback, notFoundCallback) {
    if (typeof this.indexCache[value] != 'undefined') {
      successCallback.apply(this, [this.indexCache[value]]);
      return;
    }

    ShowWaitWindow();

    var ctx = this;

    BX.ajax({

      url: this.options.source,
      method: 'post',
      dataType: 'json',
      async: true,
      processData: true,
      emulateOnload: true,
      start: true,
      data: {'ACT': 'GET_LOC_BY_ZIP', 'ZIP': value},
      //cache: true,
      onsuccess: function (result) {

        CloseWaitWindow();
        if (result.result) {

          ctx.indexCache[value] = result.data.ID;

          successCallback.apply(ctx, [result.data.ID]);

        } else
          notFoundCallback.call(ctx);

      },
      onfailure: function (type, e) {

        CloseWaitWindow();
        // on error do nothing
      }

    });
  }

}