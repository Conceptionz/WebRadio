<?php  
// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if (!function_exists('rareradio_ditty_news_ticker_theme_setup9')) {
    add_action( 'after_setup_theme', 'rareradio_ditty_news_ticker_theme_setup9', 9 );
    function rareradio_ditty_news_ticker_theme_setup9() {
        if (is_admin()) {
            add_filter( 'rareradio_filter_tgmpa_required_plugins',  'rareradio_ditty_news_ticker_tgmpa_required_plugins' );
        }
    }
}
// Filter to add in the required plugins list
if ( !function_exists( 'rareradio_ditty_news_ticker_tgmpa_required_plugins' ) ) {
    
    function rareradio_ditty_news_ticker_tgmpa_required_plugins($list=array()) {
        if (rareradio_storage_isset('required_plugins', 'ditty-news-ticker')) {
            $list[] = array(
                    'name'         => esc_html__( 'Ditty News Ticker', 'rareradio' ),
                    'slug'         => 'ditty-news-ticker',
                    'required'     => false
                );
        }
        return $list;
    }
}
// Check if Ditty News Ticker installed and activated
if ( !function_exists( 'rareradio_exists_ditty_news_ticker' ) ) {
    function rareradio_exists_ditty_news_ticker() {
        return function_exists('mtphr_dnt_strings');
    }
}

?>