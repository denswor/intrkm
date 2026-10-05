document.addEventListener("DOMContentLoaded", function() {

    var elementID = new URLSearchParams(window.location.search).get('ID');
    var iblockID = new URLSearchParams(window.location.search).get('IBLOCK_ID');

    // Проверка ID инфоблока и элемента
    if (elementID === '458354' && iblockID === '105') {
        // Предполагается, что атрибут name у поля свойства FILE имеет уникальное значение, например, PROPERTY_FILE
        var targetRow = document.getElementById('tr_PROPERTY_1131');
        if (targetRow) {
            targetRow.style.display = 'none';
        }
    }
    if (elementID === '458352' && iblockID === '105') {
        // Предполагается, что атрибут name у поля свойства FILE имеет уникальное значение, например, PROPERTY_FILE
        var targetRow = document.getElementById('tr_PROPERTY_1132');
        if (targetRow) {
            targetRow.style.display = 'none';
        }
    }
});