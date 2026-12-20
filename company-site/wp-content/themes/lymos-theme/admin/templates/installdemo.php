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
        'img' => get_template_directory_uri() . '/template-data/rss/ecommerce-site/ecommerce-1.jpg',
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
        <section id="lyhme-plugin-step">
            <h2 id="lyhme-modal-title"><?php esc_html_e('Required Plugins', 'lymos-theme'); ?></h2>
            <p><?php esc_html_e('Check the plugins required by this demo. You can choose to install and activate missing plugins before continuing.', 'lymos-theme'); ?></p>
            <div id="lyhme-plugin-list" class="lyhme-dependency-list" aria-live="polite">
                <span class="lyhme-spinner" aria-hidden="true"></span>
                <?php esc_html_e('Checking plugin dependencies...', 'lymos-theme'); ?>
            </div>
            <p id="lyhme-plugin-error" class="lyhme-inline-message" role="alert" hidden></p>
            <div class="lyhme-modal-actions">
                <button id="lyhme-modal-cancel" class="button"><?php esc_html_e('Cancel', 'lymos-theme'); ?></button>
                <button id="lyhme-plugin-retry" class="button" hidden><?php esc_html_e('Retry', 'lymos-theme'); ?></button>
                <button id="lyhme-plugin-continue" class="button button-primary" disabled>
                    <span id="lyhme-plugin-spinner" class="lyhme-spinner" aria-hidden="true" hidden></span>
                    <?php esc_html_e('Continue', 'lymos-theme'); ?>
                </button>
            </div>
        </section>

        <section id="lyhme-confirm-step" hidden>
            <h2 id="lyhme-confirm-title"><?php esc_html_e('Import Demo — Confirmation', 'lymos-theme'); ?></h2>
            <p id="lyhme-modal-desc"><?php esc_html_e('Importing this demo may overwrite existing content (posts, pages, menus, widgets, theme options). Do you want to continue?', 'lymos-theme'); ?></p>
            <p id="lyhme-missing-plugins" class="lyhme-inline-message" hidden></p>
            <p>
                <label for="lyhme-allow-insecure-ssl">
                    <input type="checkbox" id="lyhme-allow-insecure-ssl" value="1">
                    <?php esc_html_e('Allow unverified HTTPS certificates for this import', 'lymos-theme'); ?>
                </label>
                <br>
                <small><?php esc_html_e('Only applies to media hosts listed in this demo export. Use only for trusted local or self-signed HTTPS sources.', 'lymos-theme'); ?></small>
            </p>
            <div id="lyhme-import-progress" class="lyhme-import-progress" hidden>
                <div class="lyhme-progress-track" role="progressbar" aria-label="<?php esc_attr_e('Import progress', 'lymos-theme'); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                    <div id="lyhme-progress-fill" class="lyhme-progress-fill"></div>
                </div>
                <div class="lyhme-progress-details">
                    <p id="lyhme-progress-message" aria-live="polite"><?php esc_html_e('Preparing the import...', 'lymos-theme'); ?></p>
                    <span id="lyhme-progress-percent">0%</span>
                </div>
            </div>
            <div class="lyhme-modal-actions">
                <button id="lyhme-modal-cancel-confirm" class="button"><?php esc_html_e('Cancel', 'lymos-theme'); ?></button>
                <button id="lyhme-modal-confirm" class="button button-primary">
                    <span class="lyhme-spinner lyhme-confirm-spinner" aria-hidden="true" hidden></span>
                    <span id="lyhme-confirm-label"><?php esc_html_e('Confirm Import', 'lymos-theme'); ?></span>
                </button>
            </div>
        </section>

        <section id="lyhme-result-step" aria-live="polite" hidden>
            <h2 id="lyhme-result-title"></h2>
            <p id="lyhme-result-message"></p>
            <ul id="lyhme-result-warnings" class="lyhme-result-warnings" hidden></ul>
            <div class="lyhme-modal-actions">
                <button id="lyhme-result-close" class="button button-primary"><?php esc_html_e('Close', 'lymos-theme'); ?></button>
            </div>
        </section>
    </div>
</div>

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

    const modal = document.getElementById('lyhme-modal');
    const pluginStep = document.getElementById('lyhme-plugin-step');
    const confirmStep = document.getElementById('lyhme-confirm-step');
    const resultStep = document.getElementById('lyhme-result-step');
    const pluginList = document.getElementById('lyhme-plugin-list');
    const pluginError = document.getElementById('lyhme-plugin-error');
    const pluginRetry = document.getElementById('lyhme-plugin-retry');
    const pluginContinue = document.getElementById('lyhme-plugin-continue');
    const pluginSpinner = document.getElementById('lyhme-plugin-spinner');
    const modalConfirm = document.getElementById('lyhme-modal-confirm');
    const modalCancel = document.getElementById('lyhme-modal-cancel');
    const modalCancelConfirm = document.getElementById('lyhme-modal-cancel-confirm');
    const resultClose = document.getElementById('lyhme-result-close');
    const allowInsecureSsl = document.getElementById('lyhme-allow-insecure-ssl');
    const importProgress = document.getElementById('lyhme-import-progress');
    const progressTrack = importProgress.querySelector('[role="progressbar"]');
    const progressFill = document.getElementById('lyhme-progress-fill');
    const progressMessage = document.getElementById('lyhme-progress-message');
    const progressPercent = document.getElementById('lyhme-progress-percent');
    const confirmLabel = document.getElementById('lyhme-confirm-label');
    const confirmSpinner = document.querySelector('.lyhme-confirm-spinner');
    const missingPlugins = document.getElementById('lyhme-missing-plugins');
    const resultTitle = document.getElementById('lyhme-result-title');
    const resultMessage = document.getElementById('lyhme-result-message');
    const resultWarnings = document.getElementById('lyhme-result-warnings');

    let pendingDemoId = null;
    let pendingButton = null;
    let dependencyStatuses = [];
    let importInProgress = false;
    let dependenciesInProgress = false;
    let progressTimer = null;
    let pollingInFlight = false;

    const messages = {
        importFailed: <?php echo wp_json_encode( __( 'The import could not be completed.', 'lymos-theme' ) ); ?>,
        importComplete: <?php echo wp_json_encode( __( 'Import completed.', 'lymos-theme' ) ); ?>,
        importWarnings: <?php echo wp_json_encode( __( 'Import completed with warnings.', 'lymos-theme' ) ); ?>,
        installSelected: <?php echo wp_json_encode( __( 'Installing and activating selected plugins...', 'lymos-theme' ) ); ?>,
        allActive: <?php echo wp_json_encode( __( 'All required plugins are active.', 'lymos-theme' ) ); ?>,
        missingPlugins: <?php echo wp_json_encode( __( 'Some required plugins remain inactive. The demo may not display correctly.', 'lymos-theme' ) ); ?>,
        active: <?php echo wp_json_encode( __( 'Active', 'lymos-theme' ) ); ?>,
        installedInactive: <?php echo wp_json_encode( __( 'Installed, not active', 'lymos-theme' ) ); ?>,
        notInstalled: <?php echo wp_json_encode( __( 'Not installed', 'lymos-theme' ) ); ?>,
        installAction: <?php echo wp_json_encode( __( 'Install and activate', 'lymos-theme' ) ); ?>,
        activateAction: <?php echo wp_json_encode( __( 'Activate', 'lymos-theme' ) ); ?>,
        checkFailed: <?php echo wp_json_encode( __( 'Could not check plugin dependencies.', 'lymos-theme' ) ); ?>,
        progressUnavailable: <?php echo wp_json_encode( __( 'Import is continuing; progress is temporarily unavailable.', 'lymos-theme' ) ); ?>
    };

    function ajaxRequest(action, values) {
        const data = new URLSearchParams();
        data.append('action', action);
        data.append('nonce', '<?php echo esc_js( $nonce ); ?>');
        Object.keys(values || {}).forEach(key => {
            const value = values[key];
            if (Array.isArray(value)) {
                value.forEach(item => data.append(key + '[]', item));
            } else {
                data.append(key, value);
            }
        });

        return fetch(ajaxurl, {
            method: 'POST',
            credentials: 'same-origin',
            body: data,
            headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'}
        }).then(response => response.json());
    }

    function responseMessage(response, fallback) {
        if (response && response.data) {
            if (typeof response.data.message === 'string') return response.data.message;
            if (typeof response.data === 'string') return response.data;
            if (typeof response.data.errorMessage === 'string') return response.data.errorMessage;
        }
        return fallback;
    }

    function showStep(step) {
        pluginStep.hidden = step !== 'plugins';
        confirmStep.hidden = step !== 'confirm';
        resultStep.hidden = step !== 'result';
        const titleId = step === 'plugins' ? 'lyhme-modal-title' : (step === 'confirm' ? 'lyhme-confirm-title' : 'lyhme-result-title');
        modal.setAttribute('aria-labelledby', titleId);
    }

    function setDependencyMessage(message, isError) {
        pluginError.textContent = message || '';
        pluginError.hidden = !message;
        pluginError.classList.toggle('is-error', !!isError);
    }

    function renderDependencies(plugins) {
        dependencyStatuses = Array.isArray(plugins) ? plugins : [];
        pluginList.innerHTML = '';
        const list = document.createElement('ul');
        list.className = 'lyhme-plugin-items';

        dependencyStatuses.forEach(plugin => {
            const item = document.createElement('li');
            const state = document.createElement('span');
            state.className = 'lyhme-plugin-state';
            state.textContent = plugin.active ? messages.active : (plugin.installed ? messages.installedInactive : messages.notInstalled);

            if (plugin.active) {
                const name = document.createElement('strong');
                name.textContent = plugin.name;
                item.append(name, state);
            } else {
                const label = document.createElement('label');
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.value = plugin.slug;
                label.append(checkbox, document.createTextNode(' ' + (plugin.installed ? messages.activateAction : messages.installAction) + ' ' + plugin.name));
                item.append(label, state);
            }
            list.appendChild(item);
        });

        pluginList.appendChild(list);
        if (!dependencyStatuses.some(plugin => !plugin.active)) {
            const note = document.createElement('p');
            note.textContent = messages.allActive;
            pluginList.appendChild(note);
        }
    }

    function loadDependencies() {
        const checkingDemoId = pendingDemoId;
        pluginContinue.disabled = true;
        pluginRetry.hidden = true;
        setDependencyMessage('', false);
        pluginList.innerHTML = '<span class="lyhme-spinner" aria-hidden="true"></span> <?php echo esc_js( __( 'Checking plugin dependencies...', 'lymos-theme' ) ); ?>';

        ajaxRequest('lyhme_demo_dependencies', {
            theme_demo_name: pendingDemoId,
            mode: 'check'
        }).then(response => {
            if (checkingDemoId !== pendingDemoId) return;
            if (!response || !response.success) {
                throw new Error(responseMessage(response, messages.checkFailed));
            }
            renderDependencies(response.data.plugins);
            pluginContinue.disabled = false;
        }).catch(error => {
            if (checkingDemoId !== pendingDemoId) return;
            setDependencyMessage(error.message || messages.checkFailed, true);
            pluginRetry.hidden = false;
        });
    }

    document.addEventListener('click', function(e){
        if (e.target && e.target.classList.contains('import-btn')) {
            e.preventDefault();
            pendingDemoId = e.target.getAttribute('data-demo');
            pendingButton = e.target;
            allowInsecureSsl.checked = false;
            allowInsecureSsl.disabled = false;
            modalConfirm.disabled = false;
            confirmSpinner.hidden = true;
            confirmLabel.textContent = '<?php echo esc_js( __( 'Confirm Import', 'lymos-theme' ) ); ?>';
            importProgress.hidden = true;
            missingPlugins.hidden = true;
            showStep('plugins');
            modal.setAttribute('aria-hidden', 'false');
            loadDependencies();
            pluginContinue.focus();
        }
    });

    function closeModal() {
        if (importInProgress || dependenciesInProgress) return;
        modal.setAttribute('aria-hidden', 'true');
        allowInsecureSsl.checked = false;
        if (progressTimer) {
            clearInterval(progressTimer);
            progressTimer = null;
        }
        pendingDemoId = null;
        pendingButton = null;
    }

    modalCancel.addEventListener('click', closeModal);
    modalCancelConfirm.addEventListener('click', closeModal);
    resultClose.addEventListener('click', closeModal);
    pluginRetry.addEventListener('click', loadDependencies);
    modal.addEventListener('click', function(e){
        if (e.target === modal && !importInProgress) closeModal();
    });

    pluginContinue.addEventListener('click', function(){
        if (!pendingDemoId) return;

        const selectedPlugins = Array.from(pluginList.querySelectorAll('input[type="checkbox"]:checked'))
            .map(input => input.value);
        pluginContinue.disabled = true;
        setDependencyMessage(selectedPlugins.length ? messages.installSelected : '', false);
        dependenciesInProgress = selectedPlugins.length > 0;
        modalCancel.disabled = dependenciesInProgress;

        const prepareRequest = selectedPlugins.length
            ? ajaxRequest('lyhme_demo_dependencies', {
                theme_demo_name: pendingDemoId,
                mode: 'prepare',
                plugins: selectedPlugins
            })
            : Promise.resolve({success: true, data: {plugins: dependencyStatuses}});
        pluginSpinner.hidden = !selectedPlugins.length;

        prepareRequest.then(response => {
            if (!response || !response.success) {
                throw new Error(responseMessage(response, messages.checkFailed));
            }

            renderDependencies(response.data.plugins);
            const hasMissingPlugins = dependencyStatuses.some(plugin => !plugin.active);
            missingPlugins.textContent = hasMissingPlugins ? messages.missingPlugins : '';
            missingPlugins.hidden = !hasMissingPlugins;
            setDependencyMessage('', false);
            showStep('confirm');
            modalConfirm.focus();
        }).catch(error => {
            setDependencyMessage(error.message || messages.checkFailed, true);
        }).finally(() => {
            pluginContinue.disabled = false;
            pluginSpinner.hidden = true;
            dependenciesInProgress = false;
            modalCancel.disabled = false;
        });
    });

    function createProgressToken() {
        const bytes = new Uint8Array(16);
        window.crypto.getRandomValues(bytes);
        return Array.from(bytes, byte => byte.toString(16).padStart(2, '0')).join('');
    }

    function updateProgress(progress, message) {
        const value = Math.max(0, Math.min(100, Number(progress) || 0));
        progressTrack.setAttribute('aria-valuenow', String(value));
        progressFill.style.width = value + '%';
        progressPercent.textContent = value + '%';
        if (message) progressMessage.textContent = message;
    }

    function pollProgress(token) {
        if (pollingInFlight) return;
        pollingInFlight = true;
        ajaxRequest('lyhme_import_progress', {progress_token: token})
            .then(response => {
                if (response && response.success && response.data) {
                    updateProgress(response.data.progress, response.data.message);
                } else {
                    progressMessage.textContent = responseMessage(response, messages.progressUnavailable);
                }
            })
            .catch(() => {
                progressMessage.textContent = messages.progressUnavailable;
            })
            .finally(() => {
                pollingInFlight = false;
            });
    }

    function showResult(success, response) {
        const data = response && response.data ? response.data : {};
        showStep('result');
        resultTitle.textContent = success
            ? (data.partial ? messages.importWarnings : messages.importComplete)
            : '<?php echo esc_js( __( 'Import failed', 'lymos-theme' ) ); ?>';
        resultMessage.textContent = success
            ? (data.message || messages.importComplete)
            : responseMessage(response, messages.importFailed);

        resultWarnings.innerHTML = '';
        const warnings = Array.isArray(data.warnings) ? data.warnings : [];
        warnings.forEach(warning => {
            const item = document.createElement('li');
            item.textContent = warning;
            resultWarnings.appendChild(item);
        });
        resultWarnings.hidden = warnings.length === 0;
        resultClose.focus();
    }

    modalConfirm.addEventListener('click', function(){
        if (!pendingDemoId || !pendingButton || importInProgress) return;

        importInProgress = true;
        pendingButton.disabled = true;
        const oldText = pendingButton.textContent;
        pendingButton.textContent = '<?php echo esc_js( __( 'Importing...', 'lymos-theme' ) ); ?>';
        modalConfirm.disabled = true;
        modalCancelConfirm.disabled = true;
        allowInsecureSsl.disabled = true;
        confirmSpinner.hidden = false;
        confirmLabel.textContent = '<?php echo esc_js( __( 'Importing...', 'lymos-theme' ) ); ?>';
        importProgress.hidden = false;
        updateProgress(3, '<?php echo esc_js( __( 'Preparing the import...', 'lymos-theme' ) ); ?>');

        const progressToken = createProgressToken();
        pollProgress(progressToken);
        progressTimer = setInterval(() => pollProgress(progressToken), 900);

        ajaxRequest('lyhme_import_demo', {
            theme_demo_name: pendingDemoId,
            allow_insecure_ssl: allowInsecureSsl.checked ? '1' : '0',
            progress_token: progressToken
        }).then(response => {
            if (response && response.success) {
                updateProgress(100, messages.importComplete);
                pendingButton.textContent = response.data && response.data.partial
                    ? '<?php echo esc_js( __( 'Imported with warnings', 'lymos-theme' ) ); ?>'
                    : '<?php echo esc_js( __( 'Imported', 'lymos-theme' ) ); ?>';
                showResult(true, response);
            } else {
                pendingButton.textContent = oldText;
                showResult(false, response);
            }
        }).catch(error => {
            pendingButton.textContent = oldText;
            showResult(false, {data: {message: error.message || messages.importFailed}});
        }).finally(() => {
            if (progressTimer) {
                clearInterval(progressTimer);
                progressTimer = null;
            }
            importInProgress = false;
            modalConfirm.disabled = false;
            modalCancelConfirm.disabled = false;
            allowInsecureSsl.disabled = false;
            confirmSpinner.hidden = true;
            pendingButton.disabled = false;
        });
    });

    // init
    filterDemos();
})();
</script>
