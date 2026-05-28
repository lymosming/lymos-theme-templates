<?php
/**
 * installdemo.php
 * Place this file in your theme root and include it via add_theme_page()
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$demos = [
    [
        'id' => 'ecommerce-site',
        'title' => 'Ecommerce Site',
        'img' => get_template_directory_uri() . '/template-data/rss/alxes/alxes.jpg',
        'category' => 'ecommerce',
        'builder' => 'elementor',
        'preview' => '#'
    ],

    [
        'id' => 'blog-site',
        'title' => 'Blog Site',
        'img' => get_template_directory_uri() . '/inc/lyhme-data/screenshot2.jpg',
        'category' => 'blog',
        'builder' => 'elementor',
        'preview' => '#'
    ],
    [
        'id' => 'company-site',
        'title' => 'Company Site',
        'img' => get_template_directory_uri() . '/inc/lyhme-data/screenshot3.jpg',
        'category' => 'business',
        'builder' => 'elementor',
        'preview' => '#'
    ],
    /*
    [
        'id' => 'demo4',
        'title' => 'Fitness Club',
        'img' => get_template_directory_uri() . '/inc/lyhme-data/screenshot4.jpg',
        'category' => 'sport',
        'builder' => 'gutenberg',
        'preview' => '#'
    ],
    [
        'id' => 'demo5',
        'title' => 'Shop Layout',
        'img' => get_template_directory_uri() . '/inc/lyhme-data/screenshot5.jpg',
        'category' => 'ecommerce',
        'builder' => 'elementor',
        'preview' => '#'
    ],
    */
];

$nonce = wp_create_nonce('lymostheme_demo_nonce');
?>

<div class="wrap lyhme-lyhme-import-wrap">
    <h1 class="lyhme-title"><?php esc_html_e('Install Demo', 'lymos-theme'); ?></h1>
    <p class="lyhme-desc"><?php esc_html_e('Choose a demo to import. Importing may overwrite existing content.', 'lymos-theme'); ?></p>

    <div class="lyhme-controls">
        <div class="lyhme-search">
            <input id="lyhme-search" type="search" placeholder="<?php esc_attr_e('Search demos...', 'lymos-theme'); ?>" />
            <button id="search-clear" title="<?php esc_attr_e('Clear', 'lymos-theme'); ?>">✕</button>
        </div>

        <div class="lyhme-filters" role="tablist" aria-label="<?php esc_attr_e('Demo categories', 'lymos-theme'); ?>">
            <button class="lyhme-filter-btn active" data-filter="all"><?php esc_html_e('All', 'lymos-theme'); ?></button>
            <!-- 
            <button class="lyhme-filter-btn" data-filter="blog"><?php esc_html_e('Blog', 'lymos-theme'); ?></button>
            <button class="lyhme-filter-btn" data-filter="onepage"><?php esc_html_e('One Page', 'lymos-theme'); ?></button>
            <button class="lyhme-filter-btn" data-filter="business"><?php esc_html_e('Business', 'lymos-theme'); ?></button>
            <button class="lyhme-filter-btn" data-filter="sport"><?php esc_html_e('Sport', 'lymos-theme'); ?></button>
            <button class="lyhme-filter-btn" data-filter="ecommerce"><?php esc_html_e('eCommerce', 'lymos-theme'); ?></button>
-->
        </div>

        <div class="lyhme-builder">
            <label for="builder-select"><?php esc_html_e('Builder:', 'lymos-theme'); ?></label>
            <select id="builder-select" aria-label="<?php esc_attr_e('Choose builder', 'lymos-theme'); ?>">
                <option value="all"><?php esc_html_e('All Builders', 'lymos-theme'); ?></option>
                <option value="elementor">Elementor</option>
                <option value="gutenberg">Gutenberg</option>
            </select>
        </div>
    </div>

    <div id="lyhme-grid" class="lyhme-grid">
        <?php foreach ( $demos as $demo ) : ?>
            <article class="lyhme-item" data-category="<?php echo esc_attr($demo['category']); ?>" data-builder="<?php echo esc_attr($demo['builder']); ?>">
                <div class="lyhme-thumb">
                    <img src="<?php echo esc_url($demo['img']); ?>" alt="<?php echo esc_attr($demo['title']); ?>">
                </div>
                <div class="lyhme-body">
                    <h3 class="lyhme-title"><?php echo esc_html($demo['title']); ?></h3>
                    <div class="lyhme-meta">
                        <span class="chip"><?php echo esc_html(ucfirst($demo['category'])); ?></span>
                        <span class="chip plain"><?php echo esc_html(ucfirst($demo['builder'])); ?></span>
                    </div>
                    <div class="lyhme-actions">
                        <!-- 
                    <a class="button view-btn" href="<?php echo esc_url($demo['preview']); ?>" target="_blank" rel="noopener"><?php esc_html_e('Preview', 'lymos-theme'); ?></a>
        -->
                        <button class="button import-btn" data-demo="<?php echo esc_attr($demo['id']); ?>"><?php esc_html_e('Import', 'lymos-theme'); ?></button>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<div id="lyhme-modal" class="lyhme-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="lyhme-modal-title">
    <div class="lyhme-modal-panel" role="document">
        <h2 id="lyhme-modal-title"><?php esc_html_e('Import Demo — Confirmation', 'lymos-theme'); ?></h2>
        <p id="lyhme-modal-desc"><?php esc_html_e('Importing this demo may overwrite existing content (posts, pages, menus, widgets, theme options). Do you want to continue?', 'lymos-theme'); ?></p>
        <div class="lyhme-modal-actions">
            <button id="lyhme-modal-cancel" class="button"><?php esc_html_e('Cancel', 'lymos-theme'); ?></button>
            <button id="lyhme-modal-confirm" class="button button-primary"><?php esc_html_e('Confirm Import', 'lymos-theme'); ?></button>
        </div>
    </div>
</div>

<style>

</style>

<script>
(function(){
    const demos = Array.from(document.querySelectorAll('.lyhme-item'));
    const filterBtns = Array.from(document.querySelectorAll('.lyhme-filter-btn'));
    const searchInput = document.getElementById('lyhme-search');
    const clearBtn = document.getElementById('search-clear');
    const builderSelect = document.getElementById('builder-select');

    // Helper filter function
    function filterDemos() {
        const activeFilter = document.querySelector('.lyhme-filter-btn.active').dataset.filter;
        const builder = builderSelect.value;
        const keyword = searchInput.value.trim().toLowerCase();

        demos.forEach(item => {
            const cat = item.dataset.category;
            const b = item.dataset.builder;
            const title = item.querySelector('.lyhme-title').textContent.toLowerCase();

            const matchCategory = (activeFilter === 'all' || cat === activeFilter);
            const matchBuilder = (builder === 'all' || b === builder);
            const matchKeyword = (keyword === '' || title.indexOf(keyword) !== -1);

            item.style.display = (matchCategory && matchBuilder && matchKeyword) ? '' : 'none';
        });
    }

    // Filter buttons click
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterDemos();
        });
    });

    // search handlers
    searchInput.addEventListener('input', filterDemos);
    clearBtn.addEventListener('click', function(){
        searchInput.value = '';
        filterDemos();
    });

    // builder change
    builderSelect.addEventListener('change', filterDemos);

    // Modal elements
    const modal = document.getElementById('lyhme-modal');
    const modalConfirm = document.getElementById('lyhme-modal-confirm');
    const modalCancel = document.getElementById('lyhme-modal-cancel');
    const modalDesc = document.getElementById('lyhme-modal-desc');

    let pendingDemoId = null;
    let pendingButton = null;

    // Open modal (delegated)
    document.addEventListener('click', function(e){
        if (e.target && e.target.classList.contains('import-btn')) {
            e.preventDefault();
            pendingDemoId = e.target.getAttribute('data-demo');
            pendingButton = e.target;

            // customize message optionally
            modalDesc.textContent = '<?php echo esc_js( __( 'Importing this demo may overwrite existing content (posts, pages, menus, widgets, theme options). Do you want to continue?', 'lymos-theme' ) ); ?>';

            modal.setAttribute('aria-hidden', 'false');
            // focus confirm for keyboard users
            modalConfirm.focus();
        }
    });

    // Close modal
    function closeModal() {
        modal.setAttribute('aria-hidden', 'true');
        pendingDemoId = null;
        pendingButton = null;
    }

    modalCancel.addEventListener('click', function(){ closeModal(); });
    modal.addEventListener('click', function(e){
        if (e.target === modal) closeModal();
    });

    // Confirm -> run ajax import
    modalConfirm.addEventListener('click', function(){
        if (!pendingDemoId || !pendingButton) { closeModal(); return; }

        // UI: disable button show loading
        pendingButton.disabled = true;
        const oldText = pendingButton.textContent;
        pendingButton.textContent = '<?php echo esc_js( __( 'Importing...', 'lymos-theme' ) ); ?>';

        // prepare request
        const data = new URLSearchParams();
        data.append('action', 'lyhme_import_demo');
        data.append('theme_demo_name', pendingDemoId);
        data.append('nonce', '<?php echo esc_js( $nonce ); ?>');

        fetch(ajaxurl, {
            method: 'POST',
            credentials: 'same-origin',
            body: data,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            }
        })
        .then(r => r.json())
        .then(res => {
            if (res && res.success) {
                // success UI
                pendingButton.textContent = '<?php echo esc_js( __( 'Imported', 'lymos-theme' ) ); ?>';
                alert('✅ ' + (res.data && res.data.message ? res.data.message : '<?php echo esc_js( __( 'Import finished.', 'lymos-theme' ) ); ?>'));
            } else {
                const msg = (res && res.data && res.data.message) ? res.data.message : '<?php echo esc_js( __( 'Import failed.','lymos-theme') ); ?>';
                alert('❌ ' + msg);
                pendingButton.textContent = oldText;
            }
        })
        .catch(err => {
            console.error(err);
            alert('❌ <?php echo esc_js( __( 'Error during import.','lymos-theme') ); ?>');
            pendingButton.textContent = oldText;
        })
        .finally(() => {
            pendingButton.disabled = false;
            closeModal();
        });
    });

    // init
    filterDemos();
})();
</script>
