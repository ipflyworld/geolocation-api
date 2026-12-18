// Paste into the page code. Change the origin and destinations before publishing.
import { fetch } from 'wix-fetch';

const site = 'https://www.example.com';
const regions = {
  CA: { label: 'Visit the Canada store', path: '/ca' },
  DE: { label: 'Visit the Germany store', path: '/de' },
  IN: { label: 'Visit the India store', path: '/in' }
};

$w.onReady(() => {
  const detect = $w('#detectRegion');
  const visit = $w('#visitRegion');
  visit.collapse();
  detect.onClick(async () => {
    detect.disable();
    detect.label = 'Checking region…';
    let region;
    try {
      const response = await fetch(site + '/_functions/ipflyCountry', { method: 'post' });
      if (response.ok) {
        const { country } = await response.json();
        region = regions[country];
      }
    } catch {
      // The global store remains available.
    }
    detect.collapse();
    visit.label = region ? region.label : 'Visit the global store';
    visit.link = region ? region.path : '/store';
    visit.expand();
  });
});
