/*
 * ATTENTION: An "eval-source-map" devtool has been used.
 * This devtool is neither made for production nor for readable output files.
 * It uses "eval()" calls to create a separate source file with attached SourceMaps in the browser devtools.
 * If you are trying to read the output file, select a different devtool (https://webpack.js.org/configuration/devtool/)
 * or disable the default devtool with "devtool: false".
 * If you are looking for production-ready output files, see mode: "production" (https://webpack.js.org/configuration/mode/).
 */
/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/js/admin-search.js":
/*!**************************************!*\
  !*** ./resources/js/admin-search.js ***!
  \**************************************/
/***/ (() => {

eval("/**\r\n * Admin product search — filters table rows by text content.\r\n * Used in the dashboard product management section.\r\n */\nwindow.searchFood = function () {\n  var input = document.getElementById('searchBar');\n  if (!input) return;\n  var filter = input.value.toLowerCase();\n  var foodCards = document.getElementsByClassName('food-card');\n  for (var i = 0; i < foodCards.length; i++) {\n    var text = foodCards[i].textContent.toLowerCase();\n    foodCards[i].style.display = text.indexOf(filter) > -1 ? '' : 'none';\n  }\n};//# sourceURL=[module]\n//# sourceMappingURL=data:application/json;charset=utf-8;base64,eyJ2ZXJzaW9uIjozLCJuYW1lcyI6WyJ3aW5kb3ciLCJzZWFyY2hGb29kIiwiaW5wdXQiLCJkb2N1bWVudCIsImdldEVsZW1lbnRCeUlkIiwiZmlsdGVyIiwidmFsdWUiLCJ0b0xvd2VyQ2FzZSIsImZvb2RDYXJkcyIsImdldEVsZW1lbnRzQnlDbGFzc05hbWUiLCJpIiwibGVuZ3RoIiwidGV4dCIsInRleHRDb250ZW50Iiwic3R5bGUiLCJkaXNwbGF5IiwiaW5kZXhPZiJdLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8vLi9yZXNvdXJjZXMvanMvYWRtaW4tc2VhcmNoLmpzPzgwYWIiXSwic291cmNlc0NvbnRlbnQiOlsiLyoqXHJcbiAqIEFkbWluIHByb2R1Y3Qgc2VhcmNoIOKAlCBmaWx0ZXJzIHRhYmxlIHJvd3MgYnkgdGV4dCBjb250ZW50LlxyXG4gKiBVc2VkIGluIHRoZSBkYXNoYm9hcmQgcHJvZHVjdCBtYW5hZ2VtZW50IHNlY3Rpb24uXHJcbiAqL1xyXG53aW5kb3cuc2VhcmNoRm9vZCA9IGZ1bmN0aW9uICgpIHtcclxuICAgIHZhciBpbnB1dCA9IGRvY3VtZW50LmdldEVsZW1lbnRCeUlkKCdzZWFyY2hCYXInKTtcclxuICAgIGlmICghaW5wdXQpIHJldHVybjtcclxuICAgIHZhciBmaWx0ZXIgPSBpbnB1dC52YWx1ZS50b0xvd2VyQ2FzZSgpO1xyXG4gICAgdmFyIGZvb2RDYXJkcyA9IGRvY3VtZW50LmdldEVsZW1lbnRzQnlDbGFzc05hbWUoJ2Zvb2QtY2FyZCcpO1xyXG4gICAgZm9yICh2YXIgaSA9IDA7IGkgPCBmb29kQ2FyZHMubGVuZ3RoOyBpKyspIHtcclxuICAgICAgICB2YXIgdGV4dCA9IGZvb2RDYXJkc1tpXS50ZXh0Q29udGVudC50b0xvd2VyQ2FzZSgpO1xyXG4gICAgICAgIGZvb2RDYXJkc1tpXS5zdHlsZS5kaXNwbGF5ID0gdGV4dC5pbmRleE9mKGZpbHRlcikgPiAtMSA/ICcnIDogJ25vbmUnO1xyXG4gICAgfVxyXG59O1xyXG4iXSwibWFwcGluZ3MiOiJBQUFBO0FBQ0E7QUFDQTtBQUNBO0FBQ0FBLE1BQU0sQ0FBQ0MsVUFBVSxHQUFHLFlBQVk7RUFDNUIsSUFBSUMsS0FBSyxHQUFHQyxRQUFRLENBQUNDLGNBQWMsQ0FBQyxXQUFXLENBQUM7RUFDaEQsSUFBSSxDQUFDRixLQUFLLEVBQUU7RUFDWixJQUFJRyxNQUFNLEdBQUdILEtBQUssQ0FBQ0ksS0FBSyxDQUFDQyxXQUFXLENBQUMsQ0FBQztFQUN0QyxJQUFJQyxTQUFTLEdBQUdMLFFBQVEsQ0FBQ00sc0JBQXNCLENBQUMsV0FBVyxDQUFDO0VBQzVELEtBQUssSUFBSUMsQ0FBQyxHQUFHLENBQUMsRUFBRUEsQ0FBQyxHQUFHRixTQUFTLENBQUNHLE1BQU0sRUFBRUQsQ0FBQyxFQUFFLEVBQUU7SUFDdkMsSUFBSUUsSUFBSSxHQUFHSixTQUFTLENBQUNFLENBQUMsQ0FBQyxDQUFDRyxXQUFXLENBQUNOLFdBQVcsQ0FBQyxDQUFDO0lBQ2pEQyxTQUFTLENBQUNFLENBQUMsQ0FBQyxDQUFDSSxLQUFLLENBQUNDLE9BQU8sR0FBR0gsSUFBSSxDQUFDSSxPQUFPLENBQUNYLE1BQU0sQ0FBQyxHQUFHLENBQUMsQ0FBQyxHQUFHLEVBQUUsR0FBRyxNQUFNO0VBQ3hFO0FBQ0osQ0FBQyIsImlnbm9yZUxpc3QiOltdLCJmaWxlIjoiLi9yZXNvdXJjZXMvanMvYWRtaW4tc2VhcmNoLmpzIiwic291cmNlUm9vdCI6IiJ9\n//# sourceURL=webpack-internal:///./resources/js/admin-search.js\n");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval-source-map devtool is used.
/******/ 	var __webpack_exports__ = {};
/******/ 	__webpack_modules__["./resources/js/admin-search.js"]();
/******/ 	
/******/ })()
;