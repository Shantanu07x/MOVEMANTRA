<?php 
foreach ($cities as $ct) {
    if (@$ct['nm'] == $city) {
        $lat = $ct['lat'];
        $lon = $ct['lon'];
        $state_code = $ct['sc'];
        break;
    }
} 

if (!empty($lat) && !empty($lon)) { ?>
    <iframe
    width="100%"
    height="100%"
    style="min-height: 360px; border: 0;"
    class="pm-city-map-iframe"
    title="Google Map showing the location of <?php echo htmlspecialchars($city_name, ENT_QUOTES, 'UTF-8'); ?>"
    loading="lazy"
    allowfullscreen
    src="https://www.google.com/maps?q=<?php echo $lat; ?>,<?php echo $lon; ?>&hl=en&z=12&output=embed">
</iframe>
<?php } ?>