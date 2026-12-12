import { initHeader } from './modules/header.js';
import { initReveal } from './modules/reveal.js';
import { initCounters } from './modules/counters.js';
import { initParallax } from './modules/parallax.js';
import { initEcosystem } from './modules/ecosystem.js';
import { initJourney } from './modules/journey.js';
import { initPaths } from './modules/paths.js';
import { initEstimator } from './modules/estimator.js';
import { initBuilding } from './modules/building.js';
import { initFaq, initBeforeAfter, initCalendar, initGuestGuide, initPropertyFilter } from './modules/services.js';

// Each module checks that its section exists on the page, so they are safe on every page.
initHeader();
initReveal();
initCounters();
initParallax();
initEcosystem();
initJourney();
initPaths();
initEstimator();
initBuilding();
initFaq();
initBeforeAfter();
initCalendar();
initGuestGuide();
initPropertyFilter();
