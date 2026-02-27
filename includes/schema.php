<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "TouristInformationCenter",
    "name": "<?= SITE_NAME ?>",
    "url": "<?= CONTACT_URL ?>",
    "description": "<?= t('meta.description') ?>",
    "telephone": "<?= htmlspecialchars(CONTACT_PHONE, ENT_QUOTES, 'UTF-8') ?>",
    "email": "<?= htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8') ?>",
    "inLanguage": ["tr", "en"],
    "areaServed": {
        "@type": "Country",
        "name": "Turkey"
    },
    "knowsLanguage": ["Turkish", "English", "Czech", "Slovak"],
    "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "<?= t('services.section_label') ?>"
    }
}
</script>
