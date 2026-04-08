<?php
/**
 * Plugin Name: CF Purge on Update
 * Description: Purges entire Cloudflare cache when plugins, themes, or core are updated.
 */

add_action("upgrader_process_complete", function () {
    $api_key   = get_option("cloudflare_api_key");
    $api_email = get_option("cloudflare_api_email");
    $domain    = get_option("cloudflare_cached_domain_name");

    if (empty($api_key) || empty($api_email) || empty($domain)) {
        return;
    }

    // Look up zone ID from domain
    $zone_resp = wp_remote_get(
        "https://api.cloudflare.com/client/v4/zones?name=" . urlencode($domain),
        [
            "headers" => [
                "X-Auth-Email" => $api_email,
                "X-Auth-Key"   => $api_key,
                "Content-Type" => "application/json",
            ],
        ]
    );

    $zone_body = json_decode(wp_remote_retrieve_body($zone_resp), true);
    if (empty($zone_body["success"]) || empty($zone_body["result"][0]["id"])) {
        return;
    }

    $zone_id = $zone_body["result"][0]["id"];

    wp_remote_post(
        "https://api.cloudflare.com/client/v4/zones/{$zone_id}/purge_cache",
        [
            "headers" => [
                "X-Auth-Email" => $api_email,
                "X-Auth-Key"   => $api_key,
                "Content-Type" => "application/json",
            ],
            "body" => json_encode(["purge_everything" => true]),
        ]
    );
}, 10, 0);
