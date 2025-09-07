import "./bootstrap";

import DecoupledEditor from "@ckeditor/ckeditor5-build-decoupled-document";

document.addEventListener("DOMContentLoaded", function () {
    const editorElement = document.querySelector("#description");
    if (editorElement) {
        DecoupledEditor.create(editorElement)
            .then((editor) => {
                const toolbarContainer =
                    document.querySelector("#toolbar-container");
                toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            })
            .catch((error) => {
                console.error(error);
            });
    }
});
