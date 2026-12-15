<!DOCTYPE html>
<html lang="pt-BR">
<head>

    <!--
      - Charset.
     -->
    <meta charset="UTF-8">

    <!--
      - Viewport.
     -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--
      - Título.
     -->
    <title>GrapesJS</title>

    <!--
      - CSS do Bootstrap
     -->
    <link rel="stylesheet" href="/libs/bootstrap-5.3.3/css/bootstrap.css">

    <!--
      - CSS do GrapesJS
     -->
    <link rel="stylesheet" href="/libs/grapesjs-0.23.9/css/grapes.css">

    <!--
      - Favicon.
     -->
    <link rel="icon" type="image/png" href="/dist/favicon/favicon.png">

    <!--
      - Estilos.
     -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        #gjs {
            height: 100vh;
        }
    </style>
</head>
<body>

    <div id="gjs">
    </div>

    <!--
      - Javascript do Bootstrap
     -->
    <script type="text/javascript" src="/libs/bootstrap-5.3.3/js/bootstrap.bundle.js"></script>

    <!--
      - JavaScript do GrapesJS
     -->
    <script type="text/javascript" src="/libs/grapesjs-0.23.9/grapes.js"></script>

    <!--
      - Scripts.
     -->
    <script>
        const editor = grapesjs.init({
            container: '#gjs',
            height: '100vh',
            width: '100%',
            storageManager: false,

            canvas: {
                styles: [
                    '/libs/bootstrap-5.3.3/css/bootstrap.css'
                ],

                scripts: [
                    '/libs/bootstrap-5.3.3/js/bootstrap.bundle.js'
                ]
            }
        });

        const blocks = editor.BlockManager;

        /**
         * Componentes do bootstrap abaixo.
         */

        /**
         * ============================================
         * Container.
         * ============================================
         */
        blocks.add('container', {
            label: 'Container',
            category: 'Container',
            content: `
                <div class="container">
                    <p>Container</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/container.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('container-fluid', {
            label: 'Container Fluid',
            category: 'Container',
            content: `
                <div class="container-fluid">
                    <p>Container Fluid</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/container.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('container-sm', {
            label: 'Container SM',
            category: 'Container Responsive',
            content: `
                <div class="container-sm">
                    <p>Container SM</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/container.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('container-md', {
            label: 'Container MD',
            category: 'Container Responsive',
            content: `
                <div class="container-md">
                    <p>Container MD</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/container.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('container-lg', {
            label: 'Container LG',
            category: 'Container Responsive',
            content: `
                <div class="container-lg">
                    <p>Container LG</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/container.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('container-xl', {
            label: 'Container XL',
            category: 'Container Responsive',
            content: `
                <div class="container-xl">
                    <p>Container XL</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/container.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('container-xxl', {
            label: 'Container XXL',
            category: 'Container Responsive',
            content: `
                <div class="container-xxl">
                    <p>Container XXL</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/container.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        /**
         * ============================================
         * Row
         * ============================================
         */
        blocks.add('row', {
            label: 'Row',
            category: 'Row',
            content: `
                <div class="row">
                    <p>Row</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/row.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        /**
         * ============================================
         * Collumns
         * ============================================
         */
        blocks.add('col', {
            label: 'Auto',
            category: 'Collumn',
            content: `
                <div class="col">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-1', {
            label: 'Col-1',
            category: 'Collumn',
            content: `
                <div class="col-1">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-2', {
            label: 'Col-2',
            category: 'Collumn',
            content: `
                <div class="col-2">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-3', {
            label: 'Col-3',
            category: 'Collumn',
            content: `
                <div class="col-3">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-4', {
            label: 'Col-4',
            category: 'Collumn',
            content: `
                <div class="col-4">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-5', {
            label: 'Col-5',
            category: 'Collumn',
            content: `
                <div class="col-5">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-6', {
            label: 'Col-6',
            category: 'Collumn',
            content: `
                <div class="col-6">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-7', {
            label: 'Col-7',
            category: 'Collumn',
            content: `
                <div class="col-7">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-8', {
            label: 'Col-8',
            category: 'Collumn',
            content: `
                <div class="col-8">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-9', {
            label: 'Col-9',
            category: 'Collumn',
            content: `
                <div class="col-9">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-10', {
            label: 'Col-10',
            category: 'Collumn',
            content: `
                <div class="col-10">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-11', {
            label: 'Col-11',
            category: 'Collumn',
            content: `
                <div class="col-11">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('col-12', {
            label: 'Col-12',
            category: 'Collumn',
            content: `
                <div class="col-12">
                    <p>Col</p>
                </div>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/collumn.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        /**
         * ============================================
         * Headings
         * ============================================
         */
        blocks.add('h1', {
            label: 'H1',
            category: 'Headings',
            content: `
                <h1>
                    Heading
                </h1>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/heading.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('h2', {
            label: 'H2',
            category: 'Headings',
            content: `
                <h2>
                    Heading
                </h2>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/heading.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('h3', {
            label: 'H3',
            category: 'Headings',
            content: `
                <h3>
                    Heading
                </h3>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/heading.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('h4', {
            label: 'H4',
            category: 'Headings',
            content: `
                <h4>
                    Heading
                </h4>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/heading.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('h5', {
            label: 'H5',
            category: 'Headings',
            content: `
                <h5>
                    Heading
                </h5>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/heading.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        blocks.add('h6', {
            label: 'H6',
            category: 'Headings',
            content: `
                <h6>
                    Heading
                </h6>
            `,

            media: `
                <img
                    src="http://grapesjs.com.br/dist/icons/heading.png"
                    style="width:100%; height:100%; object-fit:cover;"
                >
            `,
        });

        /**
         * Abrir e fechar categorias por padrão.
         */
        editor.BlockManager
            .getCategories()
            .get('Container')
            .set('open', true);

        editor.BlockManager
            .getCategories()
            .get('Container Responsive')
            .set('open', false);

        editor.BlockManager
            .getCategories()
            .get('Row')
            .set('open', false);

        editor.BlockManager
            .getCategories()
            .get('Collumn')
            .set('open', false);

        editor.BlockManager
            .getCategories()
            .get('Headings')
            .set('open', false);

    </script>

</body>
</html>
