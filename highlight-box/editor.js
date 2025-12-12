(function (wp) {

    const { registerBlockType } = wp.blocks;
    const { RichText, useBlockProps } = wp.blockEditor;

    registerBlockType("guiga/highlight-box", {

        edit({ attributes, setAttributes }) {

            const blockProps = useBlockProps({
                className: "highlight-box"
            });

            return wp.element.createElement(
                "div",
                blockProps,
                wp.element.createElement(RichText, {
                    tagName: "strong",
                    className: "highlight-box__title",
                    value: attributes.title,
                    placeholder: "Digite o título…",
                    onChange: (value) => setAttributes({ title: value })
                }),
                wp.element.createElement(RichText, {
                    tagName: "p",
                    value: attributes.content,
                    placeholder: "Digite o texto…",
                    onChange: (value) => setAttributes({ content: value })
                })
            );
        },

        save() {
            return null; // bloco dinâmico
        }
    });

})(window.wp);
