<?php
// Set these values from your Tawk.to dashboard. Leave blank until configured.
$tawkPropertyId = '';
$tawkWidgetId = '';
?>
<script>
window.eliteConcierge = {
  propertyId: <?= json_encode($tawkPropertyId) ?>,
  widgetId: <?= json_encode($tawkWidgetId) ?>
};
window.Tawk_API = window.Tawk_API || {};
window.Tawk_LoadStart = new Date();
if (window.eliteConcierge.propertyId && window.eliteConcierge.widgetId) {
  (function(){
    var s1=document.createElement('script'),s0=document.getElementsByTagName('script')[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/'+window.eliteConcierge.propertyId+'/'+window.eliteConcierge.widgetId;
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
  })();
}
function openLiveConcierge(){
  if (window.Tawk_API && typeof window.Tawk_API.toggle === 'function') window.Tawk_API.toggle();
  else if (window.eliteConcierge.propertyId && window.eliteConcierge.widgetId) alert('The concierge is loading. Please try again in a moment.');
  else alert('Live Concierge is being configured. Please use the contact options below.');
}
</script>
<script>
document.addEventListener('DOMContentLoaded',function(){
  document.querySelectorAll('[data-concierge]').forEach(function(el){el.addEventListener('click',function(e){e.preventDefault();openLiveConcierge();});});
});
</script>
<!-- Configure $tawkPropertyId and $tawkWidgetId above with values from Tawk.to. The default Tawk launcher remains enabled because hiding provider internals is not stable or officially supported. -->
<?php
?>
