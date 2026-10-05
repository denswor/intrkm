$(document).ready(function() {
    $('#lm-auto-branches-select-id').change(function() {
        $('#lm-auto-branches-form-id').submit();
    });

    $('#lm-auto-branches-manager-cabinet .add').click(function() {
        var container = $(this).closest('.value').children('.fields-' + $(this).attr('rel')).first();
        var clone = $(container).children('.item').first().clone();
        
        clone.children().each(function() { $(this).val(''); });
        container.append(clone);
    });
});
