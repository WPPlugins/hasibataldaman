(function () {
	'use strict';

	function formatNumber(value) {
		return value.toLocaleString('en-US');
	}

	function toNumber(value) {
		var n = parseFloat(value);
		return isNaN(n) || n < 0 ? 0 : n;
	}

	function initCalculator(calc) {
		var form = calc.querySelector('.hasibataldaman-form');
		var dependentsInput = calc.querySelector('.hasibataldaman-dependents');
		var earnedInput = calc.querySelector('.hasibataldaman-earned');
		var unearnedInput = calc.querySelector('.hasibataldaman-unearned');
		var resultBox = calc.querySelector('.hasibataldaman-result');
		var pensionValue = calc.querySelector('.hasibataldaman-pension-value');
		var minimumValue = calc.querySelector('.hasibataldaman-minimum-value');
		var incomeValue = calc.querySelector('.hasibataldaman-income-value');

		function calculate() {
			var dependents = Math.floor(toNumber(dependentsInput.value));
			var earned = toNumber(earnedInput.value);
			var unearned = toNumber(unearnedInput.value);

			var minimum = 1320 + dependents * 660;
			var computedIncome = earned * 0.5 + unearned;
			var pension = Math.max(0, minimum - computedIncome);

			pensionValue.textContent = formatNumber(pension) + ' ريالًا';
			minimumValue.textContent = formatNumber(minimum) + ' ريالًا';
			incomeValue.textContent = formatNumber(computedIncome) + ' ريالًا';
			resultBox.hidden = false;
		}

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			calculate();
		});
	}

	function init() {
		var calculators = document.querySelectorAll('.hasibataldaman-calculator');
		calculators.forEach(function (calc) {
			initCalculator(calc);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
