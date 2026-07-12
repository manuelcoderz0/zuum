import suneditor from 'suneditor';
import 'suneditor/dist/css/suneditor.min.css';
import plugins from 'suneditor/src/plugins';

export function editor(node) {
  // Create SunEditor instance on the textarea element
  const instance = suneditor.create(node, {
    height: 300,
    plugins,
    buttonList: [
      ['undo', 'redo'],
      ['font', 'fontSize', 'formatBlock'],
      ['paragraphStyle', 'blockquote'],
      ['bold', 'underline', 'italic', 'strike', 'subscript', 'superscript'],
      ['fontColor', 'hiliteColor', 'textStyle'],
      ['removeFormat'],
      '/',
      ['outdent', 'indent'],
      ['align', 'horizontalRule', 'list', 'lineHeight'],
      ['table', 'link', 'image', 'video', 'audio'],
      ['fullScreen', 'showBlocks', 'codeView'],
      ['preview', 'print'],
      ['save', 'template'],
    ],
    defaultStyle: "font-family: inherit; font-size: 14px",
    display: "block",
    placeholder: node.placeholder || "Write short description...",
  });

  // Set initial content from textarea's current value
  instance.setContents(node.value);

  // Reference to the content editable div inside SunEditor
  const contentDiv = instance.core.context.element.wysiwyg;

  // Listen to changes inside SunEditor content area
  const onInput = () => {
    const html = instance.getContents();

    if (node.value !== html) {
      // Update the textarea value so that Svelte's bind:value picks it up
      node.value = html;

      // Dispatch input event to notify Svelte of the change
      node.dispatchEvent(new Event('input', { bubbles: true }));
    }
  };

  contentDiv.addEventListener('input', onInput);

  // Poll every 300ms to detect programmatic changes to textarea.value (e.g. from Svelte store)
  let previousValue = node.value;
  const interval = setInterval(() => {
    if (node.value !== previousValue && node.value !== instance.getContents()) {
      previousValue = node.value;
      instance.setContents(node.value || '');
    }
  }, 300);

  return {
    destroy() {
      clearInterval(interval);
      contentDiv.removeEventListener('input', onInput);
      instance.destroy();
    }
  };
}
