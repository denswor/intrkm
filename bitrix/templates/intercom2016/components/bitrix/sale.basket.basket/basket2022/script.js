var obPopupCheckoutWindow;

function openCheckoutWindow() {
  obPopupCheckoutWindow = BX.PopupWindowManager.create('basketCurrentStore', null, {
    autoHide: false,
    offsetLeft: 0,
    offsetTop: 0,
    overlay : true,
    closeByEsc: true,
    titleBar: true,
    closeIcon: {top: '10px', right: '10px'}
  });

  obPopupCheckoutWindow.setTitleBar({
    content: BX.create('div', {
      style: { marginRight: '30px', whiteSpace: 'nowrap' },
      text: 'Выбран магазин'
    })
  });

  obPopupCheckoutWindow.setContent(BX('checkout_content'));
  obPopupCheckoutWindow.show();
}

function closeCheckoutWindow() {
  obPopupCheckoutWindow.close();
  $('body, html').animate( { scrollTop: $('.basket_stores__container').offset().top }, 500 );
}

