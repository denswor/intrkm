function storeChangecity() {

  var currentCity = $('#amount_city').val();

  $('.basket_container table td, .basket_container table th').hide();
  $('.basket_container table td, .basket_container table th').filter('[data-city="all"], [data-city="'+ currentCity +'"]').show();

  return false;
}

