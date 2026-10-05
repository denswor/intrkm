/**
 * Created by ioannes on 15.08.14.
 */

$(document).ready(function() {
    $('#set_branch').live('click', function (e) {
        $.ajax({
            type: "GET",
            url: "/?LM_AUTO_BRANCH_ID="+ $("#branches_list").val(),
            success:function (html) {
                $("#sel_brances_block").replaceWith(html);
            },
            error:function (data) {
                alert("set branch error");
            }
        });
    })
});
