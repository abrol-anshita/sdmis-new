var TemplateController = (function ($) {
    return {
        editor: function () {
            var textMirror = CodeMirror.fromTextArea($('#editor').get(0), {
                lineWrapping: true,
                matchBrackets: true,
                mode: "text/html",
                indentUnit: 4,
                indentWithTabs: true,
            });

            setTimeout(function () {
                textMirror.refresh();
            }, 500);
        }
    };
}(jQuery));