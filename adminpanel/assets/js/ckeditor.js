// ClassicEditor.create(document.querySelector(".description"), {
//   toolbar: {
//     items: [
//       "undo",
//       "redo",
//       "|",
//       "heading",
//       "|",
//       "fontFamily",
//       "fontSize",
//       "fontColor",
//       "fontBackgroundColor",
//       "|",
//       "bold",
//       "italic",
//       "underline",
//       "strikethrough",
//       "subscript",
//       "superscript",
//       "removeFormat",
//       "|",
//       "alignment",
//       "|",
//       "bulletedList",
//       "numberedList",
//       "todoList",
//       "|",
//       "outdent",
//       "indent",
//       "|",
//       "link",
//       "blockQuote",
//       "insertTable",
//       "horizontalLine",
//       "specialCharacters",
//       "|",
//       "sourceEditing",
//     ],
//     shouldNotGroupWhenFull: true,
//   },

//   alignment: {
//     options: ["left", "center", "right", "justify"],
//   },

//   fontFamily: {
//     options: [
//       "default",
//       "Arial",
//       "Courier New",
//       "Georgia",
//       "Tahoma",
//       "Times New Roman",
//       "Trebuchet MS",
//       "Verdana",
//     ],
//     supportAllValues: true,
//   },
//   fontSize: {
//     options: [8, 9, 10, 11, 12, 14, 16, 18, 20, 22, 24, 26, 28, 36, 48, 72],
//     supportAllValues: true,
//   },

//   table: {
//     contentToolbar: [
//       "tableColumn",
//       "tableRow",
//       "mergeTableCells",
//       "tableProperties",
//       "tableCellProperties",
//     ],
//   },

//   // link: {
//   //     addTargetToExternalLinks: true,
//   //     defaultProtocol: 'https://',
//   //     decorators: {
//   //         openInNewTab: {
//   //             mode: 'manual',
//   //             label: 'Open in new tab',
//   //             attributes: {
//   //                 target: '_blank',
//   //                 rel: 'noopener noreferrer'
//   //             }
//   //         }
//   //     }
//   // },

//   // placeholder: 'Write your blog description here...'
// })
//   .then((editor) => {
//     console.log(
//       "Available plugins:",
//       [...editor.plugins].map((plugin) => plugin.constructor.pluginName),
//     );

//     window.blogEditor = editor;
//   })
//   .catch((error) => {
//     console.error("CKEditor Error:", error);
//   });

(function () {
  const script = document.createElement("script");

  script.src = "https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js";

  script.onload = function () {
    document.querySelectorAll(".ckEditor").forEach((textarea, index) => {
      // Prevent duplicate initialization
      if (textarea.ckeditorInstance) {
        return;
      }

      ClassicEditor.create(textarea, {
        toolbar: [
          "undo",
          "redo",
          "|",
          "heading",
          "|",
          "bold",
          "italic",
          "|",
          "bulletedList",
          "numberedList",
          "|",
          "link",
          "blockQuote",
          "insertTable",
        ],
      })
        .then((editor) => {
          textarea.ckeditorInstance = editor;

          // Store all editor instances
          window.blogEditors = window.blogEditors || [];
          window.blogEditors.push(editor);

          console.log(`CKEditor ${index + 1} initialized successfully`);
        })
        .catch((error) => {
          console.error("CKEditor Error:", error);
        });
    });
  };

  script.onerror = function () {
    console.error("CKEditor CDN failed to load.");
  };

  document.head.appendChild(script);
})();
