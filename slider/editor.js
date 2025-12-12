(function (wp) {

    const { registerBlockType } = wp.blocks;
    const { 
        MediaUpload, 
        MediaUploadCheck, 
        InspectorControls, 
        useBlockProps 
    } = wp.blockEditor;

    const { Button, PanelBody } = wp.components;
    const el = wp.element.createElement;
    const arrow = '<svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 5 4.707.293a1 1 0 1 1 1.414 1.414L3.828 4h7.586a1 1 0 1 1 0 2H3.828l2.293 2.293a.997.997 0 0 1 0 1.414 1 1 0 0 1-1.414 0z" fill="#666"/></svg>';

    registerBlockType("guiga/slider", {

        edit({ attributes, setAttributes }) {

            // Garante que images sempre seja um array
            if (!Array.isArray(attributes.images)) {
                setAttributes({ images: [] });
            }

            const blockProps = useBlockProps({
                className: "guiga-slider-editor"
            });

            // Adiciona 1 ou várias imagens
            function handleSelect(imgs) {

                // Se veio só uma imagem, converte para array
                if (!Array.isArray(imgs)) {
                    imgs = [imgs];
                }

                // Normaliza dados
                const newImages = imgs.map(img => ({
                    id: img.id,
                    url: img.url,
                    alt: img.alt
                }));

                setAttributes({
                    images: [...attributes.images, ...newImages]
                });
            }

            function removeImage(index) {
                setAttributes({
                    images: attributes.images.filter((_, i) => i !== index)
                });
            }

            // Painel lateral
            const inspector = el(
                InspectorControls,
                {},
                el(
                    PanelBody,
                    { title: "Slider Images", initialOpen: true },
                    el(MediaUploadCheck, {},
                        el(MediaUpload, {
                            multiple: true,
                            gallery: true,
                            allowedTypes: ["image"],

                            onSelect: handleSelect,

                            render: ({ open }) =>
                                el(Button, { onClick: open, variant: "primary" }, "Adicionar imagens")
                        })
                    )
                )
            );

            // Preview no editor
            const preview = el(
                "div",
                { className: "slider slider--preview" },
                el(
                    "div",
                    { className: "slider__images" },
                    attributes.images.map((img, i) =>
                        el(
                            "figure",
                            { key: i, className: `slider__image${i === 0 ? ' slider__image--active' : ''}` },
                            el("img", { src: img.url, alt: img.alt }),
                            el(
                                Button,
                                {
                                    variant: "secondary",
                                    onClick: () => removeImage(i),
                                    className: "slider__remove"
                                },
                                "Remover"
                            )
                        )
                    )
                ),
                el (
                    "div",
                    { className: "slider__arrows" },
                    el(
                        "button",
                        { className: "slider__arrow slider__arrow--prev" },
                        el("span", {dangerouslySetInnerHTML: { __html: arrow }})
                    ),
                    el(
                        "button",
                        { className: "slider__arrow slider__arrow--next" },
                        el("span", {dangerouslySetInnerHTML: { __html: arrow }})
                    )
                )
            );

            return el("div", blockProps, inspector, preview);
        },

        save() {
            return null; // dynamic render
        }
    });

})(window.wp);
