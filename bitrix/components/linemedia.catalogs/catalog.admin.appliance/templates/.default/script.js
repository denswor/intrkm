var json_process = false;
var brands_loaded = false;

$(document).ready(function() {

    //TODO: deferred objects - http://habrahabr.ru/post/113073/

    $(".reload_brands").live('change', function() {
        brands_loaded = false;
        loadBrands();
    });

    $("#reload_brands").live('click', function() {
        brands_loaded = false;
        loadBrands();
    });

    $(".brand_item").live('click', function(e) {

        e.preventDefault();

        var sign = $(this).closest('li').find(".op-sign");
        var checkbox = $(this).closest('li').find("input");

        if(sign.text().indexOf('+') != -1) {
            loadModels(checkbox.val());
            sign.text("[-]");
            $(this).closest('li').find("label").css("font-weight", "bold");
        } else {
            removeModels(checkbox.val());
            sign.text("[+]");
            $(this).closest('li').find("label").css("font-weight", "normal");
        }
    });

    $(".model_item").live('click', function(e) {

        e.preventDefault();

        var sign = $(this).closest('li').find(".op-sign");
        var checkbox = $(this).closest('li').find("input");

        if(sign.text().indexOf('+') != -1) {
            loadModifications(checkbox.val());
            sign.text("[-]");
            $(this).closest('li').find("label").css("font-weight", "bold");
            checkModel(checkbox.val(), checkbox.is(":checked"));
        } else {
            removeModifications(checkbox.val());
            sign.text("[+]");
            $(this).closest('li').find("label").css("font-weight", "normal");
        }

    });

    $(".cb_brand").live('click', function(e) {
        unsetCheckboxIndeterminate($(this));
        checkBrand($(this).val(), $(this).is(":checked"));
    });

    $(".cb_model").live('click', function(e) {
        unsetCheckboxIndeterminate($(this));
        checkModel($(this).val(), $(this).is(":checked"));
    });

    $(".cb_modification").live('click', function(e) {
        checkModification($(this).val(), $(this).is(":checked"));
    });

    $("#brand_find").keyup(function() {
        brandFilter($(this).val());
    });

    $("#model_find").keyup(function() {
        modelFilter($(this).val());
    });

    $("#modification_find").keyup(function() {
        modificationFilter($(this).val());
    });

    $( document ).ajaxStart(function() {
        $('.lm-admin-page-loading').show();
    });

    $( document).ajaxComplete(function() {
        $('.lm-admin-page-loading').hide();
    });

    setAppliance().then(function() {
        loadBrands();
    });

    //loadBrands();

    //save appliance
    $("form:first").on('submit', function(e) {

        if($("#brand_list input").length) {

            $("#brand_list input").each(function() {
                if($(this).is(":checked")) {
                    var save_val = $(this).val();
                    $("#appl_save").append('<input type="hidden" name="apl[]" value="' + save_val + '" />');
                }
            });
            $("#model_list input").each(function() {
                if($(this).is(":checked")) {
                    var save_val = $(this).data('brand') + '-' + $(this).val();
                    $("#appl_save").append('<input type="hidden" name="apl[]" value="' + save_val + '" />');
                }
            });
            $("#modification_list input").each(function() {
                if($(this).is(":checked")) {
                    var save_val = $(this).data('brand') + '-' + $(this).data('model') + '-' + $(this).val();
                    $("#appl_save").append('<input type="hidden" name="apl[]" value="' + save_val + '" />');
                }
            });
        }
    });

//    $('#get-appliance-btn').click(function() {
//
//        var article = $('#get-appliance-article').val();
//        var brand_title = $('#get-appliance-brand').val();
//        var id = $("input[name=ID]").val();
//        var code = $("input[name=CODE]").val();
//
//        $('#get-appliance-btn').prop('disabled', 'disabled');
//
//        $.ajax({
//            'url': '/bitrix/admin/linemedia.catalogs_ajax.php?action=get-appliance-by-article',
//            'data': {'article':article, 'brand_title':brand_title, 'element_id': id, 'code': code},
//            'type': 'post',
//            'success': function(response) {
//                if(response == 'OK') {
//                    setAppliance();
//                } else {
//                    alert(response);
//                }
//                $('#get-appliance-btn').prop('disabled', false);
//            }
//        });
//    });
});

function loadBrands() {

    if(brands_loaded) return $.Deferred().resolve().promise();

    // get brands, return deferred.promise
    return $.ajax({
        dataType: "json",
        url: '/bitrix/components/linemedia.catalogs/catalog.admin.appliance/ajax.php',
        data: {
            type: 'BRAND',
            //gearbox: $("#gearbox").val(),
            year_start: $("#year_start").val(),
            year_end: $("#year_end").val(),
            //car_drive_type: $("#car_drive_type").val(),
            body: $("#car_body_type").val(),
            fuel: $("#car_engine_type").val()
        },
        async: false,
        success: function(data) {

            addBrands(data);
        }
    });
}

function addBrands(data) {

    var container = $("#brand_list");
    container.html('');

    if(data != undefined) {
        var adclass;
        $.each( data, function( key, val ) {
            adclass = (adclass == ' class="dark"' ? '' : ' class="dark"');

            if(!container.find("#brand-" + val.permanent_id).length)
                container.append('<li' + adclass + '><input class="cb_brand adm-designed-checkbox" id="brand-' + val.permanent_id + '" type="checkbox" name="brand[]" value="' + val.permanent_id + '" data-title="' + val.title + '" data-loaded="false"><label class="adm-designed-checkbox-label" for="brand-' + val.permanent_id + '"></label><label class="cb_text_label" for="brand-' + val.permanent_id + '">' + val.title + '</label><a class="op-sign brand_item" id="brand-op-' + val.permanent_id + '" href="#">[+]</a></li>');
        });
        console.log('brands loaded');
    }

    $("#model_list").html('');
    $("#modification_list").html('');

    brands_loaded = true;
}

function loadModels(brand) {

    // если уже загружено - просто включаем видимость
    if($("#brand-" + brand).data('loaded') == 'true') {

        $("#model_list li").each(function() {
            if($(this).find("input").data("brand") == brand) {
                var id = $(this).find("input").val();
                //removeModifications(id);
                $(this).show();
            }
        });
        console.log('Models (for brand='+brand+') return resolved');
        return $.Deferred().resolve().promise();
    }

    // get models, return deferred.promise
    return $.ajax({
        dataType: "json",
        url: '/bitrix/components/linemedia.catalogs/catalog.admin.appliance/ajax.php',
        data: {
            type: 'MODEL',
            //gearbox: $("#gearbox").val(),
            year_start: $("#year_start").val(),
            year_end: $("#year_end").val(),
            //car_drive_type: $("#car_drive_type").val(),
            body: $("#car_body_type").val(),
            fuel: $("#car_engine_type").val(),
            brands: brand
        },
        async: false,
        success: function(data) {

            addModels(data, brand);
        }
    });
}

function addModels(data, brand) {

    var container = $("#model_list");

    if(data != undefined) {

        var adclass;
        $.each( data, function( key, val ) {
            adclass = (adclass == ' class="dark"' ? '' : ' class="dark"');
            var brand = getBrandById(val.parent_id);

            if(!container.find("#model-" + val.permanent_id).length)
                container.append('<li' + adclass + '><input class="cb_model adm-designed-checkbox" id="model-' + val.permanent_id + '" type="checkbox" name="model[]" value="' + val.permanent_id + '" data-brand="' + val.parent_id + '" data-title="' + val.title + '" data-loaded="false"><label class="adm-designed-checkbox-label" for="model-' + val.permanent_id + '"></label><label class="cb_text_label" for="model-' + val.permanent_id + '">' + brand + ' ' + val.title + '</label><a class="op-sign model_item" id="model-op-' + val.permanent_id + '" href="#">[+]</a></li>');
        });
        checkBrand(brand, $("#brand-" + brand).is(":checked"));
        $("#brand-" + brand).data('loaded', 'true');
        console.log('Models (for brand='+brand+') loaded');
    }
}

function removeModels(brand) {

    $("#model_list li").each(function() {
        if($(this).find("input").data("brand") == brand) {
            var id = $(this).find("input").val();
            removeModifications(id);
            $(this).hide();
        }
    });
}

function loadModifications(model) {

    // если уже загружено - просто включаем видимость
    if($("#model-" + model).data('loaded') == 'true') {
        $("#modification_list li").each(function() {
            if($(this).find("input").data("model") == model) {
                $(this).show();
            }
        });
        console.log('Modifications (for model='+model+') return resolved');
        return $.Deferred().resolve().promise();
    }

    // get modifications, return deferred.promise
    return  $.ajax({
        dataType: "json",
        url: '/bitrix/components/linemedia.catalogs/catalog.admin.appliance/ajax.php',
        data: {
            type: 'MODIFICATION',
            //gearbox: $("#gearbox").val(),
            year_start: $("#year_start").val(),
            year_end: $("#year_end").val(),
            //car_drive_type: $("#car_drive_type").val(),
            body: $("#car_body_type").val(),
            fuel: $("#car_engine_type").val(),
            models: model
        },
        success: function(data) {

            addModifications(data, model);
        }
    });
}

function addModifications(data, model) {

    var container = $("#modification_list");
    //container.html('');

    if(data != undefined) {

        var adclass;
        $.each( data, function( key, val ) {
            adclass = (adclass == ' class="dark"' ? '' : ' class="dark"');
            var model = getModelById(val.parent_id);
            var brand_id = getBrandByModel(val.parent_id);
            var brand = getBrandById(brand_id);

            if(!container.find("#modification-" + val.permanent_id).length)
                container.append('<li' + adclass + '><input class="cb_modification adm-designed-checkbox" id="modification-' + val.permanent_id + '" type="checkbox" name="modification[]" value="' + val.permanent_id + '" data-model="' + val.parent_id + '" data-brand="' + brand_id + '" data-title="' + val.title + '"><label class="adm-designed-checkbox-label" for="modification-' + val.permanent_id + '"></label><label class="cb_text_label" for="modification-' + val.permanent_id + '">' + brand + ' ' + model + ' ' + val.title + '</label></li>');
        });
        checkModel(model, $("#model-" + model).is(":checked"));
        $("#model-" + model).data('loaded', 'true');
        console.log('Modifications (for model='+model+') loaded');
    }
}

function removeModifications(model) {

    $("#modification_list li").each(function() {
        if($(this).find("input").data("model") == model) {
            $(this).hide();
        }
    });
}

function getBrandById(id) {
    return $("#brand-" + id).data("title");
}

function getModelById(id) {
    return $("#model-" + id).data("title");
}

function getBrandByModel(id) {
    return $("#model-" + id).data("brand");
}

function brandFilter(word) {

    word = word.trim();
    word = word.replace('.', '\\.');

    if(word != undefined && word.length > 0) {

        var regexp = new RegExp(word,"gi");

        $("#brand_list li").each(function() {
            if(!regexp.test($(this).find("label").text()) && $(this).find("label").text().toLowerCase() != word) {
                if(!$(this).find("input").is(":checked")) {
                    $(this).hide();
                }
            } else {
                $(this).show();
            }
        });
    } else {
        $("#brand_list li").show();
    }
}

function modelFilter(word) {

    word = word.trim();
    word = word.replace('.', '\\.');

    if(word != undefined && word.length > 0) {

        var regexp = new RegExp(word,"gi");

        $("#model_list li").each(function() {
            if(!regexp.test($(this).find("label").text()) && $(this).find("label").text().toLowerCase() != word) {
                if(!$(this).find("input").is(":checked")) {
                    $(this).hide();
                }
            } else {
                $(this).show();
            }
        });
    } else {
        $("#model_list li").show();
    }
}

function modificationFilter(word) {

    word = word.trim();
    word = word.replace('.', '\\.');

    if(word != undefined && word.length > 0) {

        var regexp = new RegExp(word,"gi");

        $("#modification_list li").each(function() {
            if(!regexp.test($(this).find("label").text()) && $(this).find("label").text().toLowerCase() != word) {
                if(!$(this).find("input").is(":checked")) {
                    $(this).hide();
                }
            } else {
                $(this).show();
            }
        });
    } else {
        $("#modification_list li").show();
    }
}

function checkBrand(brand, checked) {

    $("#model_list li").each(function() {

        var cb = $(this).find("input");
        if(cb.data("brand") == brand) {

            var model = cb.val();
            cb.prop("checked", checked);

            checkModel(model, checked, true);
        }
    });
}

function checkModel(model, checked, skip_check_parent) {

    // check brand status
    if(!skip_check_parent) {

        var all_checked = true;
        var all_unchecked = true;
        $("#model_list li").each(function() {
            var cb = $(this).find("input");
            if(cb.is(":checked")) {
                all_unchecked = false;
            } else {
                all_checked = false;
            }
        });
        var cb_model = $("#model_list input[value=" + model + "]");
        var brand = cb_model.data("brand");
        var cb_brand = $("#brand_list input[value=" + brand + "]");
        if(all_checked) {
            cb_brand.prop({checked: true, indeterminate: false});
            unsetCheckboxIndeterminate(cb_brand);
        } else if(all_unchecked) {
            cb_brand.prop({checked: false, indeterminate: false});
            unsetCheckboxIndeterminate(cb_brand);
        } else {
            cb_brand.prop({checked: false, indeterminate: true});
            setCheckboxIndeterminate(cb_brand);
        }
    }

    // check or uncheck all
    $("#modification_list li").each(function() {
        var cb = $(this).find("input");
        if(cb.data("model") == model) {
            cb.prop("checked", checked);
        }
    });
}

function checkModification(modification, checked, skip_check_parent) {

    // check model status

    var all_checked = true;
    var all_unchecked = true;
    $("#modification_list li").each(function() {
        var cb = $(this).find("input");
        if(cb.is(":checked")) {
            all_unchecked = false;
        } else {
            all_checked = false;
        }
    });
    var cb_modification = $("#modification_list input[value=" + modification + "]");
    var model = cb_modification.data("model");
    var cb_model = $("#model_list input[value=" + model + "]");
    if(all_checked) {
        cb_model.prop({checked: true, indeterminate: false});
        unsetCheckboxIndeterminate(cb_model);
    } else if(all_unchecked) {
        cb_model.prop({checked: false, indeterminate: false});
        unsetCheckboxIndeterminate(cb_model);
    } else {
        cb_model.prop({checked: false, indeterminate: true});
        setCheckboxIndeterminate(cb_model);
        var brand_id = cb_model.data("brand");
        cb_brand = $("#brand_list input[value=" + brand_id + "]");
        cb_brand.prop({checked: false, indeterminate: true});
        setCheckboxIndeterminate(cb_brand);
    }
}

function setCheckboxIndeterminate(cb) {
    cb.addClass("indeterminate");
    var id = cb.attr("id");
    cb.closest("li").find("label.adm-designed-checkbox-label[for=" + id + "]").addClass("indeterminate");
}

function unsetCheckboxIndeterminate(cb) {
    cb.removeClass("indeterminate");
    var id = cb.attr("id");
    cb.closest("li").find("label.adm-designed-checkbox-label[for=" + id + "]").removeClass("indeterminate");
}

function setAppliance() {

    return $.ajax({
        dataType: "json",
        url: '/bitrix/components/linemedia.catalogs/catalog.admin.appliance/ajax.php',
        data: {
            type: 'APPLIANCE',
            code: $("input[name=CODE]").val(),
            id: $("input[name=ID]").val()
        },
        async: false,
        success: function(data) {

            if(data != undefined && data['data'] != undefined) {

                if(data['data']['brand'] != undefined) {
                    addBrands(data['data']['brand']);
                }
                if(data['data']['model'] != undefined) {
                    $.each( data['data']['model'], function( key, val ) {
                        addModels(val, key);
                    });
                    //addModels(data['data']['model']);
                }
                if(data['data']['modification'] != undefined) {
                    $.each( data['data']['modification'], function( key, val ) {
                        addModifications(val, key);
                    });
                    //addModifications(data['data']['modification']);
                }

                $("#modification_list input[type=checkbox]").prop("checked", false);
                $("#model_list input[type=checkbox]").prop("checked", false);
                $("#brand_list input[type=checkbox]").prop("checked", false);

                for(key in data['modification']) {
                    var row = data['modification'][key];
                    $("#modification_list input[value=" + row.modification_id + "]").prop("checked", true);
                    console.log('check modification=' + row.modification_id);
                    checkModification(row.modification_id, true);
                }
                for(key in data['model']) {
                    var row = data['model'][key];
                    var cb_model = $("#model_list input[value=" + row.model_id + "]");
                    unsetCheckboxIndeterminate(cb_model);
                    cb_model.prop('checked', true);
                    console.log('check model=' + row.model_id);
                    checkModel(row.model_id, true);
                }
                for(key in data['brand']) {
                    var row = data['brand'][key];
                    var cb_brand = $("#brand_list input[value=" + row.brand_id + "]");
                    unsetCheckboxIndeterminate(cb_brand);
                    cb_brand.prop('checked', true);
                    console.log('check brand=' + row.brand_id);
                    checkBrand(row.brand_id, true);
                }
            }
        }
    });
}


