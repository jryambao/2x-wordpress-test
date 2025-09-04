/******/ (() => { // webpackBootstrap
/******/ 	// The require scope
/******/ 	var __webpack_require__ = {};
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be isolated against other entry modules.
(() => {
/*!***********************!*\
  !*** ./js/src/app.js ***!
  \***********************/
document.addEventListener('DOMContentLoaded', function () {
  console.log('Filter script initialized');
  var searchInput = document.getElementById('search-name');
  var locationSelect = document.getElementById('filter-location');
  var industrySelect = document.getElementById('filter-industry');
  var expertCards = document.querySelectorAll('.expert-card');
  var noResults = document.getElementById('no-results');
  function filterExperts() {
    var searchTerm = searchInput.value.toLowerCase().trim();
    var selectedLocation = locationSelect.value;
    var selectedIndustry = industrySelect.value;
    var visibleCount = 0;
    expertCards.forEach(function (card) {
      var name = card.getAttribute('data-name');
      var location = card.getAttribute('data-location');
      var industries = card.getAttribute('data-industries').split(',').filter(function (i) {
        return i;
      });
      var showCard = true;

      // Name search
      if (searchTerm && !name.includes(searchTerm)) {
        showCard = false;
      }

      // Location filter
      if (selectedLocation && location !== selectedLocation) {
        showCard = false;
      }

      // Industry filter
      if (selectedIndustry && !industries.includes(selectedIndustry)) {
        showCard = false;
      }

      // Show/hide card
      if (showCard) {
        card.style.display = 'block';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    // Show/hide no results message
    if (visibleCount === 0) {
      noResults.style.display = 'block';
    } else {
      noResults.style.display = 'none';
    }
  }

  // Event listeners
  searchInput.addEventListener('input', filterExperts);
  locationSelect.addEventListener('change', filterExperts);
  industrySelect.addEventListener('change', filterExperts);
});
})();

// This entry needs to be wrapped in an IIFE because it needs to be in strict mode.
(() => {
"use strict";
/*!**************************!*\
  !*** ./css/src/app.scss ***!
  \**************************/
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin

})();

/******/ })()
;
//# sourceMappingURL=app.min.a6b052257f92b5b1d6f8.js.map