<?php if ( ! defined( 'ABSPATH' ) ) exit;
$providers = DESA_AI_Provider::get_providers();
$cur_provider = get_option( 'desa_ai_provider', 'openrouter' );
$cur_model    = get_option( 'desa_ai_model', 'mistralai/mistral-7b-instruct:free' );
?>
<div class="wrap desa-wrap">
    <h1>Settings</h1>
    <?php if ( isset( $_GET['saved'] ) ) : ?>
    <div class="notice notice-success is-dismissible"><p>✅ Settings saved successfully.</p></div>
    <?php endif; ?>

    <form method="post" action="<?php echo admin_url( 'admin-post.php' ); ?>">
        <input type="hidden" name="action" value="desa_save_settings">
        <?php wp_nonce_field( 'desa_settings' ); ?>

        <div class="desa-settings-grid">

            <!-- Widget Appearance -->
            <div class="desa-card">
                <h2>🎨 Widget Appearance</h2>
                <table class="form-table">
                    <tr>
                        <th><label>Widget Title</label></th>
                        <td><input type="text" name="desa_widget_title" value="<?php echo esc_attr( get_option('desa_widget_title','Support') ); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label>Welcome Message</label></th>
                        <td><textarea name="desa_welcome_message" rows="3" class="large-text"><?php echo esc_textarea( get_option('desa_welcome_message') ); ?></textarea></td>
                    </tr>
                    <tr>
                        <th><label>Brand Color</label></th>
                        <td>
                            <input type="color" name="desa_brand_color" value="<?php echo esc_attr( get_option('desa_brand_color','#2563eb') ); ?>">
                            <p class="description">Button and accent color</p>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Widget Position</label></th>
                        <td>
                            <select name="desa_position">
                                <?php foreach ( ['bottom-right'=>'Bottom Right','bottom-left'=>'Bottom Left'] as $v=>$l ) : ?>
                                <option value="<?php echo $v; ?>" <?php selected( get_option('desa_position','bottom-right'), $v ); ?>><?php echo $l; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Chat Placeholder</label></th>
                        <td><input type="text" name="desa_chat_placeholder" value="<?php echo esc_attr( get_option('desa_chat_placeholder','Type your message...') ); ?>" class="regular-text"></td>
                    </tr>
                </table>
            </div>

            <!-- Tabs / Features -->
            <div class="desa-card">
                <h2>🔧 Features</h2>
                <table class="form-table">
                    <tr>
                        <th>Enable Chat Tab</th>
                        <td><label><input type="checkbox" name="desa_enable_chat" <?php checked( get_option('desa_enable_chat','1'), '1' ); ?>> Show AI chat tab</label></td>
                    </tr>
                    <tr>
                        <th>Enable FAQ Tab</th>
                        <td><label><input type="checkbox" name="desa_enable_faq" <?php checked( get_option('desa_enable_faq','1'), '1' ); ?>> Show FAQ tab</label></td>
                    </tr>
                    <tr>
                        <th>Enable Products Tab</th>
                        <td><label><input type="checkbox" name="desa_enable_products" <?php checked( get_option('desa_enable_products','1'), '1' ); ?>> Show Products tab</label></td>
                    </tr>
                    <tr>
                        <th>Chat History</th>
                        <td><label><input type="checkbox" name="desa_enable_history" <?php checked( get_option('desa_enable_history','1'), '1' ); ?>> Remember conversation per session</label></td>
                    </tr>
                    <tr>
                        <th>History Turns</th>
                        <td>
                            <input type="number" name="desa_max_history_turns" value="<?php echo esc_attr( get_option('desa_max_history_turns',10) ); ?>" class="small-text" min="1" max="50">
                            <p class="description">Max conversation turns sent to AI for context</p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- AI Configuration -->
            <div class="desa-card" style="grid-column:1/-1">
                <h2>🤖 AI Configuration</h2>

                <div class="desa-provider-tabs">
                    <?php foreach ( $providers as $key => $prov ) : ?>
                    <button type="button" class="desa-provider-tab <?php echo $cur_provider === $key ? 'active' : ''; ?>"
                        data-provider="<?php echo esc_attr($key); ?>"
                    ><?php echo esc_html( $prov['label'] ); ?></button>
                    <?php endforeach; ?>
                </div>

                <input type="hidden" name="desa_ai_provider" id="desa_ai_provider" value="<?php echo esc_attr($cur_provider); ?>">

                <?php foreach ( $providers as $key => $prov ) : ?>
                <div class="desa-provider-panel" id="panel-<?php echo $key; ?>" style="<?php echo $cur_provider === $key ? '' : 'display:none'; ?>">
                    <table class="form-table">
                        <?php if ( $prov['key_label'] ) : ?>
                        <tr>
                            <th><label><?php echo esc_html( $prov['key_label'] ); ?></label></th>
                            <td>
                                <input type="password" name="desa_ai_api_key" class="regular-text desa-api-key-field"
                                    value="<?php echo esc_attr( get_option('desa_ai_api_key','') ); ?>"
                                    placeholder="Enter your API key">
                                <p class="description">Get your key at <a href="<?php echo esc_url($prov['key_url']); ?>" target="_blank"><?php echo esc_url($prov['key_url']); ?></a></p>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php if ( $key === 'ollama' ) : ?>
                        <tr>
                            <th><label>Ollama URL</label></th>
                            <td><input type="text" name="desa_ollama_url" class="regular-text" value="<?php echo esc_attr( get_option('desa_ollama_url','http://localhost:11434') ); ?>"></td>
                        </tr>
                        <?php endif; ?>

                        <tr>
                            <th><label>Model</label></th>
                            <td>
                                <select name="desa_ai_model" class="desa-model-select" id="model-select-<?php echo $key; ?>">
                                    <?php foreach ( $prov['models'] as $mv => $ml ) : ?>
                                    <option value="<?php echo esc_attr($mv); ?>" <?php selected( $cur_model, $mv ); ?>><?php echo esc_html($ml); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="custom-model-wrap-<?php echo $key; ?>" style="margin-top:8px;<?php echo ( in_array( $cur_model, array_keys($prov['models']) ) && $cur_model !== 'custom' ) ? 'display:none' : ''; ?>">
                                    <input type="text" name="desa_ai_custom_model" class="regular-text"
                                        value="<?php echo esc_attr( ! in_array($cur_model, array_keys($prov['models'])) ? $cur_model : '' ); ?>"
                                        placeholder="Enter exact model string">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Max Tokens</label></th>
                            <td>
                                <input type="number" name="desa_ai_max_tokens" value="<?php echo esc_attr( get_option('desa_ai_max_tokens',800) ); ?>" class="small-text" min="100" max="4000">
                                <p class="description">Maximum tokens in each AI response</p>
                            </td>
                        </tr>
                    </table>
                </div>
                <?php endforeach; ?>

                <h3>System Prompt</h3>
                <textarea name="desa_system_prompt" rows="6" class="large-text" style="width:100%"><?php echo esc_textarea( get_option('desa_system_prompt') ); ?></textarea>
                <p class="description">Instructions that define how the AI behaves. You can include info about your business, products, tone, etc.</p>

                <div style="margin-top:16px;display:flex;align-items:center;gap:12px">
                    <button type="button" class="button" id="desa-test-ai">🔌 Test AI Connection</button>
                    <span id="desa-test-result"></span>
                </div>
            </div>

        </div><!-- .desa-settings-grid -->

        <p class="submit">
            <input type="submit" class="button button-primary button-large" value="Save Settings">
        </p>
    </form>
</div>
